<?php

namespace App\Controllers;

use App\Models\ComplaintModel;
use App\Models\ShipmentModel;

class Complaint extends BaseController
{
    public function index()
    {
        $customerId = session()->get('user_id');
        $complaintModel = new ComplaintModel();

        $complaints = $complaintModel
            ->where('customer_id', $customerId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('complaints/index', [
            'complaints' => $complaints
        ]);
    }

    public function create()
    {
        return view('complaints/create');
    }

    public function store()
    {
        $customerId = session()->get('user_id');

        // Deteksi jika ukuran request melampaui post_max_size PHP (di mana $_POST dan $_FILES kosong tapi Content-Length besar)
        $contentLength = (int) $this->request->getServer('CONTENT_LENGTH');
        $postMaxSize = trim(ini_get('post_max_size'));
        $multiplier = 1;
        if ($postMaxSize !== '') {
            $lastChar = strtoupper(substr($postMaxSize, -1));
            if ($lastChar === 'K') { $multiplier = 1024; $postMaxSize = substr($postMaxSize, 0, -1); }
            elseif ($lastChar === 'M') { $multiplier = 1024 * 1024; $postMaxSize = substr($postMaxSize, 0, -1); }
            elseif ($lastChar === 'G') { $multiplier = 1024 * 1024 * 1024; $postMaxSize = substr($postMaxSize, 0, -1); }
        }
        $maxBytes = (int) $postMaxSize * $multiplier;

        if ($contentLength > 0 && $maxBytes > 0 && $contentLength > $maxBytes) {
            return redirect()->back()->withInput()->with('error', 'Ukuran total unggahan atau data formulir terlalu besar melebihi batas yang diizinkan server.');
        }

        $trackingNumber = trim($this->request->getPost('tracking_number') ?? '');
        $subject = trim($this->request->getPost('subject') ?? '');
        $description = trim($this->request->getPost('description') ?? '');

        if ($subject === '' || $description === '') {
            return redirect()->back()->withInput()->with('error', 'Subjek dan deskripsi pengaduan wajib diisi.');
        }

        if (mb_strlen($subject, 'UTF-8') > 150) {
            return redirect()->back()->withInput()->with('error', 'Subjek maksimal 150 karakter.');
        }

        $shipmentId = null;
        if ($trackingNumber !== '') {
            $shipment = (new ShipmentModel())->where('tracking_number', $trackingNumber)->where('customer_id', $customerId)->first();
            if (!$shipment) {
                return redirect()->back()->withInput()->with('error', 'Nomor resi tidak ditemukan.');
            }
            $shipmentId = $shipment['id'];
        }

        // Handle file uploads
        $files = $this->request->getFileMultiple('attachments');
        $uploadedFiles = [];
        $uploadPath = WRITEPATH . 'uploads/complaints/';

        if (!is_dir($uploadPath)) {
            if (!mkdir($uploadPath, 0755, true) && !is_dir($uploadPath)) {
                log_message('error', 'Gagal membuat direktori upload: ' . $uploadPath);
                return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan sistem pada media penyimpanan.');
            }
        }

        $validFiles = [];
        if ($files) {
            foreach ($files as $file) {
                if ($file->getError() === UPLOAD_ERR_NO_FILE) {
                    continue;
                }

                if (!$file->isValid() || $file->hasMoved()) {
                    return redirect()->back()->withInput()->with('error', 'File tidak valid atau gagal diunggah: ' . $file->getClientName());
                }

                if (!is_file($file->getTempName())) {
                    return redirect()->back()->withInput()->with('error', 'File tidak valid atau sudah dihapus: ' . $file->getClientName());
                }

                $ext = strtolower($file->getClientExtension());
                $mime = $file->getMimeType();
                $size = $file->getSize();
                $name = $file->getClientName();

                // Validasi pasangan ekstensi dan MIME
                $allowedPairs = [
                    'jpg'  => 'image/jpeg',
                    'jpeg' => 'image/jpeg',
                    'png'  => 'image/png',
                    'pdf'  => 'application/pdf'
                ];

                if (!isset($allowedPairs[$ext]) || $allowedPairs[$ext] !== $mime) {
                    return redirect()->back()->withInput()->with('error', 'Format file tidak sesuai: ' . $name);
                }

                if ($size > 2 * 1024 * 1024) {
                    return redirect()->back()->withInput()->with('error', 'Ukuran maksimal 2MB per file: ' . $name);
                }

                $validFiles[] = [
                    'file' => $file,
                    'mime' => $mime,
                    'size' => $size,
                    'name' => $name
                ];
            }

            if (count($validFiles) > 3) {
                return redirect()->back()->withInput()->with('error', 'Maksimal 3 file lampiran.');
            }
        }

        $ticketNumber = 'CMP-' . date('YmdHis') . '-' . random_int(100, 999);
        $db = \Config\Database::connect();
        $transactionStarted = false;

        try {
            if ($db->transBegin() === false) {
                throw new \RuntimeException('Gagal memulai transaksi.');
            }
            $transactionStarted = true;

            $complaintId = (new ComplaintModel())->insert([
                'ticket_number' => $ticketNumber,
                'customer_id'   => $customerId,
                'shipment_id'   => $shipmentId,
                'subject'       => $subject,
                'description'   => $description,
                'status'        => 'Menunggu',
                'priority'      => 'Sedang'
            ], true);

            if (!$complaintId) throw new \RuntimeException('Gagal menyimpan pengaduan.');

            if (!$db->table('complaint_messages')->insert(['complaint_id' => $complaintId, 'sender_id' => $customerId, 'message' => $description])) {
                throw new \RuntimeException('Gagal menyimpan pesan.');
            }

            if (!$db->table('complaint_status_histories')->insert(['complaint_id' => $complaintId, 'changed_by' => $customerId, 'old_status' => null, 'new_status' => 'Menunggu', 'note' => 'Pengaduan dibuat.'])) {
                throw new \RuntimeException('Gagal menyimpan riwayat.');
            }

            if (!empty($validFiles)) {
                $attachmentModel = new \App\Models\ComplaintAttachmentModel();
                foreach ($validFiles as $item) {
                    $file = $item['file'];
                    $newName = $file->getRandomName();
                    if (!$file->move($uploadPath, $newName)) {
                        throw new \RuntimeException('Gagal memindahkan file: ' . $item['name']);
                    }
                    $uploadedFiles[] = $uploadPath . $newName;

                    if (!$attachmentModel->insert([
                        'complaint_id'  => $complaintId,
                        'uploaded_by'   => $customerId,
                        'original_name' => mb_substr($item['name'], 0, 255, 'UTF-8'),
                        'file_path'     => 'complaints/' . $newName,
                        'mime_type'     => $item['mime'],
                        'file_size'     => $item['size']
                    ])) {
                        throw new \RuntimeException('Gagal menyimpan metadata lampiran.');
                    }
                }
            }

            if ($db->transStatus() === false || $db->transCommit() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }
            $transactionStarted = false;

            return redirect()->to('/complaints')->with('success', 'Pengaduan berhasil dibuat.');
        } catch (\Throwable $e) {
            if ($transactionStarted) $db->transRollback();
            foreach ($uploadedFiles as $path) {
                if (file_exists($path) && !unlink($path)) {
                    log_message('error', 'Gagal menghapus file saat rollback: ' . $path);
                }
            }
            log_message('error', 'Store Complaint Error: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan sistem.');
        }
    }

    public function detail($id)
    {
        $customerId = session()->get('user_id');

        $complaintModel = new ComplaintModel();

        $complaint = $complaintModel
            ->where('id', $id)
            ->where('customer_id', $customerId)
            ->first();

        if (!$complaint) {
            return redirect()->to('/complaints')
                ->with('error', 'Pengaduan tidak ditemukan.');
        }

        $messages = \Config\Database::connect()
            ->table('complaint_messages')
            ->where('complaint_id', $id)
            ->orderBy('created_at', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $attachments = (new \App\Models\ComplaintAttachmentModel())
            ->where('complaint_id', $id)
            ->findAll();

        return view('complaints/detail', [
            'complaint'   => $complaint,
            'messages'    => $messages,
            'attachments' => $attachments
        ]);
    }

    public function viewAttachment($id)
    {
        return $this->serveAttachment($id, false);
    }

    public function downloadAttachment($id)
    {
        return $this->serveAttachment($id, true);
    }

    private function serveAttachment($id, $asDownload = false)
    {
        $customerId = session()->get('user_id');
        $attachment = (new \App\Models\ComplaintAttachmentModel())->find($id);

        if (!$attachment) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $complaint = (new ComplaintModel())
            ->where('id', $attachment['complaint_id'])
            ->where('customer_id', $customerId)
            ->first();

        if (!$complaint) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rawPath = WRITEPATH . 'uploads/' . $attachment['file_path'];

        if (is_link($rawPath)) {
            log_message('error', 'Akses symlink ditolak: ' . $rawPath);
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $basePath = realpath(WRITEPATH . 'uploads/complaints/');
        $filePath = realpath($rawPath);

        if (!$basePath || !$filePath || !is_file($filePath) || !is_readable($filePath) || strpos($filePath, $basePath . DIRECTORY_SEPARATOR) !== 0) {
            log_message('error', 'Akses lampiran ilegal atau file tidak dapat dibaca: ' . $rawPath);
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $actualMime = $finfo->file($filePath);
        $allowedMimes = ['image/jpeg', 'image/png', 'application/pdf'];

        if (!in_array($actualMime, $allowedMimes, true)) {
            log_message('error', 'MIME aktual tidak valid: ' . $actualMime . ' untuk file ' . $filePath);
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($actualMime !== $attachment['mime_type']) {
            log_message('error', 'Inkonsistensi MIME: database menyatakan ' . $attachment['mime_type'] . ' tapi fisik adalah ' . $actualMime);
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if (!$asDownload && $actualMime === 'application/pdf') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $fileContent = file_get_contents($filePath);
        if ($fileContent === false) {
            log_message('error', 'Gagal membaca isi file: ' . $filePath);
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->response->setHeader('X-Content-Type-Options', 'nosniff');

        if ($asDownload) {
            return $this->response->download($filePath, null)
                ->setFileName(basename($attachment['original_name']));
        }

        return $this->response
            ->setContentType($actualMime, '')
            ->setHeader('Content-Disposition', 'inline')
            ->setBody($fileContent);
    }

    public function sendMessage($id)
    {
        $customerId = session()->get('user_id');

        $complaintModel = new ComplaintModel();

        $complaint = $complaintModel
            ->where('id', $id)
            ->where('customer_id', $customerId)
            ->first();

        if (!$complaint) {
            return redirect()->to(base_url('complaints'))
                ->with('error', 'Pengaduan tidak ditemukan.');
        }

        $message = trim(
            $this->request->getPost('message') ?? ''
        );

        if ($message === '') {
            return redirect()->back()
                ->with('error', 'Pesan tidak boleh kosong.');
        }

        if (mb_strlen($message, 'UTF-8') > 5000) {
            return redirect()->back()
                ->with('error', 'Pesan maksimal 5.000 karakter.');
        }

        if (in_array($complaint['status'], ['Selesai', 'Ditolak'], true)) {
            return redirect()->back()
                ->with('error', 'Pengaduan sudah ditutup. Pesan tidak dapat dikirim.');
        }

        $db = \Config\Database::connect();

        $transactionStarted = false;

        try {
            // Mulai transaksi database
            if ($db->transBegin() === false) {
                throw new \RuntimeException(
                    'Gagal memulai transaksi database.'
                );
            }

            $transactionStarted = true;

            // Kunci dan baca ulang data pengaduan
            $complaint = $db->query(
                'SELECT * FROM complaints
                 WHERE id = ? AND customer_id = ?
                 LIMIT 1 FOR UPDATE',
                [$id, $customerId]
            )->getRowArray();

            if (!$complaint) {
                throw new \RuntimeException(
                    'Pengaduan tidak ditemukan.'
                );
            }

            // Periksa kembali status setelah baris dikunci
            if (in_array($complaint['status'], ['Selesai', 'Ditolak'], true)) {
                throw new \RuntimeException(
                    'Pengaduan sudah ditutup.'
                );
            }

            // Simpan pesan pelanggan
            $messageInserted = $db->table('complaint_messages')->insert([
                'complaint_id' => $id,
                'sender_id' => $customerId,
                'message' => $message
            ]);

            if ($messageInserted === false) {
                throw new \RuntimeException(
                    'Gagal menyimpan pesan pengaduan.'
                );
            }

            // Kembalikan status ke Diproses jika pelanggan menjawab admin
            if ($complaint['status'] === 'Menunggu Pelanggan') {

                $statusUpdated = $db->table('complaints')
                    ->where('id', $id)
                    ->where('customer_id', $customerId)
                    ->update([
                        'status' => 'Diproses'
                    ]);

                if ($statusUpdated === false) {
                    throw new \RuntimeException(
                        'Gagal memperbarui status pengaduan.'
                    );
                }

                // Simpan riwayat perubahan status
                $historyInserted = $db->table('complaint_status_histories')->insert([
                    'complaint_id' => $id,
                    'changed_by' => $customerId,
                    'old_status' => 'Menunggu Pelanggan',
                    'new_status' => 'Diproses',
                    'note' => 'Pelanggan telah memberikan informasi tambahan.'
                ]);

                if ($historyInserted === false) {
                    throw new \RuntimeException(
                        'Gagal menyimpan riwayat status pengaduan.'
                    );
                }
            }

            // Periksa status transaksi sebelum commit
            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Transaksi database gagal.'
                );
            }

            // Commit transaksi
            if ($db->transCommit() === false) {
                throw new \RuntimeException(
                    'Gagal melakukan commit transaksi.'
                );
            }

            $transactionStarted = false;

            return redirect()->to(base_url('complaints/detail/' . $id))
                ->with('success', 'Pesan berhasil dikirim.');

        } catch (\Throwable $e) {

            // Rollback jika transaksi berhasil dimulai
            if ($transactionStarted) {
                $db->transRollback();
                $transactionStarted = false;
            }

            log_message(
                'error',
                'Gagal mengirim pesan pengaduan: ' . $e->getMessage()
            );

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat mengirim pesan.');
        }
    }
}

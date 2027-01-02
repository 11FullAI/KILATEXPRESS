<?php

namespace App\Controllers;

use App\Models\ComplaintModel;

class Admin extends BaseController
{
    public function dashboard()
    {
        return view('admin/dashboard');
    }

    public function complaints()
    {
        $complaintModel = new ComplaintModel();
        $complaints = $complaintModel->orderBy('created_at', 'DESC')->findAll();

        return view('admin/complaints/index', [
            'complaints' => $complaints
        ]);
    }

    public function complaintDetail($id)
    {
        $complaintModel = new ComplaintModel();
        $complaint = $complaintModel->find($id);

        if (!$complaint) {
            return redirect()->to(base_url('admin/complaints'))
                ->with('error', 'Pengaduan tidak ditemukan.');
        }

        $db = \Config\Database::connect();
        
        $messages = $db->table('complaint_messages')
            ->where('complaint_id', $id)
            ->orderBy('created_at', 'ASC')
            ->get()
            ->getResultArray();

        $statusHistories = $db->table('complaint_status_histories')
            ->where('complaint_id', $id)
            ->orderBy('created_at', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/complaints/detail', [
            'complaint'       => $complaint,
            'messages'        => $messages,
            'statusHistories' => $statusHistories
        ]);
    }

    public function replyComplaint($id)
    {
        $adminId = session()->get('user_id');
        $message = trim($this->request->getPost('message') ?? '');

        if ($message === '') {
            return redirect()->back()
                ->with('error', 'Pesan balasan tidak boleh kosong.');
        }

        if (mb_strlen($message, 'UTF-8') > 5000) {
            return redirect()->back()
                ->with('error', 'Pesan maksimal 5.000 karakter.');
        }

        $db = \Config\Database::connect();
        $transactionStarted = false;

        try {
            if ($db->transBegin() === false) {
                throw new \RuntimeException('Gagal memulai transaksi database.');
            }
            $transactionStarted = true;

            $complaint = $db->query(
                'SELECT * FROM complaints WHERE id = ? LIMIT 1 FOR UPDATE',
                [$id]
            )->getRowArray();

            if (!$complaint) {
                throw new \RuntimeException('Pengaduan tidak ditemukan.');
            }

            if (in_array($complaint['status'], ['Selesai', 'Ditolak'], true)) {
                throw new \RuntimeException('Pengaduan sudah ditutup.');
            }

            $messageInserted = $db->table('complaint_messages')->insert([
                'complaint_id' => $id,
                'sender_id'    => $adminId,
                'message'      => $message
            ]);

            if ($messageInserted === false) {
                throw new \RuntimeException('Gagal menyimpan pesan balasan.');
            }

            // Jika status sebelumnya Menunggu atau Diproses, ubah jadi Menunggu Pelanggan
            if (in_array($complaint['status'], ['Menunggu', 'Diproses'], true)) {
                $db->table('complaints')
                    ->where('id', $id)
                    ->update(['status' => 'Menunggu Pelanggan']);

                $db->table('complaint_status_histories')->insert([
                    'complaint_id' => $id,
                    'changed_by'   => $adminId,
                    'old_status'   => $complaint['status'],
                    'new_status'   => 'Menunggu Pelanggan',
                    'note'         => 'Admin memberikan balasan, menunggu tanggapan pelanggan.'
                ]);
            }

            if ($db->transStatus() === false || $db->transCommit() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }
            $transactionStarted = false;

            return redirect()->to(base_url('admin/complaints/detail/' . $id))
                ->with('success', 'Balasan berhasil dikirim.');

        } catch (\Throwable $e) {
            if ($transactionStarted) {
                $db->transRollback();
            }
            log_message('error', 'Gagal membalas pengaduan: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan sistem saat mengirim balasan.');
        }
    }

    public function updateComplaintStatus($id)
    {
        $adminId = session()->get('user_id');
        $newStatus = trim($this->request->getPost('status') ?? '');

        $allowedStatuses = [
            'Menunggu',
            'Diproses',
            'Menunggu Pelanggan',
            'Selesai',
            'Ditolak'
        ];

        if (!in_array($newStatus, $allowedStatuses, true)) {
            return redirect()->back()
                ->with('error', 'Status yang dipilih tidak valid.');
        }

        $db = \Config\Database::connect();
        $transactionStarted = false;

        try {
            if ($db->transBegin() === false) {
                throw new \RuntimeException('Gagal memulai transaksi database.');
            }
            $transactionStarted = true;

            $complaint = $db->query(
                'SELECT * FROM complaints WHERE id = ? LIMIT 1 FOR UPDATE',
                [$id]
            )->getRowArray();

            if (!$complaint) {
                throw new \RuntimeException('Pengaduan tidak ditemukan.');
            }

            $oldStatus = $complaint['status'];

            if ($oldStatus === $newStatus) {
                $db->transRollback();
                return redirect()->back()
                    ->with('success', 'Status tidak mengalami perubahan.');
            }

            // Update status
            $updated = $db->table('complaints')
                ->where('id', $id)
                ->update(['status' => $newStatus]);

            if ($updated === false) {
                throw new \RuntimeException('Gagal memperbarui status pengaduan.');
            }

            // Catat history
            $historyInserted = $db->table('complaint_status_histories')->insert([
                'complaint_id' => $id,
                'changed_by'   => $adminId,
                'old_status'   => $oldStatus,
                'new_status'   => $newStatus,
                'note'         => 'Status diubah oleh admin.'
            ]);

            if ($historyInserted === false) {
                throw new \RuntimeException('Gagal mencatat riwayat perubahan status.');
            }

            if ($db->transStatus() === false || $db->transCommit() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }
            $transactionStarted = false;

            return redirect()->to(base_url('admin/complaints/detail/' . $id))
                ->with('success', 'Status pengaduan berhasil diperbarui.');

        } catch (\Throwable $e) {
            if ($transactionStarted) {
                $db->transRollback();
            }
            log_message('error', 'Gagal memperbarui status pengaduan: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan sistem saat memperbarui status.');
        }
    }
}

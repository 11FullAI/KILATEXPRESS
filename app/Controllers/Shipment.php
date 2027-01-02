<?php

namespace App\Controllers;

use App\Models\ShipmentModel;

class Shipment extends BaseController
{
    private const ALLOWED_STATUSES = [
        'Menunggu',
        'Diproses',
        'Dalam Perjalanan',
        'Tiba di Tujuan',
        'Diterima',
        'Dibatalkan',
    ];

    private const TERMINAL_STATUSES = [
        'Diterima',
        'Dibatalkan',
    ];

    public function index()
    {
        $model = new ShipmentModel();

        $data['shipments'] = $model
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('admin/shipments/index', $data);
    }

    public function create()
    {
        return view('admin/shipments/create', [
            'customers' => $this->getCustomerList(),
        ]);
    }

    public function store()
    {
        $rules = [
            'customer_id'         => 'required|is_natural_no_zero',
            'tracking_number'     => 'required|max_length[50]|is_unique[shipments.tracking_number]',
            'sender_name'         => 'required|max_length[100]',
            'receiver_name'       => 'required|max_length[100]',
            'origin'              => 'required',
            'destination'         => 'required',
            'package_description' => 'permit_empty',
            'status'              => 'required|in_list[' . implode(',', self::ALLOWED_STATUSES) . ']',
            'estimated_delivery'  => 'permit_empty|valid_date[Y-m-d]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $customerId = (int) $this->request->getPost('customer_id');

        if (! $this->isValidCustomer($customerId)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Pelanggan yang dipilih tidak valid.');
        }

        $trackingNumber   = trim($this->request->getPost('tracking_number') ?? '');
        $senderName       = trim($this->request->getPost('sender_name') ?? '');
        $receiverName     = trim($this->request->getPost('receiver_name') ?? '');
        $origin           = trim($this->request->getPost('origin') ?? '');
        $destination      = trim($this->request->getPost('destination') ?? '');
        $packageDesc      = trim($this->request->getPost('package_description') ?? '');
        $status           = trim($this->request->getPost('status') ?? '');
        $estimatedInput   = trim($this->request->getPost('estimated_delivery') ?? '');

        if ($trackingNumber === '' || $senderName === '' || $receiverName === '' || $origin === '' || $destination === '') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Seluruh field wajib harus diisi.');
        }

        $now = date('Y-m-d H:i:s');

        $data = [
            'customer_id'         => $customerId,
            'tracking_number'     => $trackingNumber,
            'sender_name'         => $senderName,
            'receiver_name'       => $receiverName,
            'origin'              => $origin,
            'destination'         => $destination,
            'package_description' => $packageDesc !== '' ? $packageDesc : null,
            'status'              => $status,
            'estimated_delivery'  => $estimatedInput !== '' ? $estimatedInput . ' 00:00:00' : null,
            'shipped_at'          => in_array($status, ['Dalam Perjalanan', 'Tiba di Tujuan', 'Diterima'], true) ? $now : null,
            'delivered_at'        => $status === 'Diterima' ? $now : null,
        ];

        $db = \Config\Database::connect();
        $transactionStarted = false;

        try {
            if ($db->transBegin() === false) {
                throw new \RuntimeException('Gagal memulai transaksi database.');
            }
            $transactionStarted = true;

            $shipmentModel = new ShipmentModel();
            $shipmentId = $shipmentModel->insert($data, true);

            if ($shipmentId === false) {
                throw new \RuntimeException('Gagal menyimpan pengiriman.');
            }

            $eventInserted = $db->table('shipment_events')->insert([
                'shipment_id' => $shipmentId,
                'status'      => $status,
                'location'    => $origin,
                'description' => 'Pengiriman berhasil dibuat.',
            ]);

            if ($eventInserted === false) {
                throw new \RuntimeException('Gagal menyimpan riwayat pengiriman.');
            }

            if ($db->transStatus() === false || $db->transCommit() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }
            $transactionStarted = false;

            return redirect()->to(base_url('admin/shipments'))
                ->with('success', 'Pengiriman berhasil ditambahkan.');
        } catch (\Throwable $e) {
            if ($transactionStarted) {
                $db->transRollback();
            }
            log_message('error', 'Gagal menambahkan pengiriman: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan sistem saat menyimpan pengiriman.');
        }
    }

    public function edit($id)
    {
        $shipmentModel = new ShipmentModel();
        $shipment = $shipmentModel->find($id);

        if (! $shipment) {
            return redirect()->to(base_url('admin/shipments'))
                ->with('error', 'Pengiriman tidak ditemukan.');
        }

        return view('admin/shipments/edit', [
            'shipment'  => $shipment,
            'customers' => $this->getCustomerList(),
        ]);
    }

    public function update($id)
    {
        $shipmentModel = new ShipmentModel();
        $shipment = $shipmentModel->find($id);

        if (! $shipment) {
            return redirect()->to(base_url('admin/shipments'))
                ->with('error', 'Pengiriman tidak ditemukan.');
        }

        if (in_array($shipment['status'], self::TERMINAL_STATUSES, true)) {
            return redirect()->to(base_url('admin/shipments'))
                ->with('error', 'Pengiriman yang sudah selesai atau dibatalkan tidak dapat diubah.');
        }

        $rules = [
            'customer_id'         => 'required|is_natural_no_zero',
            'tracking_number'     => "required|max_length[50]|is_unique[shipments.tracking_number,id,{$id}]",
            'sender_name'         => 'required|max_length[100]',
            'receiver_name'       => 'required|max_length[100]',
            'origin'              => 'required',
            'destination'         => 'required',
            'package_description' => 'permit_empty',
            'status'              => 'required|in_list[' . implode(',', self::ALLOWED_STATUSES) . ']',
            'estimated_delivery'  => 'permit_empty|valid_date[Y-m-d]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $customerId = (int) $this->request->getPost('customer_id');

        if (! $this->isValidCustomer($customerId)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Pelanggan yang dipilih tidak valid.');
        }

        $trackingNumber = trim($this->request->getPost('tracking_number') ?? '');
        $senderName     = trim($this->request->getPost('sender_name') ?? '');
        $receiverName   = trim($this->request->getPost('receiver_name') ?? '');
        $origin         = trim($this->request->getPost('origin') ?? '');
        $destination    = trim($this->request->getPost('destination') ?? '');
        $packageDesc    = trim($this->request->getPost('package_description') ?? '');
        $newStatus      = trim($this->request->getPost('status') ?? '');
        $estimatedInput = trim($this->request->getPost('estimated_delivery') ?? '');

        if ($trackingNumber === '' || $senderName === '' || $receiverName === '' || $origin === '' || $destination === '') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Seluruh field wajib harus diisi.');
        }

        $now = date('Y-m-d H:i:s');
        $oldStatus = $shipment['status'];

        $data = [
            'customer_id'         => $customerId,
            'tracking_number'     => $trackingNumber,
            'sender_name'         => $senderName,
            'receiver_name'       => $receiverName,
            'origin'              => $origin,
            'destination'         => $destination,
            'package_description' => $packageDesc !== '' ? $packageDesc : null,
            'status'              => $newStatus,
            'estimated_delivery'  => $estimatedInput !== '' ? $estimatedInput . ' 00:00:00' : null,
        ];

        if (in_array($newStatus, ['Dalam Perjalanan', 'Tiba di Tujuan', 'Diterima'], true) && empty($shipment['shipped_at'])) {
            $data['shipped_at'] = $now;
        }

        if ($newStatus === 'Diterima' && empty($shipment['delivered_at'])) {
            $data['delivered_at'] = $now;
        }

        $db = \Config\Database::connect();
        $transactionStarted = false;

        try {
            if ($db->transBegin() === false) {
                throw new \RuntimeException('Gagal memulai transaksi database.');
            }
            $transactionStarted = true;

            $lockedShipment = $db->query(
                'SELECT * FROM shipments WHERE id = ? LIMIT 1 FOR UPDATE',
                [$id]
            )->getRowArray();

            if (! $lockedShipment) {
                throw new \RuntimeException('Pengiriman tidak ditemukan.');
            }

            if (in_array($lockedShipment['status'], self::TERMINAL_STATUSES, true)) {
                throw new \RuntimeException('Pengiriman sudah berstatus terminal.');
            }

            $updated = $db->table('shipments')
                ->where('id', $id)
                ->update($data);

            if ($updated === false) {
                throw new \RuntimeException('Gagal memperbarui pengiriman.');
            }

            if ($newStatus !== $oldStatus) {
                $eventInserted = $db->table('shipment_events')->insert([
                    'shipment_id' => $id,
                    'status'      => $newStatus,
                    'location'    => 'Lokasi tidak diperbarui',
                    'description' => "Status pengiriman diubah oleh admin dari {$oldStatus} menjadi {$newStatus}.",
                ]);

                if ($eventInserted === false) {
                    throw new \RuntimeException('Gagal menyimpan riwayat pengiriman.');
                }
            }

            if ($db->transStatus() === false || $db->transCommit() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }
            $transactionStarted = false;

            return redirect()->to(base_url('admin/shipments'))
                ->with('success', 'Pengiriman berhasil diperbarui.');
        } catch (\Throwable $e) {
            if ($transactionStarted) {
                $db->transRollback();
            }
            log_message('error', 'Gagal memperbarui pengiriman: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan sistem saat memperbarui pengiriman.');
        }
    }

    public function cancel($id)
    {
        $db = \Config\Database::connect();
        $transactionStarted = false;

        try {
            if ($db->transBegin() === false) {
                throw new \RuntimeException('Gagal memulai transaksi database.');
            }
            $transactionStarted = true;

            $shipment = $db->query(
                'SELECT * FROM shipments WHERE id = ? LIMIT 1 FOR UPDATE',
                [$id]
            )->getRowArray();

            if (! $shipment) {
                throw new \RuntimeException('Pengiriman tidak ditemukan.');
            }

            if ($shipment['status'] === 'Dibatalkan') {
                throw new \RuntimeException('Pengiriman sudah dibatalkan.');
            }

            if ($shipment['status'] === 'Diterima') {
                throw new \RuntimeException('Pengiriman yang sudah diterima tidak dapat dibatalkan.');
            }

            $updated = $db->table('shipments')
                ->where('id', $id)
                ->update(['status' => 'Dibatalkan']);

            if ($updated === false) {
                throw new \RuntimeException('Gagal membatalkan pengiriman.');
            }

            $eventInserted = $db->table('shipment_events')->insert([
                'shipment_id' => $id,
                'status'      => 'Dibatalkan',
                'location'    => 'Lokasi tidak diperbarui',
                'description' => 'Pengiriman dibatalkan oleh admin.',
            ]);

            if ($eventInserted === false) {
                throw new \RuntimeException('Gagal menyimpan riwayat pembatalan.');
            }

            if ($db->transStatus() === false || $db->transCommit() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }
            $transactionStarted = false;

            return redirect()->to(base_url('admin/shipments'))
                ->with('success', 'Pengiriman berhasil dibatalkan.');
        } catch (\Throwable $e) {
            if ($transactionStarted) {
                $db->transRollback();
            }
            log_message('error', 'Gagal membatalkan pengiriman: ' . $e->getMessage());

            return redirect()->to(base_url('admin/shipments'))
                ->with('error', $e->getMessage() === 'Pengiriman tidak ditemukan.'
                    || $e->getMessage() === 'Pengiriman sudah dibatalkan.'
                    || $e->getMessage() === 'Pengiriman yang sudah diterima tidak dapat dibatalkan.'
                    ? $e->getMessage()
                    : 'Terjadi kesalahan sistem saat membatalkan pengiriman.');
        }
    }

    private function getCustomerList(): array
    {
        return \Config\Database::connect()
            ->table('users')
            ->select('id, name, email')
            ->where('role', 'customer')
            ->orderBy('name', 'ASC')
            ->get()
            ->getResultArray();
    }

    private function isValidCustomer(int $id): bool
    {
        if ($id <= 0) {
            return false;
        }

        return \Config\Database::connect()
            ->table('users')
            ->where('id', $id)
            ->where('role', 'customer')
            ->countAllResults() > 0;
    }
}

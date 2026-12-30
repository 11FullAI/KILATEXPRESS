<?php

namespace App\Controllers;

use App\Models\ShipmentModel;

class Shipment extends BaseController
{
    public function index()
    {
        $model = new ShipmentModel();

        $data['shipments'] = $model
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('admin/shipments/index', $data);
    }
}
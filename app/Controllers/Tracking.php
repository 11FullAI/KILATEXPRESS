<?php

namespace App\Controllers;

use App\Models\ShipmentModel;

class Tracking extends BaseController
{
    public function index()
    {


        $trackingNumber = trim(
            $this->request->getGet('tracking_number') ?? ''
        );

        $shipment = null;
        $events = [];

        if ($trackingNumber !== '') {
            $shipmentModel = new ShipmentModel();

            $shipment = $shipmentModel
                ->where('tracking_number', $trackingNumber)
                ->first();

            if ($shipment) {
                $events = \Config\Database::connect()
                    ->table('shipment_events')
                    ->where('shipment_id', $shipment['id'])
                    ->orderBy('event_time', 'ASC')
                    ->orderBy('id', 'ASC')
                    ->get()
                    ->getResultArray();
            }
        }

        return view('tracking/index', [
            'trackingNumber' => $trackingNumber,
            'shipment' => $shipment,
            'events' => $events
        ]);
    }
}

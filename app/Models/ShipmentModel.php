<?php

namespace App\Models;

use CodeIgniter\Model;

class ShipmentModel extends Model
{
    protected $table = 'shipments';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'customer_id',
        'tracking_number',
        'sender_name',
        'receiver_name',
        'origin',
        'destination',
        'package_description',
        'status',
        'shipped_at',
        'estimated_delivery',
        'delivered_at'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
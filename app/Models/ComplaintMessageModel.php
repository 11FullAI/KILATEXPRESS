<?php

namespace App\Models;

use CodeIgniter\Model;

class ComplaintMessageModel extends Model
{
    protected $table = 'complaint_messages';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'complaint_id',
        'sender_id',
        'message'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';
}

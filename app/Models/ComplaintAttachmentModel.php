<?php

namespace App\Models;

use CodeIgniter\Model;

class ComplaintAttachmentModel extends Model
{
    protected $table      = 'complaint_attachments';
    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'complaint_id',
        'uploaded_by',
        'original_name',
        'file_path',
        'mime_type',
        'file_size'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
}
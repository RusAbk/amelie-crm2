<?php
namespace App\Models;

use CodeIgniter\Model;

class LeadUpdateModel extends Model
{
    protected $table = 'lead_updates';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'lead_id',
        'type',
        'field',
        'old_value',
        'new_value',
        'created_at',
    ];
    protected $useTimestamps = false;
    protected $returnType = 'array';
}

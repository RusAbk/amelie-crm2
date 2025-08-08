<?php
namespace App\Models;

use CodeIgniter\Model;

class ActivityModel extends Model
{
    protected $table = 'activities';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'lead_id',
        'datetime',
        'content',
        'imported_from_monday',
        'created_by', // имя/логин автора активности
    ];
    protected $useTimestamps = false;
    protected $returnType = 'array';
}

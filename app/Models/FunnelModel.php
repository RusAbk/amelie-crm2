<?php

namespace App\Models;

use CodeIgniter\Model;

class FunnelModel extends Model
{
    protected $table = 'funnels';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['name'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [
        'name' => 'required|max_length[255]|min_length[2]'
    ];

    protected $validationMessages = [
        'name' => [
            'required' => 'Название воронки обязательно для заполнения',
            'max_length' => 'Название воронки не может быть длиннее 255 символов',
            'min_length' => 'Название воронки должно содержать минимум 2 символа'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];
}

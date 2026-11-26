<?php

namespace App\Models;

use CodeIgniter\Model;

class MainMeterModel extends Model
{
    protected $table            = 'main_meters';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'type', 'name', 'unit', 'account_number', 'created_at', 'updated_at'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getUserMeters(int $userId): array
    {
        return $this->where('user_id', $userId)->orderBy('type', 'ASC')->findAll();
    }

    public function getUserMeterByType(int $userId, string $type)
    {
        return $this->where('user_id', $userId)->where('type', $type)->first();
    }
}

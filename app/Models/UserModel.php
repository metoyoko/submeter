<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['name', 'email', 'password', 'role', 'mother_name', 'birthday', 'created_at', 'updated_at'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'name'     => 'required|min_length[2]|max_length[100]',
        'email'    => 'required|valid_email|is_unique[users.email,id,{id}]',
        'password' => 'required|min_length[6]',
    ];

    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password']) && !empty($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }

    /**
     * Creates default Electricity and Water main meters for new user
     */
    public function setupDefaultMeters(int $userId): void
    {
        $mainMeterModel = new MainMeterModel();

        // 1. Electricity Main Meter
        $existingElec = $mainMeterModel->where('user_id', $userId)->where('type', 'electricity')->first();
        if (!$existingElec) {
            $mainMeterModel->insert([
                'user_id' => $userId,
                'type'    => 'electricity',
                'name'    => 'Main Electricity Meter',
                'unit'    => 'kWh',
            ]);
        }

        // 2. Water Main Meter
        $existingWater = $mainMeterModel->where('user_id', $userId)->where('type', 'water')->first();
        if (!$existingWater) {
            $mainMeterModel->insert([
                'user_id' => $userId,
                'type'    => 'water',
                'name'    => 'Main Water Meter',
                'unit'    => 'm³',
            ]);
        }
    }
}

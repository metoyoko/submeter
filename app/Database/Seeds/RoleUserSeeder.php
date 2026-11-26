<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;

class RoleUserSeeder extends Seeder
{
    public function run()
    {
        $userModel = new UserModel();

        $accounts = [
            [
                'name'        => 'Super Administrator',
                'email'       => 'superadmin@submeter.test',
                'password'    => 'superadmin123',
                'role'        => 'superadmin',
                'mother_name' => 'Maria',
                'birthday'    => '1985-05-15',
            ],
            [
                'name'        => 'System Admin',
                'email'       => 'admin@submeter.test',
                'password'    => 'admin123',
                'role'        => 'admin',
                'mother_name' => 'Elena',
                'birthday'    => '1990-08-20',
            ],
            [
                'name'        => 'Juan Landlord',
                'email'       => 'user@submeter.test',
                'password'    => 'user123',
                'role'        => 'user',
                'mother_name' => 'Corazon',
                'birthday'    => '1995-12-10',
            ],
        ];

        foreach ($accounts as $acc) {
            $existing = $userModel->where('email', $acc['email'])->first();
            if (!$existing) {
                $id = $userModel->insert($acc);
                if ($id) {
                    $userModel->setupDefaultMeters($id);
                    echo "Seeded {$acc['role']}: {$acc['email']}\n";
                }
            } else {
                $userModel->update($existing['id'], [
                    'role'        => $acc['role'],
                    'mother_name' => $acc['mother_name'],
                    'birthday'    => $acc['birthday'],
                ]);
                echo "Updated {$acc['email']} to {$acc['role']}\n";
            }
        }
    }
}

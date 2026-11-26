<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSecurityQuestionsToUsersTable extends Migration
{
    public function up()
    {
        $fields = [
            'mother_name' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
                'after'      => 'password',
            ],
            'birthday' => [
                'type' => 'DATE',
                'null' => true,
                'after' => 'mother_name',
            ],
        ];

        $this->forge->addColumn('users', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('users', ['mother_name', 'birthday']);
    }
}

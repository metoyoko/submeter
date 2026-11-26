<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStatusToBillingCyclesTable extends Migration
{
    public function up()
    {
        $fields = [
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => '30',
                'default'    => 'completed',
                'after'      => 'discrepancy_share_per_submeter',
            ],
        ];

        $this->forge->addColumn('billing_cycles', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('billing_cycles', 'status');
    }
}

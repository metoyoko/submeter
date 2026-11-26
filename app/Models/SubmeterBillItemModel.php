<?php

namespace App\Models;

use CodeIgniter\Model;

class SubmeterBillItemModel extends Model
{
    protected $table            = 'submeter_bill_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'billing_cycle_id', 'submeter_id', 'submeter_name',
        'previous_reading', 'current_reading', 'consumption',
        'base_amount', 'discrepancy_share', 'total_amount_due',
        'payment_status', 'paid_at', 'created_at', 'updated_at'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getItemsByCycle(int $billingCycleId): array
    {
        return $this->select('submeter_bill_items.*, submeters.description as submeter_desc')
            ->join('submeters', 'submeters.id = submeter_bill_items.submeter_id', 'left')
            ->where('submeter_bill_items.billing_cycle_id', $billingCycleId)
            ->orderBy('submeter_bill_items.submeter_name', 'ASC')
            ->findAll();
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class BillingCycleModel extends Model
{
    protected $table            = 'billing_cycles';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id', 'main_meter_id', 'cycle_name', 'billing_date', 'due_date',
        'total_amount', 'total_consumption', 'effective_rate',
        'total_submeter_consumption', 'discrepancy_consumption', 'discrepancy_amount',
        'submeter_count', 'discrepancy_share_per_submeter', 'status', 'notes',
        'created_at', 'updated_at'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getBillingCycles(int $userId, ?int $mainMeterId = null): array
    {
        $builder = $this->select('billing_cycles.*, main_meters.type as meter_type, main_meters.name as meter_name, main_meters.unit as meter_unit')
            ->join('main_meters', 'main_meters.id = billing_cycles.main_meter_id')
            ->where('billing_cycles.user_id', $userId);

        if ($mainMeterId !== null) {
            $builder->where('billing_cycles.main_meter_id', $mainMeterId);
        }

        return $builder->orderBy('billing_cycles.billing_date', 'DESC')
                       ->orderBy('billing_cycles.id', 'DESC')
                       ->findAll();
    }

    public function getCycleWithDetails(int $cycleId, ?int $userId = null)
    {
        $builder = $this->select('billing_cycles.*, main_meters.type as meter_type, main_meters.name as meter_name, main_meters.unit as meter_unit, main_meters.account_number')
            ->join('main_meters', 'main_meters.id = billing_cycles.main_meter_id')
            ->where('billing_cycles.id', $cycleId);

        if ($userId !== null) {
            $builder->where('billing_cycles.user_id', $userId);
        }

        return $builder->first();
    }
}

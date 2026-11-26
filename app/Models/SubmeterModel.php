<?php

namespace App\Models;

use CodeIgniter\Model;

class SubmeterModel extends Model
{
    protected $table            = 'submeters';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id', 'main_meter_id', 'name', 'description', 'status', 'created_at', 'updated_at'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'user_id'       => 'required|is_natural_no_zero',
        'main_meter_id' => 'required|is_natural_no_zero',
        'name'          => 'required|min_length[2]|max_length[100]',
    ];

    public function getSubmetersByMeter(int $userId, int $mainMeterId, bool $activeOnly = false): array
    {
        $builder = $this->where('user_id', $userId)
                        ->where('main_meter_id', $mainMeterId);
        if ($activeOnly) {
            $builder->where('status', 'active');
        }
        return $builder->orderBy('name', 'ASC')->findAll();
    }

    /**
     * Intelligently analyzes and retrieves the latest recorded reading for a submeter.
     * Orders chronologically by billing_cycles.billing_date DESC, then submeter_bill_items.id DESC.
     * If $beforeDate is provided, it prioritizes cycles on or before that date.
     */
    public function getLatestReadingAnalysis(int $submeterId, ?string $beforeDate = null): array
    {
        $db = \Config\Database::connect();
        $builder = $db->table('submeter_bill_items')
            ->select('submeter_bill_items.*, billing_cycles.billing_date, billing_cycles.cycle_name')
            ->join('billing_cycles', 'billing_cycles.id = submeter_bill_items.billing_cycle_id')
            ->where('submeter_bill_items.submeter_id', $submeterId);

        if (!empty($beforeDate)) {
            $builder->where('billing_cycles.billing_date <=', $beforeDate);
        }

        $row = $builder->orderBy('billing_cycles.billing_date', 'DESC')
                       ->orderBy('submeter_bill_items.id', 'DESC')
                       ->limit(1)
                       ->get()
                       ->getRow();

        // If not found with $beforeDate filter, fallback to the latest reading regardless of date
        if (!$row && !empty($beforeDate)) {
            $row = $db->table('submeter_bill_items')
                ->select('submeter_bill_items.*, billing_cycles.billing_date, billing_cycles.cycle_name')
                ->join('billing_cycles', 'billing_cycles.id = submeter_bill_items.billing_cycle_id')
                ->where('submeter_bill_items.submeter_id', $submeterId)
                ->orderBy('billing_cycles.billing_date', 'DESC')
                ->orderBy('submeter_bill_items.id', 'DESC')
                ->limit(1)
                ->get()
                ->getRow();
        }

        if ($row) {
            return [
                'reading'          => (float) $row->current_reading,
                'has_previous'     => true,
                'cycle_name'       => $row->cycle_name,
                'billing_date'     => $row->billing_date,
                'billing_cycle_id' => (int) $row->billing_cycle_id,
                'source'           => 'previous_cycle',
            ];
        }

        return [
            'reading'          => 0.00,
            'has_previous'     => false,
            'cycle_name'       => null,
            'billing_date'     => null,
            'billing_cycle_id' => null,
            'source'           => 'initial',
        ];
    }

    public function getLatestReading(int $submeterId): ?float
    {
        $analysis = $this->getLatestReadingAnalysis($submeterId);
        return $analysis['has_previous'] ? $analysis['reading'] : null;
    }
}

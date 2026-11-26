<?php

namespace App\Controllers;

use App\Models\MainMeterModel;
use App\Models\SubmeterModel;
use App\Models\BillingCycleModel;
use CodeIgniter\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = session()->get('userId');
        $mainMeterModel = new MainMeterModel();
        $submeterModel  = new SubmeterModel();
        $billingModel   = new BillingCycleModel();

        // Get Electricity and Water meters
        $elecMeter  = $mainMeterModel->getUserMeterByType($userId, 'electricity');
        $waterMeter = $mainMeterModel->getUserMeterByType($userId, 'water');

        // Get submeter counts
        $elecSubmeters  = $elecMeter ? $submeterModel->getSubmetersByMeter($userId, $elecMeter['id']) : [];
        $waterSubmeters = $waterMeter ? $submeterModel->getSubmetersByMeter($userId, $waterMeter['id']) : [];

        // Get latest billing cycles
        $recentCycles = $billingModel->getBillingCycles($userId);

        // Overall stats
        $totalBilled = 0;
        $totalCycles = count($recentCycles);
        $totalDiscrepancy = 0;
        foreach ($recentCycles as $c) {
            $totalBilled += (float)$c['total_amount'];
            $totalDiscrepancy += (float)$c['discrepancy_amount'];
        }

        return view('dashboard/index', [
            'title'            => 'Dashboard - Submeter Billing System',
            'elecMeter'        => $elecMeter,
            'waterMeter'       => $waterMeter,
            'elecSubmeters'    => $elecSubmeters,
            'waterSubmeters'   => $waterSubmeters,
            'recentCycles'     => array_slice($recentCycles, 0, 10),
            'totalBilled'      => $totalBilled,
            'totalCycles'      => $totalCycles,
            'totalDiscrepancy' => $totalDiscrepancy,
        ]);
    }
}

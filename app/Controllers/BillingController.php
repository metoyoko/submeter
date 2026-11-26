<?php

namespace App\Controllers;

use App\Models\MainMeterModel;
use App\Models\SubmeterModel;
use App\Models\BillingCycleModel;
use App\Models\SubmeterBillItemModel;
use CodeIgniter\Controller;

class BillingController extends Controller
{
    protected $helpers = ['form', 'url'];

    public function index()
    {
        $userId = session()->get('userId');
        $filterType = $this->request->getGet('type');
        $billingModel = new BillingCycleModel();

        $builder = $billingModel->select('billing_cycles.*, main_meters.type as meter_type, main_meters.name as meter_name, main_meters.unit as meter_unit')
            ->join('main_meters', 'main_meters.id = billing_cycles.main_meter_id')
            ->where('billing_cycles.user_id', $userId);

        if (!empty($filterType) && in_array($filterType, ['electricity', 'water'])) {
            $builder->where('main_meters.type', $filterType);
        }

        $perPage = 8;
        $cycles = $builder->orderBy('billing_cycles.billing_date', 'DESC')
                          ->orderBy('billing_cycles.id', 'DESC')
                          ->paginate($perPage);

        $totalCycles = $billingModel->where('user_id', $userId)->countAllResults();

        return view('billing/index', [
            'title'       => 'Billing Cycles & History',
            'cycles'      => $cycles,
            'pager'       => $billingModel->pager,
            'filterType'  => $filterType,
            'totalCycles' => $totalCycles,
        ]);
    }

    public function create($type = 'electricity')
    {
        $userId = session()->get('userId');
        $mainMeterModel = new MainMeterModel();
        $submeterModel  = new SubmeterModel();

        if (!in_array($type, ['electricity', 'water'])) {
            $type = 'electricity';
        }

        $mainMeter = $mainMeterModel->getUserMeterByType($userId, $type);
        if (!$mainMeter) {
            $userModel = new \App\Models\UserModel();
            $userModel->setupDefaultMeters($userId);
            $mainMeter = $mainMeterModel->getUserMeterByType($userId, $type);
        }

        // Get active submeters
        $submeters = $submeterModel->getSubmetersByMeter($userId, $mainMeter['id'], true);

        // Intelligently predict next billing cycle name, billing date, and due date based on previous cycle
        $prediction = $this->predictNextCycle($userId, $mainMeter['id'], $type);

        // Pre-populate previous readings with intelligent historical analysis per submeter
        $predictedDate = $prediction['billing_date'] ?? date('Y-m-d');
        foreach ($submeters as &$sub) {
            $analysis = $submeterModel->getLatestReadingAnalysis($sub['id'], $predictedDate);
            $sub['reading_analysis'] = $analysis;
            $sub['latest_reading']   = $analysis['reading'];
        }
        unset($sub);

        return view('billing/create', [
            'title'      => 'New ' . ucfirst($type) . ' Billing Cycle',
            'type'       => $type,
            'mainMeter'  => $mainMeter,
            'submeters'  => $submeters,
            'prediction' => $prediction,
        ]);
    }

    /**
     * AJAX endpoint to dynamically retrieve intelligently analyzed previous readings
     * for all submeters based on a given billing date.
     */
    public function getPreviousReadings()
    {
        $userId = session()->get('userId');
        $mainMeterId = (int)$this->request->getGet('main_meter_id');
        $billingDate = $this->request->getGet('billing_date');

        $mainMeterModel = new MainMeterModel();
        $submeterModel  = new SubmeterModel();

        $mainMeter = $mainMeterModel->where('id', $mainMeterId)->where('user_id', $userId)->first();
        if (!$mainMeter) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid main meter.']);
        }

        $submeters = $submeterModel->getSubmetersByMeter($userId, $mainMeterId, true);
        $readings = [];
        foreach ($submeters as $sub) {
            $analysis = $submeterModel->getLatestReadingAnalysis($sub['id'], $billingDate ?: null);
            $readings[$sub['id']] = $analysis;
        }

        return $this->response->setJSON([
            'status'   => 'success',
            'readings' => $readings,
        ]);
    }

    /**
     * Intelligently predicts the next billing cycle details based on the latest older cycle.
     * Preserves fixed billing day while advancing month and year, adjusts due date interval,
     * and advances cycle name pattern.
     */
    protected function predictNextCycle(int $userId, int $mainMeterId, string $type): array
    {
        $billingModel = new BillingCycleModel();
        $latestCycle = $billingModel->where('user_id', $userId)
                                    ->where('main_meter_id', $mainMeterId)
                                    ->orderBy('billing_date', 'DESC')
                                    ->orderBy('id', 'DESC')
                                    ->first();

        if (!$latestCycle) {
            $billingDate = date('Y-m-d');
            $dueDate = date('Y-m-d', strtotime('+7 days'));
            $cycleName = date('F Y') . ' ' . ucfirst($type) . ' Bill';

            return [
                'has_previous' => false,
                'cycle_name'   => $cycleName,
                'billing_date' => $billingDate,
                'due_date'     => $dueDate,
                'fixed_day'    => (int)date('j'),
                'due_offset'   => 7,
                'latest_cycle' => null,
            ];
        }

        $oldDateStr = $latestCycle['billing_date'];
        $oldTime = strtotime($oldDateStr);
        $fixedDay = (int)date('j', $oldTime);

        // Advance by 1 month from previous bill date while preserving fixed day of month
        $oldYear = (int)date('Y', $oldTime);
        $oldMonth = (int)date('n', $oldTime);

        $newMonth = $oldMonth + 1;
        $newYear = $oldYear;
        if ($newMonth > 12) {
            $newMonth = 1;
            $newYear++;
        }

        // Clamp day to valid days in that month (e.g., Feb 28/29)
        $maxDays = (int)date('t', strtotime(sprintf('%04d-%02d-01', $newYear, $newMonth)));
        $actualDay = min($fixedDay, $maxDays);
        $newBillingDate = sprintf('%04d-%02d-%02d', $newYear, $newMonth, $actualDay);
        $newTime = strtotime($newBillingDate);

        // Calculate predicted Due Date based on interval from older bill
        $diffDays = 7;
        if (!empty($latestCycle['due_date'])) {
            $oldDueTime = strtotime($latestCycle['due_date']);
            $calculatedDiff = (int)round(($oldDueTime - $oldTime) / 86400);
            if ($calculatedDiff > 0) {
                $diffDays = $calculatedDiff;
            }
        }
        $newDueDate = date('Y-m-d', strtotime("+{$diffDays} days", $newTime));

        // Intelligently predict Cycle / Period Name
        $oldCycleName = $latestCycle['cycle_name'];
        $oldFullMonth = date('F', $oldTime); // e.g. "October"
        $oldShortMonth = date('M', $oldTime); // e.g. "Oct"
        $oldYearStr = (string)$oldYear;

        $newFullMonth = date('F', $newTime); // e.g. "November"
        $newShortMonth = date('M', $newTime); // e.g. "Nov"
        $newYearStr = (string)$newYear;

        // Check if cycle name contains range like "Sep 15 - Oct 15" or "10/15 - 11/15"
        $rangePattern = '/(\b(?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*\s+\d{1,2})\s*[-–—to]+\s*(\b(?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*\s+\d{1,2})/i';
        if (preg_match($rangePattern, $oldCycleName, $matches)) {
            $newRangeStart = $matches[2];
            $newRangeEnd = $newShortMonth . ' ' . $actualDay;
            $predictedCycleName = str_replace($matches[0], $newRangeStart . ' - ' . $newRangeEnd, $oldCycleName);
            if ($oldYearStr !== $newYearStr) {
                $predictedCycleName = str_replace($oldYearStr, $newYearStr, $predictedCycleName);
            }
        } elseif (stripos($oldCycleName, $oldFullMonth) !== false) {
            $predictedCycleName = str_ireplace($oldFullMonth, $newFullMonth, $oldCycleName);
            if ($oldYearStr !== $newYearStr) {
                $predictedCycleName = str_replace($oldYearStr, $newYearStr, $predictedCycleName);
            }
        } elseif (stripos($oldCycleName, $oldShortMonth) !== false) {
            $predictedCycleName = str_ireplace($oldShortMonth, $newShortMonth, $oldCycleName);
            if ($oldYearStr !== $newYearStr) {
                $predictedCycleName = str_replace($oldYearStr, $newYearStr, $predictedCycleName);
            }
        } else {
            $predictedCycleName = $newFullMonth . ' ' . $newYearStr . ' ' . ucfirst($type) . ' Bill';
        }

        return [
            'has_previous' => true,
            'cycle_name'   => $predictedCycleName,
            'billing_date' => $newBillingDate,
            'due_date'     => $newDueDate,
            'fixed_day'    => $fixedDay,
            'due_offset'   => $diffDays,
            'latest_cycle' => $latestCycle,
        ];
    }

    public function store()
    {
        $userId = session()->get('userId');
        $mainMeterId = (int)$this->request->getPost('main_meter_id');

        $mainMeterModel = new MainMeterModel();
        $mainMeter = $mainMeterModel->where('id', $mainMeterId)->where('user_id', $userId)->first();
        if (!$mainMeter) {
            return redirect()->back()->with('error', 'Invalid main meter selected.')->withInput();
        }

        // Mandatory inputs validation
        $rules = [
            'cycle_name'        => 'required|min_length[3]|max_length[100]',
            'billing_date'      => 'required|valid_date',
            'total_amount'      => 'required|numeric|greater_than[0]',
            'total_consumption' => 'required|numeric|greater_than[0]',
        ];

        $messages = [
            'total_amount' => [
                'required'     => 'The main utility bill total amount is mandatory.',
                'greater_than' => 'The total amount must be greater than zero.',
            ],
            'total_consumption' => [
                'required'     => 'The total ' . ($mainMeter['type'] === 'electricity' ? 'kWh' : 'cubic meter (m³)') . ' consumption is mandatory.',
                'greater_than' => 'Total consumption must be greater than zero.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $submeterData = $this->request->getPost('submeters');
        if (empty($submeterData) || !is_array($submeterData)) {
            return redirect()->back()->withInput()->with('error', 'Please configure at least one active submeter for this bill.');
        }

        $totalAmount      = (float)$this->request->getPost('total_amount');
        $totalConsumption = (float)$this->request->getPost('total_consumption');
        $effectiveRate    = $totalConsumption > 0 ? ($totalAmount / $totalConsumption) : 0;

        $submitAction   = $this->request->getPost('submit_action');
        $fillLaterCheck = $this->request->getPost('fill_readings_later');
        $isFillLater    = ($submitAction === 'save_later' || $fillLaterCheck === '1');

        // Process submeter readings & consumption
        $submeterModel = new SubmeterModel();
        $processedItems = [];
        $totalSubmeterConsumption = 0.0;

        foreach ($submeterData as $submeterId => $readings) {
            $submeter = $submeterModel->where('id', $submeterId)
                                      ->where('main_meter_id', $mainMeterId)
                                      ->where('user_id', $userId)
                                      ->first();
            if (!$submeter) {
                continue;
            }

            $prev = isset($readings['previous']) ? (float)$readings['previous'] : 0.0;
            $curr = (isset($readings['current']) && $readings['current'] !== '') ? (float)$readings['current'] : 0.0;

            if (!$isFillLater && $curr < $prev && $curr > 0) {
                return redirect()->back()->withInput()->with(
                    'error',
                    'Current reading cannot be lower than previous reading for submeter: ' . esc($submeter['name'])
                );
            }

            if ($isFillLater) {
                $consumption = 0.0;
                $processedItems[] = [
                    'submeter_id'      => $submeter['id'],
                    'submeter_name'    => $submeter['name'],
                    'previous_reading' => $prev,
                    'current_reading'  => $curr,
                    'consumption'      => 0.0,
                    'base_amount'      => 0.00,
                    'discrepancy_share'=> 0.00,
                    'total_amount_due' => 0.00,
                    'payment_status'   => 'unpaid',
                ];
            } else {
                // If current reading was entered, consumption = current - previous; otherwise direct consumption
                $consumption = isset($readings['consumption']) && $readings['consumption'] !== '' 
                    ? (float)$readings['consumption'] 
                    : max(0.0, $curr - $prev);

                $totalSubmeterConsumption += $consumption;

                $processedItems[] = [
                    'submeter_id'      => $submeter['id'],
                    'submeter_name'    => $submeter['name'],
                    'previous_reading' => $prev,
                    'current_reading'  => $curr,
                    'consumption'      => $consumption,
                    'base_amount'      => round($consumption * $effectiveRate, 2),
                ];
            }
        }

        $submeterCount = count($processedItems);
        if ($submeterCount === 0) {
            return redirect()->back()->withInput()->with('error', 'No valid submeter entries provided.');
        }

        if (!$isFillLater) {
            // Discrepancy calculation:
            // Remaining discrepancy = total_consumption - total_submeter_consumption
            // Remaining discrepancy cost = discrepancy_consumption * effective_rate
            $discrepancyConsumption = round($totalConsumption - $totalSubmeterConsumption, 2);
            $discrepancyAmount      = round($discrepancyConsumption * $effectiveRate, 2);

            // Divided equally for every submeter
            $discrepancySharePerSubmeter = $submeterCount > 0 ? round($discrepancyAmount / $submeterCount, 2) : 0.00;

            // Check if there is slight rounding remainder on the equal division to match discrepancyAmount exactly
            $allocatedDiscrepancyTotal = $discrepancySharePerSubmeter * $submeterCount;
            $roundingDiff = round($discrepancyAmount - $allocatedDiscrepancyTotal, 2);

            // Assign discrepancy share and total to each submeter item
            foreach ($processedItems as $index => &$item) {
                $share = $discrepancySharePerSubmeter;
                // Add rounding penny difference to the first item so total matches exactly
                if ($index === 0 && abs($roundingDiff) > 0.001) {
                    $share += $roundingDiff;
                }
                $item['discrepancy_share'] = round($share, 2);
                $item['total_amount_due']  = round($item['base_amount'] + $item['discrepancy_share'], 2);
                $item['payment_status']    = 'unpaid';
            }
            unset($item);
        } else {
            $discrepancyConsumption = 0.00;
            $discrepancyAmount      = 0.00;
            $discrepancySharePerSubmeter = 0.00;
        }

        // Save into DB using transaction
        $db = \Config\Database::connect();
        $db->transStart();

        $billingCycleModel = new BillingCycleModel();
        $itemModel = new SubmeterBillItemModel();

        $cycleId = $billingCycleModel->insert([
            'user_id'                        => $userId,
            'main_meter_id'                  => $mainMeterId,
            'cycle_name'                     => trim($this->request->getPost('cycle_name')),
            'billing_date'                   => $this->request->getPost('billing_date'),
            'due_date'                       => $this->request->getPost('due_date') ?: null,
            'total_amount'                   => $totalAmount,
            'total_consumption'              => $totalConsumption,
            'effective_rate'                 => round($effectiveRate, 4),
            'total_submeter_consumption'     => $totalSubmeterConsumption,
            'discrepancy_consumption'        => $discrepancyConsumption,
            'discrepancy_amount'             => $discrepancyAmount,
            'submeter_count'                 => $submeterCount,
            'discrepancy_share_per_submeter' => $discrepancySharePerSubmeter,
            'status'                         => $isFillLater ? 'pending_readings' : 'completed',
            'notes'                          => trim($this->request->getPost('notes')),
        ]);

        foreach ($processedItems as $item) {
            $item['billing_cycle_id'] = $cycleId;
            $itemModel->insert($item);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Failed to save billing cycle.');
        }

        $successMsg = $isFillLater 
            ? 'Billing cycle details saved! You can enter tenant submeter readings whenever ready.' 
            : 'Billing cycle created and computed successfully!';

        return redirect()->to('/billing/' . $cycleId)->with('success', $successMsg);
    }

    /**
     * Fill out or update submeter readings for an existing billing cycle
     */
    public function saveReadings($cycleId)
    {
        $userId = session()->get('userId');
        $billingCycleModel = new BillingCycleModel();
        $cycle = $billingCycleModel->where('id', $cycleId)->where('user_id', $userId)->first();
        if (!$cycle) {
            return redirect()->to('/billing')->with('error', 'Billing cycle not found.');
        }

        $submeterData = $this->request->getPost('submeters');
        if (empty($submeterData) || !is_array($submeterData)) {
            return redirect()->back()->with('error', 'Please provide submeter readings.');
        }

        $itemModel = new SubmeterBillItemModel();
        $existingItems = $itemModel->where('billing_cycle_id', $cycleId)->findAll();
        $itemsBySubmeter = [];
        foreach ($existingItems as $it) {
            $itemsBySubmeter[$it['submeter_id']] = $it;
        }

        $totalAmount      = (float)$cycle['total_amount'];
        $totalConsumption = (float)$cycle['total_consumption'];
        $effectiveRate    = $totalConsumption > 0 ? ($totalAmount / $totalConsumption) : 0;

        $processedItems = [];
        $totalSubmeterConsumption = 0.0;

        foreach ($submeterData as $submeterId => $readings) {
            $existing = $itemsBySubmeter[$submeterId] ?? null;
            $prev = isset($readings['previous']) ? (float)$readings['previous'] : (float)($existing['previous_reading'] ?? 0.0);
            $curr = isset($readings['current']) ? (float)$readings['current'] : 0.0;

            if ($curr < $prev && $curr > 0) {
                $subName = $existing['submeter_name'] ?? ('Submeter #' . $submeterId);
                return redirect()->back()->withInput()->with(
                    'error',
                    'Current reading cannot be lower than previous reading for ' . esc($subName)
                );
            }

            $consumption = max(0.0, $curr - $prev);
            $totalSubmeterConsumption += $consumption;

            $processedItems[] = [
                'id'               => $existing ? $existing['id'] : null,
                'submeter_id'      => $submeterId,
                'submeter_name'    => $existing ? $existing['submeter_name'] : ('Submeter #' . $submeterId),
                'previous_reading' => $prev,
                'current_reading'  => $curr,
                'consumption'      => $consumption,
                'base_amount'      => round($consumption * $effectiveRate, 2),
            ];
        }

        $submeterCount = count($processedItems);
        if ($submeterCount === 0) {
            return redirect()->back()->with('error', 'No submeters found to update.');
        }

        // Discrepancy calculation:
        $discrepancyConsumption = round($totalConsumption - $totalSubmeterConsumption, 2);
        $discrepancyAmount      = round($discrepancyConsumption * $effectiveRate, 2);
        $discrepancySharePerSubmeter = $submeterCount > 0 ? round($discrepancyAmount / $submeterCount, 2) : 0.00;

        $allocatedDiscrepancyTotal = $discrepancySharePerSubmeter * $submeterCount;
        $roundingDiff = round($discrepancyAmount - $allocatedDiscrepancyTotal, 2);

        foreach ($processedItems as $index => &$item) {
            $share = $discrepancySharePerSubmeter;
            if ($index === 0 && abs($roundingDiff) > 0.001) {
                $share += $roundingDiff;
            }
            $item['discrepancy_share'] = round($share, 2);
            $item['total_amount_due']  = round($item['base_amount'] + $item['discrepancy_share'], 2);
        }
        unset($item);

        $db = \Config\Database::connect();
        $db->transStart();

        $billingCycleModel->update($cycleId, [
            'effective_rate'                 => round($effectiveRate, 4),
            'total_submeter_consumption'     => $totalSubmeterConsumption,
            'discrepancy_consumption'        => $discrepancyConsumption,
            'discrepancy_amount'             => $discrepancyAmount,
            'submeter_count'                 => $submeterCount,
            'discrepancy_share_per_submeter' => $discrepancySharePerSubmeter,
            'status'                         => 'completed',
        ]);

        foreach ($processedItems as $item) {
            if ($item['id']) {
                $itemModel->update($item['id'], [
                    'previous_reading'  => $item['previous_reading'],
                    'current_reading'   => $item['current_reading'],
                    'consumption'       => $item['consumption'],
                    'base_amount'       => $item['base_amount'],
                    'discrepancy_share' => $item['discrepancy_share'],
                    'total_amount_due'  => $item['total_amount_due'],
                ]);
            } else {
                $item['billing_cycle_id'] = $cycleId;
                $item['payment_status'] = 'unpaid';
                $itemModel->insert($item);
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Failed to save readings.');
        }

        return redirect()->to('/billing/' . $cycleId)->with('success', 'Submeter readings saved and bill computed successfully!');
    }

    public function show($id)
    {
        $userId = session()->get('userId');
        $billingModel = new BillingCycleModel();
        $itemModel    = new SubmeterBillItemModel();

        $cycle = $billingModel->getCycleWithDetails($id, $userId);
        if (!$cycle) {
            return redirect()->to('/billing')->with('error', 'Billing cycle not found.');
        }

        $items = $itemModel->getItemsByCycle($id);

        return view('billing/show', [
            'title' => esc($cycle['cycle_name']) . ' - Bill Breakdown',
            'cycle' => $cycle,
            'items' => $items,
        ]);
    }

    public function printInvoice($itemId)
    {
        $userId   = session()->get('userId');
        $userRole = session()->get('userRole');

        $itemModel    = new SubmeterBillItemModel();
        $billingModel = new BillingCycleModel();
        $userModel    = new \App\Models\UserModel();

        $item = $itemModel->find($itemId);
        if (!$item) {
            return redirect()->to('/billing')->with('error', 'Bill item not found.');
        }

        $isStaff = in_array($userRole, ['admin', 'superadmin']);
        $cycle = $billingModel->getCycleWithDetails($item['billing_cycle_id'], $isStaff ? null : $userId);
        if (!$cycle) {
            return redirect()->to('/billing')->with('error', 'Unauthorized access.');
        }

        $owner = $userModel->find($cycle['user_id']);

        return view('billing/print_invoice', [
            'title' => 'Invoice - ' . esc($item['submeter_name']),
            'item'  => $item,
            'cycle' => $cycle,
            'user'  => [
                'name'  => $owner ? $owner['name'] : session()->get('userName'),
                'email' => $owner ? $owner['email'] : session()->get('userEmail'),
            ]
        ]);
    }

    public function printSummary($cycleId)
    {
        $userId   = session()->get('userId');
        $userRole = session()->get('userRole');

        $billingModel = new BillingCycleModel();
        $itemModel    = new SubmeterBillItemModel();
        $userModel    = new \App\Models\UserModel();

        $isStaff = in_array($userRole, ['admin', 'superadmin']);
        $cycle = $billingModel->getCycleWithDetails($cycleId, $isStaff ? null : $userId);
        if (!$cycle) {
            return redirect()->to('/billing')->with('error', 'Billing cycle not found.');
        }

        $items = $itemModel->getItemsByCycle($cycleId);
        $owner = $userModel->find($cycle['user_id']);

        return view('billing/print_summary', [
            'title' => 'Master Billing Summary - ' . esc($cycle['cycle_name']),
            'cycle' => $cycle,
            'items' => $items,
            'user'  => [
                'name'  => $owner ? $owner['name'] : session()->get('userName'),
                'email' => $owner ? $owner['email'] : session()->get('userEmail'),
            ]
        ]);
    }

    public function togglePaid($itemId)
    {
        $userId   = session()->get('userId');
        $userRole = session()->get('userRole');
        $isStaff  = in_array($userRole, ['admin', 'superadmin']);

        $itemModel    = new SubmeterBillItemModel();
        $billingModel = new BillingCycleModel();

        $item = $itemModel->find($itemId);
        if (!$item) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Item not found.']);
        }

        $cycle = $billingModel->getCycleWithDetails($item['billing_cycle_id'], $isStaff ? null : $userId);
        if (!$cycle) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized.']);
        }

        // Target status can be explicitly specified ('paid' or 'unpaid'), or flipped
        $targetStatus = $this->request->getPost('target_status');
        if (!in_array($targetStatus, ['paid', 'unpaid'])) {
            $targetStatus = $item['payment_status'] === 'paid' ? 'unpaid' : 'paid';
        }

        $paidDateInput = $this->request->getPost('paid_at');
        if ($targetStatus === 'paid') {
            if (!empty($paidDateInput) && strtotime($paidDateInput)) {
                $paidAt = date('Y-m-d H:i:s', strtotime($paidDateInput . ' ' . date('H:i:s')));
            } else {
                $paidAt = date('Y-m-d H:i:s');
            }
        } else {
            $paidAt = null;
        }

        $itemModel->update($itemId, [
            'payment_status' => $targetStatus,
            'paid_at'        => $paidAt,
        ]);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status'            => 'success',
                'new_status'        => $targetStatus,
                'paid_at'           => $paidAt,
                'paid_at_raw'       => $paidAt ? date('Y-m-d', strtotime($paidAt)) : '',
                'paid_at_formatted' => $paidAt ? date('M d, Y', strtotime($paidAt)) : '',
                'paid_at_friendly'  => $paidAt ? date('M j, Y (l)', strtotime($paidAt)) : '',
            ]);
        }

        return redirect()->back()->with('success', 'Payment status updated to ' . strtoupper($targetStatus));
    }

    public function toggleAllPaid($cycleId)
    {
        $userId   = session()->get('userId');
        $userRole = session()->get('userRole');
        $isStaff  = in_array($userRole, ['admin', 'superadmin']);

        $billingModel = new BillingCycleModel();
        $itemModel    = new SubmeterBillItemModel();

        $cycle = $billingModel->getCycleWithDetails($cycleId, $isStaff ? null : $userId);
        if (!$cycle) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized.']);
        }

        $targetStatus = $this->request->getPost('target_status') === 'unpaid' ? 'unpaid' : 'paid';
        $paidDateInput = $this->request->getPost('paid_at');
        $paidAt = ($targetStatus === 'paid' && !empty($paidDateInput)) 
            ? date('Y-m-d H:i:s', strtotime($paidDateInput . ' ' . date('H:i:s')))
            : ($targetStatus === 'paid' ? date('Y-m-d H:i:s') : null);

        $itemModel->where('billing_cycle_id', $cycleId)->set([
            'payment_status' => $targetStatus,
            'paid_at'        => $paidAt,
        ])->update();

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status'            => 'success',
                'new_status'        => $targetStatus,
                'paid_at'           => $paidAt,
                'paid_at_raw'       => $paidAt ? date('Y-m-d', strtotime($paidAt)) : '',
                'paid_at_formatted' => $paidAt ? date('M d, Y', strtotime($paidAt)) : '',
                'paid_at_friendly'  => $paidAt ? date('M j, Y (l)', strtotime($paidAt)) : '',
            ]);
        }

        return redirect()->back()->with('success', 'All submeters marked as ' . strtoupper($targetStatus));
    }

    public function delete($id)
    {
        $userId = session()->get('userId');
        $billingModel = new BillingCycleModel();

        $cycle = $billingModel->where('id', $id)->where('user_id', $userId)->first();
        if (!$cycle) {
            return redirect()->to('/billing')->with('error', 'Billing cycle not found.');
        }

        $billingModel->delete($id);

        return redirect()->to('/billing')->with('success', 'Billing cycle deleted successfully.');
    }
}

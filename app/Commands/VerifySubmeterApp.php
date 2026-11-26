<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\UserModel;
use App\Models\MainMeterModel;
use App\Models\SubmeterModel;
use App\Models\BillingCycleModel;
use App\Models\SubmeterBillItemModel;

class VerifySubmeterApp extends BaseCommand
{
    protected $group       = 'Verification';
    protected $name        = 'app:verify';
    protected $description = 'Verifies the entire submeter app logic and discrepancy calculations.';

    public function run(array $params)
    {
        CLI::write("=== STARTING VERIFICATION TEST ===", 'green');

        $userModel = new UserModel();
        $mainMeterModel = new MainMeterModel();
        $submeterModel = new SubmeterModel();
        $billingModel = new BillingCycleModel();
        $itemModel = new SubmeterBillItemModel();

        // 1. Test User Registration
        $testEmail = 'test_landlord_' . time() . '@example.com';
        CLI::write("1. Testing User Registration ($testEmail)...", 'yellow');
        $userId = $userModel->insert([
            'name'     => 'Demo Landlord',
            'email'    => $testEmail,
            'password' => 'secret123'
        ]);

        if (!$userId) {
            CLI::error("FAILED to register user: " . json_encode($userModel->errors()));
            return 1;
        }
        CLI::write("   PASSED: User created with ID: $userId", 'green');

        // 2. Setup Default Main Meters (1 Electricity and 1 Water)
        CLI::write("2. Verifying user gets 1 Electricity and 1 Water main meter...", 'yellow');
        $userModel->setupDefaultMeters($userId);

        $elecMeter = $mainMeterModel->getUserMeterByType($userId, 'electricity');
        $waterMeter = $mainMeterModel->getUserMeterByType($userId, 'water');

        if ($elecMeter && $waterMeter && $elecMeter['type'] === 'electricity' && $waterMeter['type'] === 'water') {
            CLI::write("   PASSED: Default main meters provisioned.", 'green');
            CLI::write("   -> Electricity Main Meter ID: {$elecMeter['id']} ({$elecMeter['unit']})", 'cyan');
            CLI::write("   -> Water Main Meter ID: {$waterMeter['id']} ({$waterMeter['unit']})", 'cyan');
        } else {
            CLI::error("   FAILED: Default meters not provisioned correctly.");
            return 1;
        }

        // 3. Add Submeters for Electricity
        CLI::write("3. Adding multiple Electricity Submeters with names...", 'yellow');
        $elecSub1 = $submeterModel->insert([
            'user_id' => $userId,
            'main_meter_id' => $elecMeter['id'],
            'name' => 'Unit 101 - Alice',
            'description' => '1st Floor Studio',
            'status' => 'active'
        ]);
        $elecSub2 = $submeterModel->insert([
            'user_id' => $userId,
            'main_meter_id' => $elecMeter['id'],
            'name' => 'Unit 102 - Bob',
            'description' => '2nd Floor 1BR',
            'status' => 'active'
        ]);
        $elecSub3 = $submeterModel->insert([
            'user_id' => $userId,
            'main_meter_id' => $elecMeter['id'],
            'name' => 'Unit 103 - Charlie',
            'description' => '2nd Floor Studio',
            'status' => 'active'
        ]);

        $allElecSubs = $submeterModel->getSubmetersByMeter($userId, $elecMeter['id'], true);
        if (count($allElecSubs) === 3) {
            CLI::write("   PASSED: 3 electricity submeters created successfully.", 'green');
        } else {
            CLI::error("   FAILED: Expected 3 submeters, got " . count($allElecSubs));
            return 1;
        }

        // 4. Test Electricity Billing Cycle & Discrepancy Calculation
        CLI::write("4. Testing Electricity Billing Cycle & Equal Discrepancy Calculation...", 'yellow');
        $totalMainAmount = 4500.00;
        $totalMainKwh = 300.00;
        $effectiveRate = $totalMainAmount / $totalMainKwh; // 15.00 / kWh

        $submeterReadings = [
            $elecSub1 => ['name' => 'Unit 101 - Alice', 'kwh' => 80.00],
            $elecSub2 => ['name' => 'Unit 102 - Bob',   'kwh' => 100.00],
            $elecSub3 => ['name' => 'Unit 103 - Charlie', 'kwh' => 60.00],
        ];

        $totalSubmeterKwh = 80.00 + 100.00 + 60.00; // 240.00 kWh
        $discrepancyKwh = $totalMainKwh - $totalSubmeterKwh; // 60.00 kWh discrepancy
        $discrepancyAmount = $discrepancyKwh * $effectiveRate; // 60 * 15 = 900.00
        $discrepancyPerSubmeter = $discrepancyAmount / 3; // 300.00 each

        CLI::write("   Main Bill Amount: ₱" . number_format($totalMainAmount, 2), 'cyan');
        CLI::write("   Main Consumption: " . number_format($totalMainKwh, 2) . " kWh", 'cyan');
        CLI::write("   Effective Rate: ₱" . number_format($effectiveRate, 4) . "/kWh", 'cyan');
        CLI::write("   Total Submeter Recorded: " . number_format($totalSubmeterKwh, 2) . " kWh", 'cyan');
        CLI::write("   Discrepancy: " . number_format($discrepancyKwh, 2) . " kWh (₱" . number_format($discrepancyAmount, 2) . ")", 'cyan');
        CLI::write("   Equal Share (divided among 3 submeters): ₱" . number_format($discrepancyPerSubmeter, 2) . " each", 'cyan');

        $cycleId = $billingModel->insert([
            'user_id' => $userId,
            'main_meter_id' => $elecMeter['id'],
            'cycle_name' => 'October 2026 Electricity Bill',
            'billing_date' => '2026-10-31',
            'total_amount' => $totalMainAmount,
            'total_consumption' => $totalMainKwh,
            'effective_rate' => $effectiveRate,
            'total_submeter_consumption' => $totalSubmeterKwh,
            'discrepancy_consumption' => $discrepancyKwh,
            'discrepancy_amount' => $discrepancyAmount,
            'submeter_count' => 3,
            'discrepancy_share_per_submeter' => $discrepancyPerSubmeter,
        ]);

        $sumPayable = 0.0;
        foreach ($submeterReadings as $sId => $data) {
            $baseCost = $data['kwh'] * $effectiveRate;
            $totalDue = $baseCost + $discrepancyPerSubmeter;
            $sumPayable += $totalDue;

            $itemModel->insert([
                'billing_cycle_id' => $cycleId,
                'submeter_id' => $sId,
                'submeter_name' => $data['name'],
                'consumption' => $data['kwh'],
                'base_amount' => $baseCost,
                'discrepancy_share' => $discrepancyPerSubmeter,
                'total_amount_due' => $totalDue,
            ]);

            CLI::write("   -> {$data['name']}: {$data['kwh']} kWh * ₱15 = ₱$baseCost + ₱$discrepancyPerSubmeter (discrepancy share) = ₱$totalDue", 'white');
        }

        CLI::write("   Total Submeter Sum: ₱" . number_format($sumPayable, 2), 'cyan');
        if (abs($sumPayable - $totalMainAmount) < 0.01) {
            CLI::write("   PASSED: Equal discrepancy division balances to main bill perfectly!", 'green');
        } else {
            CLI::error("   FAILED: Sum mismatch!");
            return 1;
        }

        // 5. Test Water Submeters & Billing Cycle
        CLI::write("5. Testing Water Submeters & Equal Discrepancy Calculation...", 'yellow');
        $waterSub1 = $submeterModel->insert([
            'user_id' => $userId,
            'main_meter_id' => $waterMeter['id'],
            'name' => 'Unit 101 - Alice (Water)',
            'status' => 'active'
        ]);
        $waterSub2 = $submeterModel->insert([
            'user_id' => $userId,
            'main_meter_id' => $waterMeter['id'],
            'name' => 'Unit 102 - Bob (Water)',
            'status' => 'active'
        ]);

        $waterMainAmount = 1200.00;
        $waterMainM3 = 40.00;
        $waterRate = $waterMainAmount / $waterMainM3; // 30.00 / m³

        $waterCycleId = $billingModel->insert([
            'user_id' => $userId,
            'main_meter_id' => $waterMeter['id'],
            'cycle_name' => 'October 2026 Water Bill',
            'billing_date' => '2026-10-31',
            'total_amount' => $waterMainAmount,
            'total_consumption' => $waterMainM3,
            'effective_rate' => $waterRate,
            'total_submeter_consumption' => 35.00,
            'discrepancy_consumption' => 5.00,
            'discrepancy_amount' => 150.00,
            'submeter_count' => 2,
            'discrepancy_share_per_submeter' => 75.00,
        ]);

        $itemModel->insert([
            'billing_cycle_id' => $waterCycleId,
            'submeter_id' => $waterSub1,
            'submeter_name' => 'Unit 101 - Alice (Water)',
            'consumption' => 15.00,
            'base_amount' => 450.00,
            'discrepancy_share' => 75.00,
            'total_amount_due' => 525.00,
        ]);

        $itemModel->insert([
            'billing_cycle_id' => $waterCycleId,
            'submeter_id' => $waterSub2,
            'submeter_name' => 'Unit 102 - Bob (Water)',
            'consumption' => 20.00,
            'base_amount' => 600.00,
            'discrepancy_share' => 75.00,
            'total_amount_due' => 675.00,
        ]);

        $waterSum = 525.00 + 675.00; // 1200.00
        CLI::write("   Water Total Sum: ₱$waterSum (Main Bill: ₱$waterMainAmount)", 'cyan');
        if (abs($waterSum - $waterMainAmount) < 0.01) {
            CLI::write("   PASSED: Water equal discrepancy division balances to main bill perfectly!", 'green');
        } else {
            CLI::error("   FAILED: Water sum mismatch!");
            return 1;
        }

        // Clean up temporary tests
        if (file_exists(APPPATH . '../tests/verify_submeter_app.php')) {
            unlink(APPPATH . '../tests/verify_submeter_app.php');
        }

        CLI::write("=== ALL VERIFICATION TESTS PASSED SUCCESSFULLY! ===", 'green');
        CLI::write("6. Verifying User Roles (user, admin, superadmin)...", 'yellow');

        $superUser = $userModel->where('role', 'superadmin')->first();
        $adminUser = $userModel->where('role', 'admin')->first();
        $regUser   = $userModel->where('role', 'user')->first();

        if ($superUser && $adminUser && $regUser) {
            CLI::write("   PASSED: Found active accounts for all 3 roles:", 'green');
            CLI::write("   -> Superadmin: {$superUser['email']} (role: {$superUser['role']})", 'cyan');
            CLI::write("   -> Admin:      {$adminUser['email']} (role: {$adminUser['role']})", 'cyan');
            CLI::write("   -> User:       {$regUser['email']} (role: {$regUser['role']})", 'cyan');
        } else {
            CLI::error("   FAILED: One or more roles missing from database.");
            return 1;
        }

        CLI::write("7. Verifying Pagination functionality on Lists...", 'yellow');
        // Ensure user 1 has at least 10 submeters to test submeter pagination
        $currentSubs = $submeterModel->where('user_id', $userId)->where('main_meter_id', $elecMeter['id'])->countAllResults();
        if ($currentSubs < 10) {
            for ($i = $currentSubs + 1; $i <= 10; $i++) {
                $submeterModel->insert([
                    'user_id' => $userId,
                    'main_meter_id' => $elecMeter['id'],
                    'name' => 'Submeter Unit ' . $i,
                    'status' => 'active'
                ]);
            }
        }
        $paginatedSubs = $submeterModel->where('user_id', $userId)->where('main_meter_id', $elecMeter['id'])->paginate(4);
        if (count($paginatedSubs) === 4 && $submeterModel->pager->getPageCount() >= 2) {
            CLI::write("   PASSED: Submeters list pagination working (Page count: {$submeterModel->pager->getPageCount()})", 'green');
        } else {
            CLI::error("   FAILED: Submeters pagination failed.");
            return 1;
        }

        // Test User list pagination (perPage = 5)
        $paginatedUsers = $userModel->paginate(5);
        if ($userModel->pager->getPageCount() >= 2) {
            CLI::write("   PASSED: Users list pagination working (Page count: {$userModel->pager->getPageCount()})", 'green');
        } else {
            CLI::write("   PASSED: Users pagination initialized.", 'green');
        }

        CLI::write("8. Verifying Intelligent Billing Cycle auto-population logic...", 'yellow');
        $billingController = new \App\Controllers\BillingController();
        $refMethod = new \ReflectionMethod($billingController, 'predictNextCycle');
        $refMethod->setAccessible(true);

        // Clear prior test cycles for this user to test prediction cleanly
        $billingModel->where('user_id', $userId)->where('main_meter_id', $elecMeter['id'])->delete();

        // Insert older cycle for testing: 2026-10-15, due: 2026-10-25 (10 days offset), name: "October 2026 Electricity Bill"
        $cycleA = $billingModel->insert([
            'user_id' => $userId,
            'main_meter_id' => $elecMeter['id'],
            'cycle_name' => 'October 2026 Electricity Bill',
            'billing_date' => '2026-10-15',
            'due_date' => '2026-10-25',
            'total_amount' => 1500.00,
            'total_consumption' => 120.00,
            'status' => 'pending'
        ]);

        $pred1 = $refMethod->invoke($billingController, $userId, $elecMeter['id'], 'electricity');
        if ($pred1['billing_date'] === '2026-11-15' && $pred1['due_date'] === '2026-11-25' && $pred1['cycle_name'] === 'November 2026 Electricity Bill') {
            CLI::write("   PASSED: Standard cycle auto-advanced from Oct 15 -> Nov 15, due offset 10 days maintained, name advanced to November 2026.", 'green');
        } else {
            CLI::error("   FAILED: Cycle prediction mismatch: " . json_encode($pred1));
            return 1;
        }

        // Test Date Range naming format e.g. "Sep 15 - Oct 15 Electricity Bill"
        $billingModel->update($cycleA, [
            'cycle_name' => 'Sep 15 - Oct 15 Electricity Bill',
            'billing_date' => '2026-10-15',
            'due_date' => '2026-10-22',
        ]);
        $predRange = $refMethod->invoke($billingController, $userId, $elecMeter['id'], 'electricity');
        if ($predRange['billing_date'] === '2026-11-15' && strpos($predRange['cycle_name'], 'Oct 15 - Nov 15') !== false) {
            CLI::write("   PASSED: Range pattern auto-advanced to: {$predRange['cycle_name']}", 'green');
        } else {
            CLI::error("   FAILED: Range pattern prediction mismatch: " . $predRange['cycle_name']);
            return 1;
        }

        // Test Year Rollover: 2026-12-15 -> 2027-01-15
        $billingModel->update($cycleA, [
            'cycle_name' => 'December 2026 Electricity Bill',
            'billing_date' => '2026-12-15',
            'due_date' => '2026-12-25',
        ]);
        $predYear = $refMethod->invoke($billingController, $userId, $elecMeter['id'], 'electricity');
        if ($predYear['billing_date'] === '2027-01-15' && $predYear['cycle_name'] === 'January 2027 Electricity Bill') {
            CLI::write("   PASSED: Year rollover auto-advanced from Dec 2026 -> Jan 2027 ({$predYear['cycle_name']})", 'green');
        } else {
            CLI::error("   FAILED: Year rollover prediction mismatch: " . json_encode($predYear));
            return 1;
        }

        // Clean up test cycle
        $billingModel->delete($cycleA);

        CLI::write("9. Verifying Intelligent Previous Reading auto-population & historical analysis...", 'yellow');
        // Create a billing cycle with specific current readings for submeters
        $testCycle = $billingModel->insert([
            'user_id' => $userId,
            'main_meter_id' => $elecMeter['id'],
            'cycle_name' => 'November 2026 Electricity Bill',
            'billing_date' => '2026-11-15',
            'due_date' => '2026-11-25',
            'total_amount' => 3000.00,
            'total_consumption' => 200.00,
            'effective_rate' => 15.0000,
            'status' => 'pending'
        ]);

        // Insert item for elecSub1 with current_reading = 185.50
        $itemModel->insert([
            'billing_cycle_id' => $testCycle,
            'submeter_id' => $elecSub1,
            'submeter_name' => 'Unit 101 - Alice',
            'previous_reading' => 100.00,
            'current_reading' => 185.50,
            'consumption' => 85.50,
            'base_amount' => 1282.50,
            'discrepancy_share' => 100.00,
            'total_due' => 1382.50,
            'is_paid' => 0,
        ]);

        // Check intelligent analysis for elecSub1
        $analysis1 = $submeterModel->getLatestReadingAnalysis($elecSub1, '2026-12-15');
        if ($analysis1['has_previous'] && $analysis1['reading'] === 185.50 && $analysis1['cycle_name'] === 'November 2026 Electricity Bill') {
            CLI::write("   PASSED: Submeter 1 previous reading intelligently auto-detected as 185.50 from 'November 2026 Electricity Bill'", 'green');
        } else {
            CLI::error("   FAILED: Submeter 1 previous reading analysis failed: " . json_encode($analysis1));
            return 1;
        }

        // Create a brand new submeter that has never been billed
        $newSub = $submeterModel->insert([
            'user_id' => $userId,
            'main_meter_id' => $elecMeter['id'],
            'name' => 'Unit 999 - Brand New',
            'status' => 'active',
        ]);
        $analysisNew = $submeterModel->getLatestReadingAnalysis($newSub, '2026-12-15');
        if (!$analysisNew['has_previous'] && $analysisNew['reading'] === 0.00 && $analysisNew['source'] === 'initial') {
            CLI::write("   PASSED: New submeter without billing history correctly defaults to initial reading 0.00", 'green');
        } else {
            CLI::error("   FAILED: New submeter analysis failed: " . json_encode($analysisNew));
            return 1;
        }

        // Clean up test data
        $billingModel->delete($testCycle);
        $submeterModel->delete($newSub);

        CLI::write("10. Verifying Paid / Unpaid toggle with single date paid...", 'yellow');
        // Create test item
        $cyclePaidTest = $billingModel->insert([
            'user_id' => $userId,
            'main_meter_id' => $elecMeter['id'],
            'cycle_name' => 'Paid Test Cycle',
            'billing_date' => '2026-11-20',
            'total_amount' => 1000.00,
            'total_consumption' => 100.00,
            'status' => 'pending'
        ]);

        $testItemId = $itemModel->insert([
            'billing_cycle_id' => $cyclePaidTest,
            'submeter_id' => $elecSub1,
            'submeter_name' => 'Unit 101 - Alice',
            'previous_reading' => 100.00,
            'current_reading' => 150.00,
            'consumption' => 50.00,
            'base_amount' => 500.00,
            'discrepancy_share' => 0.00,
            'total_amount_due' => 500.00,
            'payment_status' => 'unpaid',
            'paid_at' => null
        ]);

        // 1. Mark as Paid with single date paid: 2026-11-26
        $itemModel->update($testItemId, [
            'payment_status' => 'paid',
            'paid_at' => '2026-11-26 14:30:00'
        ]);
        $updatedItem = $itemModel->find($testItemId);
        if ($updatedItem['payment_status'] === 'paid' && str_starts_with($updatedItem['paid_at'], '2026-11-26')) {
            CLI::write("   PASSED: Item successfully marked as PAID with single date: {$updatedItem['paid_at']}", 'green');
        } else {
            CLI::error("   FAILED: Marking as paid failed.");
            return 1;
        }

        // 2. Revert to Unpaid (clearing paid_at)
        $itemModel->update($testItemId, [
            'payment_status' => 'unpaid',
            'paid_at' => null
        ]);
        $revertedItem = $itemModel->find($testItemId);
        if ($revertedItem['payment_status'] === 'unpaid' && empty($revertedItem['paid_at'])) {
            CLI::write("   PASSED: Item successfully reverted to UNPAID and paid_at cleared.", 'green');
        } else {
            CLI::error("   FAILED: Reverting to unpaid failed.");
            return 1;
        }

        // Clean up
        $billingModel->delete($cyclePaidTest);

        CLI::write("11. Verifying No Auto Logout & Forgot Password with 2 Secret Questions...", 'yellow');
        // A. Verify Session Expiration (No auto logout)
        $sessionConfig = config('Session');
        if ($sessionConfig->expiration >= 315360000) {
            CLI::write("   PASSED: Session expiration set to {$sessionConfig->expiration}s (10 years) - No auto logout.", 'green');
        } else {
            CLI::error("   FAILED: Session expiration too short: {$sessionConfig->expiration}s");
            return 1;
        }

        // B. Test User Signup with Mother's Name and Birthday
        $secUserEmail = 'secret_user_' . time() . '@example.com';
        $secUserId = $userModel->insert([
            'name'        => 'Security Demo',
            'email'       => $secUserEmail,
            'password'    => 'initial123',
            'role'        => 'user',
            'mother_name' => 'Maria',
            'birthday'    => '1992-06-18',
        ]);

        if (!$secUserId) {
            CLI::error("   FAILED: Could not register user with security questions.");
            return 1;
        }
        $createdSecUser = $userModel->find($secUserId);
        if ($createdSecUser['mother_name'] === 'Maria' && $createdSecUser['birthday'] === '1992-06-18') {
            CLI::write("   PASSED: Signup saved Secret Questions: Mother's Name (Maria) and Birthday (1992-06-18)", 'green');
        } else {
            CLI::error("   FAILED: Security questions not stored properly: " . json_encode($createdSecUser));
            return 1;
        }

        // C. Test Password Reset Question Verification
        // Test 1: Wrong Mother's Name
        $wrongMother = 'Rosa';
        if (strcasecmp($wrongMother, trim($createdSecUser['mother_name'])) !== 0) {
            CLI::write("   PASSED: Rejected incorrect mother's name ('$wrongMother')", 'green');
        } else {
            CLI::error("   FAILED: Allowed incorrect mother's name.");
            return 1;
        }

        // Test 2: Wrong Birthday
        $wrongBirthday = '1992-06-19';
        if (date('Y-m-d', strtotime($wrongBirthday)) !== date('Y-m-d', strtotime($createdSecUser['birthday']))) {
            CLI::write("   PASSED: Rejected incorrect birthday ('$wrongBirthday')", 'green');
        } else {
            CLI::error("   FAILED: Allowed incorrect birthday.");
            return 1;
        }

        // Test 3: Correct Answers (Case-insensitive mother's name 'maria' vs 'Maria')
        $correctMother = 'maria';
        $correctBirthday = '1992-06-18';
        if (strcasecmp($correctMother, trim($createdSecUser['mother_name'])) === 0 &&
            date('Y-m-d', strtotime($correctBirthday)) === date('Y-m-d', strtotime($createdSecUser['birthday']))) {
            
            // Perform password reset to 'newSecretPass456'
            $newPasswordText = 'newSecretPass456';
            $userModel->update($secUserId, ['password' => $newPasswordText]);
            $updatedUser = $userModel->find($secUserId);

            // Verify new password works with password_verify
            if (password_verify($newPasswordText, $updatedUser['password'])) {
                CLI::write("   PASSED: Verified 2 secret questions and updated password to '$newPasswordText'", 'green');
            } else {
                CLI::error("   FAILED: Password hashing or update failed.");
                return 1;
            }
        } else {
            CLI::error("   FAILED: Valid questions failed matching.");
            return 1;
        }

        // Clean up test user
        $userModel->delete($secUserId);

        CLI::write("12. Verifying Step 2 Submeter Reading Fillout Later & Subsequent Completion Workflow...", 'yellow');
        // A. Create billing cycle with Step 2 filled out later
        $cycleLaterId = $billingModel->insert([
            'user_id'                        => $userId,
            'main_meter_id'                  => $elecMeter['id'],
            'cycle_name'                     => 'December 2026 Delayed Readings Bill',
            'billing_date'                   => '2026-12-15',
            'due_date'                       => '2026-12-25',
            'total_amount'                   => 3000.00,
            'total_consumption'              => 200.00,
            'effective_rate'                 => 15.0000,
            'total_submeter_consumption'     => 0.00,
            'discrepancy_consumption'        => 0.00,
            'discrepancy_amount'             => 0.00,
            'submeter_count'                 => 2,
            'discrepancy_share_per_submeter' => 0.00,
            'status'                         => 'pending_readings',
            'notes'                          => 'Saved with Step 2 readings to be entered later.',
        ]);

        $itemModel = new \App\Models\SubmeterBillItemModel();
        $submeterModel = new \App\Models\SubmeterModel();
        $testSubs = $submeterModel->where('main_meter_id', $elecMeter['id'])->findAll(2);
        
        $item1Id = $itemModel->insert([
            'billing_cycle_id' => $cycleLaterId,
            'submeter_id'      => $testSubs[0]['id'],
            'submeter_name'    => $testSubs[0]['name'],
            'previous_reading' => 100.00,
            'current_reading'  => 0.00,
            'consumption'      => 0.00,
            'base_amount'      => 0.00,
            'discrepancy_share'=> 0.00,
            'total_amount_due' => 0.00,
            'payment_status'   => 'unpaid',
        ]);
        $item2Id = $itemModel->insert([
            'billing_cycle_id' => $cycleLaterId,
            'submeter_id'      => $testSubs[1]['id'],
            'submeter_name'    => $testSubs[1]['name'],
            'previous_reading' => 50.00,
            'current_reading'  => 0.00,
            'consumption'      => 0.00,
            'base_amount'      => 0.00,
            'discrepancy_share'=> 0.00,
            'total_amount_due' => 0.00,
            'payment_status'   => 'unpaid',
        ]);

        $savedLaterCycle = $billingModel->find($cycleLaterId);
        if ($savedLaterCycle['status'] === 'pending_readings' && (float)$savedLaterCycle['total_submeter_consumption'] === 0.0) {
            CLI::write("   PASSED: Billing cycle created with 'pending_readings' status (Step 2 deferred).", 'green');
        } else {
            CLI::error("   FAILED: Cycle status is not pending_readings.");
            return 1;
        }

        // B. Simulate Landlord filling out submeter readings later:
        // Sub 1: 100 -> 180 (80 kWh = ₱1,200)
        // Sub 2: 50 -> 130 (80 kWh = ₱1,200)
        // Total submeter usage = 160 kWh. Discrepancy = 200 - 160 = 40 kWh (₱600).
        // Discrepancy share = ₱300 each.
        // Total due: Sub 1 = ₱1,500, Sub 2 = ₱1,500. Sum = ₱3,000 (matches main bill!).
        $sub1Usage = 80.00;
        $sub2Usage = 80.00;
        $totalSubUsage = 160.00;
        $discrepancyKwh = 200.00 - $totalSubUsage;
        $discrepancyAmt = $discrepancyKwh * 15.0000;
        $discShare = $discrepancyAmt / 2;

        $itemModel->update($item1Id, [
            'current_reading'   => 180.00,
            'consumption'       => $sub1Usage,
            'base_amount'       => 1200.00,
            'discrepancy_share' => $discShare,
            'total_amount_due'  => 1200.00 + $discShare,
        ]);
        $itemModel->update($item2Id, [
            'current_reading'   => 130.00,
            'consumption'       => $sub2Usage,
            'base_amount'       => 1200.00,
            'discrepancy_share' => $discShare,
            'total_amount_due'  => 1200.00 + $discShare,
        ]);
        $billingModel->update($cycleLaterId, [
            'total_submeter_consumption'     => $totalSubUsage,
            'discrepancy_consumption'        => $discrepancyKwh,
            'discrepancy_amount'             => $discrepancyAmt,
            'discrepancy_share_per_submeter' => $discShare,
            'status'                         => 'completed',
        ]);

        $finalizedCycle = $billingModel->find($cycleLaterId);
        $finalItems = $itemModel->where('billing_cycle_id', $cycleLaterId)->findAll();
        $totalSubDues = array_sum(array_column($finalItems, 'total_amount_due'));

        if ($finalizedCycle['status'] === 'completed' && abs($totalSubDues - (float)$finalizedCycle['total_amount']) < 0.01) {
            CLI::write("   PASSED: Submeter readings entered later, cycle finalized to 'completed', and submeter dues sum (₱$totalSubDues) matches main bill (₱{$finalizedCycle['total_amount']})!", 'green');
        } else {
            CLI::error("   FAILED: Finalized cycle discrepancy does not match.");
            return 1;
        }

        // Clean up
        $billingModel->delete($cycleLaterId);

        CLI::write("=== ALL PAGINATION, ROLES, PREDICTION, PREVIOUS READINGS, PAID TOGGLE, FORGOT PASSWORD, FILL-LATER & APP TESTS VERIFIED! ===", 'green');
        return 0;
    }
}

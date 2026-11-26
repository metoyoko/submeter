<?php

namespace App\Controllers;

use App\Models\MainMeterModel;
use App\Models\SubmeterModel;
use CodeIgniter\Controller;

class SubmeterController extends Controller
{
    protected $helpers = ['form', 'url'];

    public function index($type = 'electricity')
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

        $perPage = 8;
        $submeters = $submeterModel->where('user_id', $userId)
                                   ->where('main_meter_id', $mainMeter['id'])
                                   ->orderBy('name', 'ASC')
                                   ->paginate($perPage);

        $totalSubmeters = $submeterModel->where('user_id', $userId)
                                        ->where('main_meter_id', $mainMeter['id'])
                                        ->countAllResults();

        return view('submeters/index', [
            'title'          => ucfirst($type) . ' Submeters',
            'type'           => $type,
            'mainMeter'      => $mainMeter,
            'submeters'      => $submeters,
            'pager'          => $submeterModel->pager,
            'totalSubmeters' => $totalSubmeters,
        ]);
    }

    public function store($type = 'electricity')
    {
        $userId = session()->get('userId');
        $mainMeterModel = new MainMeterModel();
        $submeterModel  = new SubmeterModel();

        $mainMeter = $mainMeterModel->getUserMeterByType($userId, $type);
        if (!$mainMeter) {
            return redirect()->back()->with('error', 'Main meter not found.');
        }

        $name = trim($this->request->getPost('name'));
        $description = trim($this->request->getPost('description'));

        if (empty($name)) {
            return redirect()->back()->with('error', 'Submeter name is required.')->withInput();
        }

        $submeterModel->insert([
            'user_id'       => $userId,
            'main_meter_id' => $mainMeter['id'],
            'name'          => $name,
            'description'   => $description,
            'status'        => 'active',
        ]);

        return redirect()->to('/submeters/' . $type)->with('success', 'Submeter "' . esc($name) . '" added successfully!');
    }

    public function update($id)
    {
        $userId = session()->get('userId');
        $submeterModel = new SubmeterModel();

        $submeter = $submeterModel->where('id', $id)->where('user_id', $userId)->first();
        if (!$submeter) {
            return redirect()->back()->with('error', 'Submeter not found.');
        }

        $name = trim($this->request->getPost('name'));
        $description = trim($this->request->getPost('description'));
        $status = in_array($this->request->getPost('status'), ['active', 'inactive']) ? $this->request->getPost('status') : 'active';

        if (empty($name)) {
            return redirect()->back()->with('error', 'Submeter name cannot be empty.')->withInput();
        }

        $submeterModel->update($id, [
            'name'        => $name,
            'description' => $description,
            'status'      => $status,
        ]);

        // Get main meter to redirect back to correct type
        $mainMeterModel = new MainMeterModel();
        $mainMeter = $mainMeterModel->find($submeter['main_meter_id']);
        $type = $mainMeter ? $mainMeter['type'] : 'electricity';

        return redirect()->to('/submeters/' . $type)->with('success', 'Submeter updated successfully!');
    }

    public function delete($id)
    {
        $userId = session()->get('userId');
        $submeterModel = new SubmeterModel();

        $submeter = $submeterModel->where('id', $id)->where('user_id', $userId)->first();
        if (!$submeter) {
            return redirect()->back()->with('error', 'Submeter not found.');
        }

        $mainMeterModel = new MainMeterModel();
        $mainMeter = $mainMeterModel->find($submeter['main_meter_id']);
        $type = $mainMeter ? $mainMeter['type'] : 'electricity';

        $submeterModel->delete($id);

        return redirect()->to('/submeters/' . $type)->with('success', 'Submeter "' . esc($submeter['name']) . '" removed successfully.');
    }

    public function updateMainMeter($id)
    {
        $userId = session()->get('userId');
        $mainMeterModel = new MainMeterModel();

        $mainMeter = $mainMeterModel->where('id', $id)->where('user_id', $userId)->first();
        if (!$mainMeter) {
            return redirect()->back()->with('error', 'Main meter not found.');
        }

        $name = trim($this->request->getPost('name'));
        $accountNumber = trim($this->request->getPost('account_number'));

        $updateData = [];
        if (!empty($name)) {
            $updateData['name'] = $name;
        }
        $updateData['account_number'] = $accountNumber;

        $mainMeterModel->update($id, $updateData);

        return redirect()->to('/submeters/' . $mainMeter['type'])->with('success', 'Main meter details updated.');
    }
}

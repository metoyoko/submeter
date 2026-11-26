<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\MainMeterModel;
use App\Models\SubmeterModel;
use App\Models\BillingCycleModel;
use CodeIgniter\Controller;

class AdminController extends Controller
{
    protected $helpers = ['form', 'url'];

    public function index()
    {
        $userModel = new UserModel();
        $db = \Config\Database::connect();

        $currentUserId = session()->get('userId');
        $currentUserRole = session()->get('userRole');

        $search = trim($this->request->getGet('search') ?? '');
        $roleFilter = $this->request->getGet('role');

        $builder = $userModel;
        if (!empty($search)) {
            $builder = $builder->groupStart()
                               ->like('name', $search)
                               ->orLike('email', $search)
                               ->groupEnd();
        }
        if (!empty($roleFilter) && in_array($roleFilter, ['user', 'admin', 'superadmin'])) {
            $builder = $builder->where('role', $roleFilter);
        }

        $perPage = 8;
        $users = $builder->orderBy('id', 'DESC')->paginate($perPage);

        foreach ($users as &$u) {
            $u['submeter_count'] = $db->table('submeters')->where('user_id', $u['id'])->countAllResults();
            $u['cycle_count']    = $db->table('billing_cycles')->where('user_id', $u['id'])->countAllResults();
        }
        unset($u);

        // System overview statistics
        $stats = [
            'total_users'       => $db->table('users')->countAllResults(),
            'superadmin_count'  => $db->table('users')->where('role', 'superadmin')->countAllResults(),
            'admin_count'       => $db->table('users')->where('role', 'admin')->countAllResults(),
            'user_count'        => $db->table('users')->where('role', 'user')->countAllResults(),
            'total_submeters'   => $db->table('submeters')->countAllResults(),
            'total_cycles'      => $db->table('billing_cycles')->countAllResults(),
            'total_billed'      => (float) $db->table('billing_cycles')->selectSum('total_amount')->get()->getRow()->total_amount ?? 0,
        ];

        return view('admin/users', [
            'title'           => 'User & Role Management - Admin Panel',
            'users'           => $users,
            'pager'           => $userModel->pager,
            'search'          => $search,
            'roleFilter'      => $roleFilter,
            'stats'           => $stats,
            'currentUserId'   => $currentUserId,
            'currentUserRole' => $currentUserRole,
        ]);
    }

    public function createUser()
    {
        $currentUserRole = session()->get('userRole');

        $rules = [
            'name'     => 'required|min_length[2]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[user,admin,superadmin]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $targetRole = $this->request->getPost('role');

        // Only superadmin can create admins or superadmins
        if ($currentUserRole !== 'superadmin' && in_array($targetRole, ['admin', 'superadmin'])) {
            return redirect()->back()->withInput()->with('error', 'Only Superadmins can create Admin or Superadmin accounts.');
        }

        $userModel = new UserModel();
        $userId = $userModel->insert([
            'name'     => trim($this->request->getPost('name')),
            'email'    => strtolower(trim($this->request->getPost('email'))),
            'password' => $this->request->getPost('password'),
            'role'     => $targetRole,
        ]);

        if ($userId) {
            $userModel->setupDefaultMeters($userId);
            return redirect()->to('/admin/users')->with('success', 'User created successfully with role: ' . strtoupper($targetRole));
        }

        return redirect()->back()->withInput()->with('error', 'Failed to create user.');
    }

    public function updateRole($id)
    {
        $currentUserRole = session()->get('userRole');
        $currentUserId   = session()->get('userId');

        if ($currentUserRole !== 'superadmin') {
            return redirect()->to('/admin/users')->with('error', 'Only Superadmins are authorized to change user roles.');
        }

        $newRole = $this->request->getPost('role');
        if (!in_array($newRole, ['user', 'admin', 'superadmin'])) {
            return redirect()->back()->with('error', 'Invalid role selected.');
        }

        $userModel = new UserModel();
        $targetUser = $userModel->find($id);

        if (!$targetUser) {
            return redirect()->back()->with('error', 'User not found.');
        }

        // Prevent demoting the last superadmin
        if ($targetUser['role'] === 'superadmin' && $newRole !== 'superadmin') {
            $superadminCount = $userModel->where('role', 'superadmin')->countAllResults();
            if ($superadminCount <= 1) {
                return redirect()->back()->with('error', 'Cannot demote the only remaining Superadmin in the system.');
            }
        }

        $userModel->update($id, ['role' => $newRole]);

        // If current logged-in user changed their own role, update their session
        if ((int)$id === (int)$currentUserId) {
            session()->set('userRole', $newRole);
        }

        return redirect()->to('/admin/users')->with('success', 'Role for ' . esc($targetUser['name']) . ' changed to ' . strtoupper($newRole));
    }

    public function deleteUser($id)
    {
        $currentUserRole = session()->get('userRole');
        $currentUserId   = session()->get('userId');

        if ((int)$id === (int)$currentUserId) {
            return redirect()->back()->with('error', 'You cannot delete your own account while logged in.');
        }

        $userModel = new UserModel();
        $targetUser = $userModel->find($id);

        if (!$targetUser) {
            return redirect()->back()->with('error', 'User not found.');
        }

        // Admins cannot delete other admins or superadmins
        if ($currentUserRole === 'admin' && in_array($targetUser['role'], ['admin', 'superadmin'])) {
            return redirect()->back()->with('error', 'Admins cannot delete other Admin or Superadmin accounts.');
        }

        // Superadmins cannot delete the last superadmin
        if ($targetUser['role'] === 'superadmin') {
            $superadminCount = $userModel->where('role', 'superadmin')->countAllResults();
            if ($superadminCount <= 1) {
                return redirect()->back()->with('error', 'Cannot delete the only Superadmin in the system.');
            }
        }

        $userModel->delete($id);

        return redirect()->to('/admin/users')->with('success', 'User "' . esc($targetUser['name']) . '" deleted.');
    }
}

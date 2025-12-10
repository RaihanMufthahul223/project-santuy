<?php

class Admin extends Controller
{

    // Halaman Dashboard Admin
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/home');
            exit;
        }

        if ($_SESSION['is_admin'] != 1) {
            header('Location: ' . BASEURL . '/home');
            exit;
        }

        $data['judul'] = 'Admin Dashboard';
        $data['pending_deposits'] = $this->model('Deposit_model')->getPendingDeposits();

        $this->view('templates/account/header', $data);
        $this->view('admin/index', $data);
        $this->view('templates/account/footer', $data);
    }

    public function approve($deposit_id)
    {
        
        $deposit = $this->model('Deposit_model')->getDepositById($deposit_id);

        if (!$deposit || $deposit['status'] != 'Pending') {
            header('Location: ' . BASEURL . '/admin');
            exit;
        }

        $user_id = $deposit['user_id'];
        $plan_id = $deposit['plan_id'];
        $amount  = floatval($deposit['amount']); 

       $plan = $this->model('Plan_model')->getPlanById($plan_id);

        if ($plan) {
            $new_rate = floatval($plan['earning_rate']);
            
            $real_price = floatval($plan['price']); 

            $db = new Database;
            $query = "UPDATE users SET profit_rate = :rate, plan_id = :pid WHERE id = :uid";
            $db->query($query);
            $db->bind('rate', $new_rate);
            $db->bind('pid', $plan_id);
            $db->bind('uid', $user_id);
            $db->execute();

            $this->model('Deposit_model')->updateStatus($deposit_id, 'Approved');

            $this->model('User_model')->processReferralBonus($user_id, $real_price);
        }

        header('Location: ' . BASEURL . '/admin');
    }

    // Proses Reject
    public function reject($deposit_id)
    {
        $this->model('Deposit_model')->updateStatus($deposit_id, 'Rejected');
        header('Location: ' . BASEURL . '/admin');
    }

    // Halaman Daftar User (Manage Users)
    public function users()
    {
        $data['judul'] = 'Manage Users';
        $data['users'] = $this->model('User_model')->getAllUsers();

        $this->view('templates/home/header', $data);
        $this->view('admin/users', $data);
        $this->view('templates/payouts/footer', $data);
    }

    // Proses Tambah/Kurang Saldo
    public function updateBalance()
    {
        // Validasi Input
        if (!isset($_POST['user_id']) || !isset($_POST['amount']) || !isset($_POST['type'])) {
            Flasher::setFlash('fail', 'Data is incomplete.', 'danger');
            header('Location: ' . BASEURL . '/admin/users');
            exit;
        }

        $user_id = $_POST['user_id'];
        $amount  = floatval($_POST['amount']);
        $type    = $_POST['type']; // 'add' atau 'sub'

        if ($amount <= 0) {
            Flasher::setFlash('fail', 'The amount must be greater than 0.', 'danger');
            header('Location: ' . BASEURL . '/admin/users');
            exit;
        }

        // Eksekusi Model
        if ($this->model('User_model')->manualBalanceUpdate($user_id, $amount, $type)) {
            $msg = ($type == 'add') ? 'added to' : 'subtracted from';
            Flasher::setFlash('berhasil', "Balance successful $msg user.", 'success');
        } else {
            Flasher::setFlash('fail', 'An error occurred', 'danger');
        }

        header('Location: ' . BASEURL . '/admin/users');
        exit;
    }
}

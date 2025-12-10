<?php

class Account extends Controller
{

    public function __construct()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/home');
            exit;
        }
    }

    public function index()
    {
        $data['judul'] = 'TETHER STAKE';
        $user_id = $_SESSION['user_id'];
        // 1. Ambil data user terbaru
        $user = $this->model('User_model')->getUserById($_SESSION['user_id']);

        if (!$user) {
            header('Location: ' . BASEURL . '/auth/logout');
            exit;
        }

        $data['user'] = $user;

        // Default Plan
        $data['user_plan'] = 'Free Basic';
        
        if (isset($user['plan_id']) && $user['plan_id'] > 0) {
            $plan = $this->model('Plan_model')->getPlanById($user['plan_id']);
            if ($plan) {
                $data['user_plan'] = $plan['name']; 
            }
        }

        $data['finances'] = $this->model('Transaction_model')->getUserTransactions($user_id);

        $data['referrals'] = $this->model('User_model')->getReferrals($user_id);

        $this->view('templates/account/header', $data);
        $this->view('account/index', $data);
        $this->view('templates/account/footer');
    }
}

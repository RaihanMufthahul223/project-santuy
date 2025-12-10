<?php

class Home extends Controller {
    public function index()
    {
        $data['judul'] = 'TETHER STAKE';
        $data['ref_code'] = isset($_GET['ref']) ? $_GET['ref'] : '';
        
        // Data Default
        $data['active_plan'] = ['name' => 'Free Basic', 'earning_rate' => '0.00100000'];
        $data['pending_deposit'] = false; 
        $data['user_balance'] = 0;

        if(isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            
            $user = $this->model('User_model')->getUserById($user_id);
            
            if($user) {
                $data['user_balance'] = floatval($user['balance']);
                if (isset($user['plan_id']) && $user['plan_id'] > 0) {
                    $plan = $this->model('Plan_model')->getPlanById($user['plan_id']);
                    if($plan) $data['active_plan'] = $plan;
                } else if (isset($user['profit_rate'])) {
                     $data['active_plan']['earning_rate'] = $user['profit_rate'];
                }
            }

            require_once '../app/model/Deposit_model.php';
            $depositModel = new Deposit_model();
            $data['pending_deposit'] = $depositModel->getUserPendingDeposit($user_id);
        }
        
        $this->view('templates/home/header', $data);
        $this->view('home/index', $data);
        $this->view('templates/home/footer');
    }
}
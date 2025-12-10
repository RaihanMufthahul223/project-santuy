<?php

class Deposit extends Controller
{

    // Method: User Konfirmasi Pembayaran
   public function confirmPayment($plan_id)
    {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/home'); exit;
        }
        
        $user_id = $_SESSION['user_id'];
        
        $plan = $this->model('Plan_model')->getPlanById($plan_id);
        if(!$plan) {
            header('Location: ' . BASEURL . '/home'); exit;
        }

        if(empty($_POST['wallet_sender']) || empty($_POST['trx_hash'])) {
            Flasher::setFlash('fail', 'Payment data is incomplete.', 'danger');
            header('Location: ' . BASEURL . '/home'); exit;
        }

        $amount = $plan['price'];
        $wallet_sender = $_POST['wallet_sender'];
        $trx_hash = $_POST['trx_hash'];

        if( $this->model('Deposit_model')->createRequest($user_id, $plan_id, $amount, $wallet_sender, $trx_hash) > 0 ) {
            
            Flasher::setFlash('success', 'Payment proof sent! Please wait for admin verification.', 'success');
            header('Location: ' . BASEURL . '/home');
            exit;
                
        } else {
            Flasher::setFlash('fail', 'failed', 'danger');
                header('Location: ' . BASEURL . '/home');
                exit;
        }
    }
}

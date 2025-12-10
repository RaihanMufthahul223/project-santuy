<?php

class Payouts extends Controller
{
    public function __construct()
    {
        // Cek Session
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/home');
            exit;
        }
    }
    public function index()
    {
        $data['judul'] = 'TETHER STAKE';

        $data['transactions'] = $this->model('Transaction_model')->getAllTransactions();

        // Memanggil view header, index, dan footer
        $this->view('templates/payouts/header', $data);
        $this->view('payouts/index', $data);
        $this->view('templates/payouts/footer', $data);
    }

    public function process()
    {

        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/home');
            exit;
        }

        $user_id = $_SESSION['user_id']; 
        $walletAddress = $_POST['wallet_address'];

        $withdrawAmount = isset($_POST['withdraw_amount']) ? floatval($_POST['withdraw_amount']) : 0; // Parameter 3

        // 3. Validasi
        if (empty($walletAddress)) {
            Flasher::setFlash('fail', 'The wallet address must be filled in.', 'danger');
            header('Location: ' . BASEURL . '/home');
            exit;
        }

        if ($withdrawAmount < 5) {
            Flasher::setFlash('fail', 'Insufficient or empty balance.', 'danger');
            header('Location: ' . BASEURL . '/home');
            exit;
        }

        if ($this->model('Transaction_model')->createTransaction($user_id, $walletAddress, $withdrawAmount)) {

            Flasher::setFlash('success', 'Withdrawal request sent!', 'success');
            header('Location: ' . BASEURL . '/home');
            exit;
        } else {
            Flasher::setFlash('fail', 'Transaction failed.', 'danger');
            header('Location: ' . BASEURL . '/home');
            exit;
        }
    }
}

<?php

class AdminPayouts extends Controller {

    public function __construct()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/home');
            exit;
        }

        if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
            Flasher::setFlash('fail', 'You do not have admin access.', 'danger');
            header('Location: ' . BASEURL . '/account');
            exit;
        }
    }

    public function index()
    {
        $data['judul'] = 'Manage Payouts';
        
        // Ambil semua data transaksi
        $data['transactions'] = $this->model('Transaction_model')->getAllTransactionsAdmin();

        $this->view('templates/payouts/header', $data);
        $this->view('admin/payouts', $data);
        $this->view('templates/payouts/footer', $data);
    }

    // Proses Approve Transaksi
    public function approve($id)
    {
        if ($this->model('Transaction_model')->updateStatus($id, 'Paid') > 0) {
            Flasher::setFlash('success', 'The transaction status has been changed to Paid.', 'success');
        } else {
            Flasher::setFlash('fail', 'Failed to update status.', 'danger');
        }
        header('Location: ' . BASEURL . '/AdminPayouts');
        exit;
    }
    
    // Proses Reject
    public function reject($id)
    {
        if ($this->model('Transaction_model')->updateStatus($id, 'Rejected') > 0) {
            Flasher::setFlash('warning', 'Transaction declined.', 'warning');
        }
        header('Location: ' . BASEURL . '/AdminPayouts');
        exit;
    }
}
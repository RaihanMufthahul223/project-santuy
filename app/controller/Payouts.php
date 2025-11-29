<?php

class Payouts extends Controller {
    public function index()
    {
        $data['judul'] = 'TETHER STAKE';
        
        // Memanggil view header, index, dan footer
        $this->view('templates/payouts/header', $data);
        $this->view('payouts/index', $data);
        $this->view('templates/payouts/footer', $data);
    }

}
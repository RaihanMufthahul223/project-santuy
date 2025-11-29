<?php

class Account extends Controller {
    public function index()
    {
        $data['judul'] = 'TETHER STAKE';
        
        // Memanggil view header, index, dan footer
        $this->view('templates/account/header', $data);
        $this->view('account/index', $data);
        $this->view('templates/account/footer');
    }

}
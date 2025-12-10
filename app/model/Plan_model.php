<?php

class Plan_model {
    private $table = 'plans';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    // Ambil semua paket (Untuk ditampilkan di halaman Home/Pricing)
    public function getAllPlans()
    {
        $this->db->query('SELECT * FROM ' . $this->table);
        return $this->db->resultSet();
    }

    // Ambil detail paket berdasarkan ID (Untuk proses Pembelian/Deposit)
    public function getPlanById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    // Ambil detail paket berdasarkan Earning Rate (Untuk validasi dashboard User)
    // Digunakan untuk menampilkan nama paket aktif di halaman Akun
    public function getPlanByRate($rate)
    {
        // LIMIT 1 memastikan kita hanya mengambil satu paket jika ada rate yang sama
        $this->db->query("SELECT * FROM " . $this->table . " WHERE earning_rate = :rate LIMIT 1");
        $this->db->bind('rate', $rate);
        return $this->db->single();
    }
}
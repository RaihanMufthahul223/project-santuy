<?php

class Deposit_model
{
    private $table = 'deposits';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }
   public function createRequest($user_id, $plan_id, $amount, $wallet_sender, $trx_hash)
    {
        $query = "INSERT INTO deposits (user_id, plan_id, amount, status, wallet_sender, trx_hash) 
                  VALUES (:uid, :pid, :amt, 'Pending', :wallet, :txid)";
        
        $this->db->query($query);
        $this->db->bind('uid', $user_id);
        $this->db->bind('pid', $plan_id);
        $this->db->bind('amt', $amount);
        $this->db->bind('wallet', $wallet_sender); // Bind baru
        $this->db->bind('txid', $trx_hash);       // Bind baru
        
        $this->db->execute();
        return $this->db->rowCount();
    }

    // Ambil Semua Deposit Pending (Untuk Admin)
    public function getPendingDeposits()
    {
       $query = "SELECT d.*, 
                         u.username as username, 
                         u.email as user_email, 
                         p.name as plan_name 
                  FROM deposits d
                  JOIN users u ON d.user_id = u.id
                  JOIN plans p ON d.plan_id = p.id
                  WHERE d.status = 'Pending'
                  ORDER BY d.created_at DESC";

        $this->db->query($query);
        return $this->db->resultSet();
    }

    // Update Status Deposit (Approved/Rejected)
    public function updateStatus($id, $status)
    {
        $this->db->query("UPDATE deposits SET status = :status WHERE id = :id");
        $this->db->bind('status', $status);
        $this->db->bind('id', $id);
        $this->db->execute();
    }

    // Ambil detail deposit berdasarkan ID
    public function getDepositById($id)
    {
        $this->db->query("SELECT * FROM deposits WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function getUserPendingDeposit($user_id)
    {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE user_id = :uid AND status = 'Pending' 
                  ORDER BY created_at DESC LIMIT 1";
                  
        $this->db->query($query);
        $this->db->bind('uid', $user_id);
        return $this->db->single();
    }
}

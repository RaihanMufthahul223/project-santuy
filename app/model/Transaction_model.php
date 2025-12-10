<?php

class Transaction_model
{
    private $table = 'transactions';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllTransactions()
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' ORDER BY created_at DESC LIMIT 20');
        return $this->db->resultSet();
    }

    public function createTransaction($user_id, $wallet_address, $amount)
    {
        try {
            // 1. Mulai Transaksi
            $this->db->query("START TRANSACTION");
            $this->db->execute();

            $queryUser = "UPDATE users SET balance = balance - :amount 
                          WHERE id = :id AND balance >= :amount";

            $this->db->query($queryUser);
            $this->db->bind('amount', $amount);
            $this->db->bind('id', $user_id);
            $this->db->execute();

            if ($this->db->rowCount() == 0) {
                $this->db->query("ROLLBACK");
                $this->db->execute();
                return false;
            }

            $trx_id = 'TX-' . strtoupper(substr(md5(uniqid()), 0, 8));

            $queryTrans = "INSERT INTO transactions (account_id, wallet_address, amount, trx_id, status) 
                           VALUES (:uid, :wallet, :amount, :trx_id, :status)";

            $this->db->query($queryTrans);

            $this->db->bind('uid', $user_id);
            $this->db->bind('wallet', $wallet_address);
            $this->db->bind('amount', $amount);
            $this->db->bind('trx_id', $trx_id);
            $this->db->bind('status', 'Pending');

            $this->db->execute();

            $this->db->query("COMMIT");
            $this->db->execute();

            return true;
        } catch (Exception $e) {
            $this->db->query("ROLLBACK");
            $this->db->execute();
            return false;
        }
    }

    public function getUserTransactions($user_id)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE account_id = :uid ORDER BY created_at DESC";
        $this->db->query($query);
        $this->db->bind('uid', $user_id);
        return $this->db->resultSet();
    }

    // Admin Fitur

    public function getAllTransactionsAdmin()
    {
        $query = "SELECT t.*, u.username, u.email 
                  FROM transactions t
                  JOIN users u ON t.account_id = u.id
                  ORDER BY CASE WHEN t.status = 'Pending' THEN 0 ELSE 1 END, t.created_at DESC";

        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function updateStatus($trx_id, $status)
    {
        $query = "UPDATE transactions SET status = :status WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('status', $status);
        $this->db->bind('id', $trx_id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}

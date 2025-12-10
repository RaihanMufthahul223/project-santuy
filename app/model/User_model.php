<?php

class User_model
{
    private $table = 'users';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function generateAccountId()
    {
        $unique = false;
        $random_id = '';

        while (!$unique) {
            $random_id = mt_rand(10000, 99999);

            $this->db->query('SELECT id FROM ' . $this->table . ' WHERE account_id = :account_id');
            $this->db->bind('account_id', $random_id);
            $this->db->execute();

            if ($this->db->rowCount() == 0) {
                $unique = true;
            }
        }

        return $random_id;
    }

    public function addUser($data)
    {
        $account_id = $this->generateAccountId();
        $referrer_id = null;

        if (!empty($data['ref_code'])) {
            $referrer = $this->getUserByAccountId($data['ref_code']);
            if ($referrer) {
                $referrer_id = $referrer['id'];
            }
        }

        $query = "INSERT INTO users (username, email, password, account_id, referred_by) 
                  VALUES (:username, :email, :password, :account_id, :referred_by)";

        $this->db->query($query);
        $this->db->bind('username', $data['username']);
        $this->db->bind('email', $data['email']);
        $this->db->bind('password', password_hash($data['password'], PASSWORD_DEFAULT));
        $this->db->bind('account_id', $account_id);
        $this->db->bind('referred_by', $referrer_id);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getUserByEmail($email)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE email=:email');

        $this->db->bind('email', $email);
        return $this->db->single();
    }

    public function getUserByAccountId($account_id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE account_id = :aid');
        $this->db->bind('aid', $account_id);
        return $this->db->single();
    }

    public function getUserById($id)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id=:id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function processReferralBonus($user_id, $amount)
    {
        $this->db->query("SELECT referred_by FROM users WHERE id = :id");
        $this->db->bind('id', $user_id);
        $user = $this->db->single();

        if ($user && $user['referred_by']) {
            $referrer_id = $user['referred_by'];

            $bonus = $amount * 0.10;

            $query = "UPDATE users SET balance = balance + :bonus WHERE id = :id";
            $this->db->query($query);
            $this->db->bind('bonus', $bonus);
            $this->db->bind('id', $referrer_id);
            $this->db->execute();

            return true;
        }

        return false;
    }

    public function updateAllUserProfits()
    {
        $today = date('Y-m-d');
        
        $query = "UPDATE users 
                  SET balance = balance + profit_rate, 
                      last_profit_date = :today 
                  WHERE (last_profit_date != :today OR last_profit_date IS NULL) 
                  AND profit_rate > 0";

        $this->db->query($query);
        $this->db->bind('today', $today);
        $this->db->execute();

        return $this->db->rowCount();
    }

    public function getReferrals($user_id)
    {
        $query = "SELECT username, email, created_at, plan_id 
                  FROM " . $this->table . " 
                  WHERE referred_by = :uid 
                  ORDER BY created_at DESC";
                  
        $this->db->query($query);
        $this->db->bind('uid', $user_id);
        return $this->db->resultSet();
    }

    public function setResetToken($email, $token)
    {
        // Token berlaku selama 1 jam (3600 detik)
        $expiry = date('Y-m-d H:i:s', time() + 3600); 

        $query = "UPDATE users SET reset_token = :token, reset_expiry = :expiry WHERE email = :email";
        $this->db->query($query);
        $this->db->bind('token', $token);
        $this->db->bind('expiry', $expiry);
        $this->db->bind('email', $email);
        $this->db->execute();
        
        return $this->db->rowCount();
    }

    public function getUserByToken($token)
    {
        $now = date('Y-m-d H:i:s');
        
        $query = "SELECT * FROM users WHERE reset_token = :token AND reset_expiry > :now";
        $this->db->query($query);
        $this->db->bind('token', $token);
        $this->db->bind('now', $now);
        return $this->db->single();
    }

    public function updatePassword($id, $newPassword)
    {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $query = "UPDATE users SET password = :pass, reset_token = NULL, reset_expiry = NULL WHERE id = :id";
        
        $this->db->query($query);
        $this->db->bind('pass', $hash);
        $this->db->bind('id', $id);
        $this->db->execute();
        
        return $this->db->rowCount();
    }


    // Admin

    public function getAllUsers()
    {
        $this->db->query("SELECT * FROM users ORDER BY created_at DESC");
        return $this->db->resultSet();
    }

    public function manualBalanceUpdate($user_id, $amount, $type)
    {
        if ($type == 'add') {
            $query = "UPDATE users SET balance = balance + :amount WHERE id = :id";
        } else {
            $query = "UPDATE users SET balance = GREATEST(0, balance - :amount) WHERE id = :id";
        }
        
        $this->db->query($query);
        $this->db->bind('amount', $amount);
        $this->db->bind('id', $user_id);
        
        try {
            $this->db->execute();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}

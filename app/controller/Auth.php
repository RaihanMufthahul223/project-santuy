<?php

class Auth extends Controller
{
    public function index()
    {
        if(isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/account');
            exit;
        }
        header('Location: ' . BASEURL . '/home');
        exit;
    }

    public function login()
    {
        if (empty($_POST)) {
            header('Location: ' . BASEURL . '/home');
            exit;
        }

        $email = $_POST['email'];
        $password = $_POST['password'];

        $data['user'] = $this->model('User_model')->getUserByEmail($email);
        $user = $data['user'];

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['account_id'] = $user['account_id'];
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['balance'] = $user['balance'];
                $_SESSION['is_admin'] = $user['is_admin'];

                Flasher::setFlash('success', 'login, welcome!', 'success');
                header('Location: ' . BASEURL . '/home');
                exit;
            } else {
                Flasher::setFlash('fail', 'wrong email/password.', 'danger');
                header('Location: ' . BASEURL . '/home');
                exit;
            }
        } else {
            Flasher::setFlash('fail', 'email not found.', 'danger');
            header('Location: ' . BASEURL . '/home');
            exit;
        }
    }

    public function processingRegist()
    {
        if ($this->model('User_model')->addUser($_POST) > 0) {
            Flasher::setFlash('success', 'Registration successful, please log in!', 'success');
            header('Location: ' . BASEURL . '/home');
        } else {
            Flasher::setFlash('fail', 'Registration fail.', 'danger');
            header('Location: ' . BASEURL . '/home');
        }
    }

    public function logout()
    {
        session_unset();
        session_destroy();
        header('Location: ' . BASEURL . '/home');
        exit;
    }

    public function forgot()
    {
        $data['judul'] = 'Forgot Password';
        $this->view('templates/home/header', $data);
        $this->view('auth/forgot', $data);
        $this->view('templates/home/footer');
    }

    public function processForgot()
    {
        $email = $_POST['email'];
        $user = $this->model('User_model')->getUserByEmail($email);

        if ($user) {
        
            $token = bin2hex(random_bytes(32));
            
            // Simpan ke Database
            $this->model('User_model')->setResetToken($email, $token);

            $resetLink = BASEURL . "/auth/reset/" . $token;
            
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <body style='background:#f0f2f5;'></body>
            <script>
                setTimeout(() => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Email Sent',
                        html: 'Please click this link to reset your password: <br><br><a href=\"$resetLink\" style=\"color:blue; font-weight:bold;\">CLICK HERE TO RESET</a><br><br>',
                        allowOutsideClick: false,
                        showConfirmButton: false
                    });
                }, 100);
            </script>
            ";
            exit;

        } else {
            Flasher::setFlash('fail', 'Email is not registered.', 'danger');
            header('Location: ' . BASEURL . '/auth/forgot');
            exit;
        }
    }

    public function reset($token)
    {
        $user = $this->model('User_model')->getUserByToken($token);

        if (!$user) {
            Flasher::setFlash('fail', 'The reset link is invalid or has expired.', 'danger');
            header('Location: ' . BASEURL . '/auth');
            exit;
        }

        $data['judul'] = 'Reset Password';
        $data['token'] = $token;

        $this->view('templates/home/header', $data);
        $this->view('auth/reset', $data);
        $this->view('templates/home/footer');
    }

    public function processReset()
    {
        $token = $_POST['token'];
        $pass1 = $_POST['password'];
        $pass2 = $_POST['conf_password'];

        if ($pass1 !== $pass2) {
            Flasher::setFlash('fail', 'Password confirmation does not match.', 'danger');
            header('Location: ' . BASEURL . '/auth/reset/' . $token);
            exit;
        }

        $user = $this->model('User_model')->getUserByToken($token);
        
        if ($user) {
            $this->model('User_model')->updatePassword($user['id'], $pass1);
            
            Flasher::setFlash('success', 'Password has been successfully changed! Please log in.', 'success');
            header('Location: ' . BASEURL . '/home'); 
            exit;
        } else {
            Flasher::setFlash('fail', 'Invalid token.', 'danger');
            header('Location: ' . BASEURL . '/auth');
            exit;
        }
    }
}

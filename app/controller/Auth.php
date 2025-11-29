<?php

class Auth extends Controller
{

    // Tampilkan Halaman Login
    // public function index()
    // {
    //     $data['judul'] = 'Login';
    //     $this->view('templates/header', $data);
    //     $this->view('auth/login', $data);
    //     $this->view('templates/footer');
    // }

    // Proses Login
    public function login()
    {
        if (empty($_POST)) {
            // Jika user coba akses langsung lewat URL tanpa kirim form
            header('Location: ' . BASEURL . '/auth');
            exit;
        }

        $email = $_POST['email'];
        $password = $_POST['password'];

        $data['user'] = $this->model('User_model')->getUserByEmail($email);

        $user = $data['user'];
        if ($user) {
            if (password_verify($_POST['password'], $user['password'])) {
                $_SESSION['user_id'] = $user['id'];

                Flasher::setFlash('berhasil', 'login, selamat datang!', 'success');

                header('Location: ' . BASEURL . '/account');
                exit;
            } else {
                Flasher::setFlash('gagal', 'login, password salah.', 'danger');

                header('Location: ' . BASEURL . '/home');
                exit;
            }
        } else {
            Flasher::setFlash('gagal', 'login, username tidak ditemukan.', 'danger');

            header('Location: ' . BASEURL . '/home');
            exit;
        }
    }

    // Tampilkan Halaman Register
    public function register()
    {
        $data['judul'] = 'Register';
        $this->view('templates/header', $data);
        $this->view('auth/register', $data);
        $this->view('templates/footer');
    }

    // Proses Register
    public function prosesRegister()
    {
        if ($this->model('User_model')->tambahUser($_POST) > 0) {
            Flasher::setFlash('berhasil', 'Registration success!', 'success');
        } else {
           Flasher::setFlash('gagal', 'login, password salah.', 'danger');
        }
    }

    // Logout
    public function logout()
    {
        session_unset();
        session_destroy();
        header('Location: ' . BASEURL . '/home');
        exit;
    }
}

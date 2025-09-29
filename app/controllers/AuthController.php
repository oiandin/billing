<?php

class AuthController extends Controller
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = $this->model('User');
    }

    public function index()
    {
        $this->login();
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $data = [
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'confirm_password' => trim($_POST['confirm_password']),
                'name_err' => '', 'email_err' => '', 'password_err' => '', 'confirm_password_err' => ''
            ];

            if (empty($data['name'])) { $data['name_err'] = 'Nama tidak boleh kosong'; }
            if (empty($data['email'])) { $data['email_err'] = 'Email tidak boleh kosong'; }
            elseif ($this->userModel->findUserByEmail($data['email'])) { $data['email_err'] = 'Email sudah terdaftar'; }
            if (empty($data['password'])) { $data['password_err'] = 'Password tidak boleh kosong'; }
            elseif (strlen($data['password']) < 6) { $data['password_err'] = 'Password minimal harus 6 karakter'; }
            if (empty($data['confirm_password'])) { $data['confirm_password_err'] = 'Konfirmasi password tidak boleh kosong'; }
            else { if ($data['password'] != $data['confirm_password']) { $data['confirm_password_err'] = 'Password tidak cocok'; } }

            if (empty($data['name_err']) && empty($data['email_err']) && empty($data['password_err']) && empty($data['confirm_password_err'])) {
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
                if ($this->userModel->register($data)) {
                    $_SESSION['flash_message'] = 'Registrasi berhasil! Silakan login.';
                    $_SESSION['flash_type'] = 'success';
                    header('Location: ' . BASE_URL . '/auth/login');
                    exit();
                } else { die('Terjadi kesalahan saat registrasi.'); }
            } else { $this->view('auth/register', $data); }
        } else {
            $data = [ 'name' => '', 'email' => '', 'password' => '', 'confirm_password' => '', 'name_err' => '', 'email_err' => '', 'password_err' => '', 'confirm_password_err' => '' ];
            $this->view('auth/register', $data);
        }
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $data = [
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'email_err' => '', 'password_err' => '',
            ];

            if (empty($data['email'])) { $data['email_err'] = 'Email tidak boleh kosong'; }
            if (empty($data['password'])) { $data['password_err'] = 'Password tidak boleh kosong'; }

            if ($this->userModel->findUserByEmail($data['email'])) {
            } else { $data['email_err'] = 'Email atau password salah'; }

            if (empty($data['email_err']) && empty($data['password_err'])) {
                $loggedInUser = $this->userModel->login($data['email'], $data['password']);
                if ($loggedInUser) {
                    $this->createUserSession($loggedInUser);
                } else {
                    $data['email_err'] = 'Email atau password salah';
                    $this->view('auth/login', $data);
                }
            } else {
                $this->view('auth/login', $data);
            }
        } else {
            $data = [ 'email' => '', 'password' => '', 'email_err' => '', 'password_err' => '' ];
            $this->view('auth/login', $data);
        }
    }

    public function createUserSession($user)
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['name'];
        header('Location: ' . BASE_URL . '/dashboard');
        exit();
    }

    public function logout()
    {
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL . '/auth/login');
        exit();
    }
}
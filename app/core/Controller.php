<?php
/*
 * Base Controller
 * Loads the models and views
 */
class Controller
{
    /**
     * Memuat file model
     */
    public function model($model)
    {
        // PERBAIKAN: Gunakan APPROOT untuk path absolut
        require_once APPROOT . '/models/' . $model . '.php';
        return new $model();
    }

    /**
     * Memuat file view
     */
    public function view($view, $data = [])
    {
        // Ekstrak data agar bisa diakses sebagai variabel di view
        // Contoh: $data['customers'] akan menjadi $customers
        extract($data);

        // PERBAIKAN: Gunakan APPROOT untuk path absolut
        if (file_exists(APPROOT . '/views/' . $view . '.php')) {
            require_once APPROOT . '/views/' . $view . '.php';
        } else {
            die('View tidak ditemukan: ' . $view);
        }
    }

    /**
     * Fungsi "Satpam" untuk memeriksa status login.
     */
    protected function authCheck()
    {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['flash_message'] = 'Anda harus login untuk mengakses halaman ini.';
            $_SESSION['flash_type'] = 'error';
            header('location: ' . BASE_URL . '/auth/login');
            exit();
        }
    }
}
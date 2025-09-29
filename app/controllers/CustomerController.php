<?php

require_once 'app/core/Controller.php';

class CustomerController extends Controller
{
    private $customerModel;
    private $userId; // Properti untuk menyimpan ID user yang login

    public function __construct()
    {
        $this->authCheck();
        $this->userId = $_SESSION['user_id']; 
        $this->customerModel = $this->model('Customer');
    }

    public function index()
    {
        // Berikan ID user ke model
        $this->customerModel = $this->model('Customer');
        $customers = $this->customerModel->getAll($this->userId);
        $this->view('templates/header');
        $this->view('customer/index', ['customers' => $customers]);
        $this->view('templates/footer');
    }

    public function create()
    {
        $customers = $this->customerModel->getAll($this->userId);
        $this->view('templates/header');
        $this->view('customer/create', ['customers' => $customers]);
        $this->view('templates/footer');
    }

    public function store()
    {
        $customers = $this->customerModel->getAll($this->userId);
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'phone' => trim($_POST['phone']),
                'address' => trim($_POST['address']),
                'user_id' => $this->userId // Tambahkan ID user
            ];

            if ($this->customerModel->create($data)) {
                $_SESSION['flash_message'] = 'Pelanggan baru berhasil ditambahkan.';
                $_SESSION['flash_type'] = 'success';
            } else {
                $_SESSION['flash_message'] = 'Gagal menambahkan pelanggan.';
                $_SESSION['flash_type'] = 'error';
            }
            header('Location: ' . BASE_URL . '/customer');
            exit();
        }
    }

    public function edit($id)
    {
        $customer = $this->customerModel->getById($id, $this->userId);
        // Keamanan tambahan: jika customer tidak ditemukan (karena bukan miliknya), tendang keluar
        if (!$customer) {
            header('Location: ' . BASE_URL . '/customer');
            exit();
        }

        $this->view('templates/header');
        $this->view('customer/edit', ['customer' => $customer]);
        $this->view('templates/footer');
    }
    
    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'id' => $id,
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'phone' => trim($_POST['phone']),
                'address' => trim($_POST['address']),
                'user_id' => $this->userId // Tambahkan ID user untuk verifikasi
            ];
            
            $this->customerModel->update($data);
            $_SESSION['flash_message'] = 'Data pelanggan berhasil diubah.';
            $_SESSION['flash_type'] = 'success';
            header('Location: ' . BASE_URL . '/customer');
            exit();
        }
    }

    public function delete($id)
    {
        $this->customerModel->delete($id, $this->userId);
        $_SESSION['flash_message'] = 'Pelanggan berhasil dihapus.';
        $_SESSION['flash_type'] = 'success';
        header('Location: ' . BASE_URL . '/customer');
        exit();
    }
}
<?php

require_once 'app/core/Controller.php';

class ProductController extends Controller
{
    private $productModel;
    private $userId;

    public function __construct()
    {
        $this->authCheck();
        $this->userId = $_SESSION['user_id'];
        
        // Panggil nama model yang benar
        $this->productModel = $this->model('Product');
    }

    public function index()
    {
        // Berikan ID user ke model
        $products = $this->productModel->getAll($this->userId);
        $this->view('templates/header');
        $this->view('product/index', ['products' => $products]);
        $this->view('templates/footer');
    }

    public function create()
    {
        $this->view('templates/header');
        $this->view('product/create', ['products' => $products]);
        $this->view('templates/footer');
    
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'name' => trim($_POST['name']),
                'description' => trim($_POST['description']),
                'price' => trim($_POST['price']),
                'user_id' => $this->userId // Tambahkan ID user
            ];

            if ($this->productModel->create($data)) {
                $_SESSION['flash_message'] = 'Produk baru berhasil ditambahkan.';
                $_SESSION['flash_type'] = 'success';
            } else {
                $_SESSION['flash_message'] = 'Gagal menambahkan produk.';
                $_SESSION['flash_type'] = 'error';
            }
            header('Location: ' . BASE_URL . '/product');
            exit();
        }
    }

    public function edit($id)
    {
        $product = $this->productModel->getById($id, $this->userId);

        // Keamanan tambahan: jika produk tidak ada atau bukan milik user, tendang keluar
        if (!$product) {
            $_SESSION['flash_message'] = 'Produk tidak ditemukan.';
            $_SESSION['flash_type'] = 'error';
            header('Location: ' . BASE_URL . '/product');
            exit();
        }
        
        $this->view('templates/header');
        $this->view('product/edit', ['product' => $product]);
        $this->view('templates/footer');
        
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'id' => $id,
                'name' => trim($_POST['name']),
                'description' => trim($_POST['description']),
                'price' => trim($_POST['price']),
                'user_id' => $this->userId // Tambahkan ID user untuk verifikasi
            ];
            
            $this->productModel->update($data);
            $_SESSION['flash_message'] = 'Data produk berhasil diubah.';
            $_SESSION['flash_type'] = 'success';
            header('Location: ' . BASE_URL . '/product');
            exit();
        }
    }

    public function delete($id)
    {
        if ($this->productModel->delete($id, $this->userId)) {
            $_SESSION['flash_message'] = 'Produk berhasil dihapus.';
            $_SESSION['flash_type'] = 'success';
        } else {
            // Ini akan menangani error jika produk sedang digunakan di invoice
            $_SESSION['flash_message'] = 'Gagal menghapus produk! Produk ini sedang digunakan di salah satu invoice.';
            $_SESSION['flash_type'] = 'error';
        }
        header('Location: ' . BASE_URL . '/product');
        exit();
    }
}
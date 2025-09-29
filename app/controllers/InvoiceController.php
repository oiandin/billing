<?php

require_once 'app/core/Controller.php';

class InvoiceController extends Controller
{
    private $invoiceModel;
    private $customerModel;
    private $productModel;
    private $userId;

    public function __construct()
    {
        $this->authCheck();
        $this->userId = $_SESSION['user_id'];
        
        $this->invoiceModel = $this->model('Invoice');
        $this->customerModel = $this->model('Customer');
        $this->productModel = $this->model('Product');
    }

    public function index()
    {
        $invoices = $this->invoiceModel->getAllInvoicesWithCustomer($this->userId);
        $this->view('templates/header');
        $this->view('invoice/index', ['invoices' => $invoices]);
        $this->view('templates/footer');
    }

    public function create()
    {
        $customers = $this->customerModel->getAll($this->userId);
        $products = $this->productModel->getAll($this->userId);

        $data = [
            'customers' => $customers,
            'products' => $products
        ];
        $this->view('templates/header');
        $this->view('invoice/create', $data);
        $this->view('templates/footer');
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST['user_id'] = $this->userId; // Tambahkan user_id ke data

            if ($this->invoiceModel->createInvoice($_POST)) {
                $_SESSION['flash_message'] = 'Invoice berhasil dibuat.';
                $_SESSION['flash_type'] = 'success';
                header('Location: ' . BASE_URL . '/invoice');
                exit();
            } else {
                die('Gagal membuat invoice.');
            }
        }
    }

    public function show($id)
    {
        // Ambil detail invoice dan pastikan itu milik user ini
        $invoice = $this->invoiceModel->getInvoiceDetails($id, $this->userId);

        // KEAMANAN: Jika invoice tidak ada atau bukan milik user, tendang keluar
        if (!$invoice) {
            $_SESSION['flash_message'] = 'Invoice tidak ditemukan atau Anda tidak memiliki akses.';
            $_SESSION['flash_type'] = 'error';
            header('Location: ' . BASE_URL . '/invoice');
            exit();
        }

        $items = $this->invoiceModel->getInvoiceItems($id);
        
        $data = [
            'invoice' => $invoice,
            'items' => $items
        ];
        
        $this->view('templates/header');
        $this->view('invoice/show', $data); 
        $this->view('templates/footer');
    }

    public function markAsPaid($id)
    {
        // Panggil updateStatus dengan menyertakan user_id untuk keamanan
        if ($this->invoiceModel->updateStatus($id, 'Lunas', $this->userId)) {
            $_SESSION['flash_message'] = 'Status invoice berhasil diubah menjadi Lunas.';
            $_SESSION['flash_type'] = 'success';
        } else {
            $_SESSION['flash_message'] = 'Gagal mengubah status invoice.';
            $_SESSION['flash_type'] = 'error';
        }
        header('Location: ' . BASE_URL . '/invoice/show/' . $id);
        exit();
    }


    public function edit($id)
    {
        $invoice = $this->invoiceModel->getInvoiceDetails($id, $this->userId);
        if (!$invoice) {
            header('Location: ' . BASE_URL . '/invoice'); exit();
        }

        $data = [
            'invoice' => $invoice,
            'items' => $this->invoiceModel->getInvoiceItems($id),
            'customers' => $this->customerModel->getAll($this->userId),
            'products' => $this->productModel->getAll($this->userId)
        ];
        $this->view('templates/header');
        $this->view('invoice/edit', $data);
        $this->view('templates/footer');
    }

    /**
     * Memproses data dari form edit.
     */
    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST['id'] = $id;
            $_POST['user_id'] = $this->userId;
            
            $this->invoiceModel->update($_POST);
            $_SESSION['flash_message'] = 'Invoice berhasil diperbarui.';
            $_SESSION['flash_type'] = 'success';
            header('Location: ' . BASE_URL . '/invoice/show/' . $id);
            exit();
        }
    }

    /**
     * Menghapus invoice.
     */
    public function delete($id)
    {
        if ($this->invoiceModel->delete($id, $this->userId)) {
            $_SESSION['flash_message'] = 'Invoice berhasil dihapus.';
            $_SESSION['flash_type'] = 'success';
        } else {
            $_SESSION['flash_message'] = 'Gagal menghapus invoice.';
            $_SESSION['flash_type'] = 'error';
        }
        header('Location: ' . BASE_URL . '/invoice');
        exit();
    }
}
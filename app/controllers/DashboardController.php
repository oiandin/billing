<?php

require_once 'app/core/Controller.php';

class DashboardController extends Controller
{
    private $customer;
    private $product;
    private $invoice;
    private $userId;

    public function __construct()
    {
        $this->authCheck();
        $this->userId = $_SESSION['user_id'];
        
        $this->customerModel = $this->model('Customer');
        $this->productModel = $this->model('Product');
        $this->invoiceModel = $this->model('Invoice');
    }

    public function index()
    {
        $data = [
            'total_customers' => $this->customerModel->countByUser($this->userId),
            'total_products' => $this->productModel->countByUser($this->userId),
            'invoice_stats' => $this->invoiceModel->getStatsByUser($this->userId)
        ];

        $this->view('dashboard/index', $data);
    }
}

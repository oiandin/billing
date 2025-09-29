<?php

require_once 'app/core/Controller.php';
require_once 'app/models/Report.php';
require_once 'app/models/Customer.php';

class ReportController extends Controller
{
    private $reportModel;
    private $customerModel;
    private $userId;

    public function __construct()
    {
        $this->authCheck(); 
        $this->userId = $_SESSION['user_id'];
        $this->reportModel = $this->model('Report');
        $this->customerModel = $this->model('Customer');
    }

    public function index() {
        $data = [
            'customers' => $this->customerModel->getAll($this->userId)
        ];
        $customerModel = $this->model('Customer');
        $this->view('templates/header');
        $this->view('report/index', $data);
        $this->view('templates/footer');
    }


    public function generate()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $report_type = $_POST['report_type'];
            $filters = [
                'customer_id' => ($report_type == 'customer') ? $_POST['customer_id'] : null,'user_id' => $this->userId,
                'status' => ($report_type == 'status') ? $_POST['status'] : null,
                'user_id' => $this->userId
            ];

            $results = $this->reportModel->getReportData($filters);
            if (isset($_POST['export_csv'])) {
                $this->exportCustomCsv($results);
                return;
            }

            $customers = $this->customerModel->getAll($this->userId);
            $data = [
                'customers' => $this->customerModel->getAll($this->userId),
                'results' => $results,
                'report_type' => $report_type 
            ];

            $this->view('templates/header');
            $this->view('report/index', $data);
            $this->view('templates/footer');
            
        } else {
            header('Location: ' . BASE_URL . '/report');
            exit();
        }
    }

    private function exportCustomCsv($data)
    {
        $filename = 'laporan_invoice_template_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        $headers1 = ['HEADER', 'No Faktur', 'Tgl Faktur', 'No Pelanggan', 'Alamat Faktur', 'Kena PPN', 'Total Termasuk PPN', 'Nomor Faktur Pajak', 'Faktur Dimuka', 'Diskon Faktur (%)', 'Diskon Faktur (Rp)', 'Keterangan', 'Nama Cabang', 'No PO', 'Pengiriman', 'Tgl Pengiriman', 'FOB', 'Syarat Pembayaran', 'Bank Pembayaran', 'Nilai Pembayaran', 'Kustom Karakter 1', 'Kustom Karakter 2', 'Kustom Karakter 3', 'Kustom Karakter 4', 'Kustom Karakter 5', 'Kustom Karakter 6', 'Kustom Karakter 7', 'Kustom Karakter 8', 'Kustom Karakter 9', 'Kustom Karakter 10', 'Kustom Angka 1', 'Kustom Angka 2', 'Kustom Angka 3', 'Kustom Angka 4', 'Kustom Angka 5', 'Kustom Angka 6', 'Kustom Angka 7', 'Kustom Angka 8', 'Kustom Angka 9', 'Kustom Angka 10', 'Kustom Tanggal 1', 'Kustom Tanggal 2', 'Nomor VA', 'Nomor Akun Piutang', 'Pembayaran Dengan Kode Unik', 'Sub Company Code'];
        fputcsv($output, $headers1);

        $headers2 = ['ITEM', 'Kode Barang', 'Nama Barang', 'Kuantitas', 'Satuan', 'Harga Satuan', 'Diskon Barang (%)', 'Diskon Barang (Rp)', 'Catatan Barang', 'Nama Gudang', 'ID Salesman', 'Nama Dept Barang', 'No Proyek Barang', 'Kustom Karakter 1', 'Kustom Karakter 2', 'Kustom Karakter 3', 'Kustom Karakter 4', 'Kustom Karakter 5', 'Kustom Karakter 6', 'Kustom Karakter 7', 'Kustom Karakter 8', 'Kustom Karakter 9', 'Kustom Karakter 10', 'Kustom Karakter 11', 'Kustom Karakter 12', 'Kustom Karakter 13', 'Kustom Karakter 14', 'Kustom Karakter 15', 'Kustom Angka 1', 'Kustom Angka 2', 'Kustom Angka 3', 'Kustom Angka 4', 'Kustom Angka 5', 'Kustom Angka 6', 'Kustom Angka 7', 'Kustom Angka 8', 'Kustom Angka 9', 'Kustom Angka 10', 'Kustom Tanggal 1', 'Kustom Tanggal 2', 'Kategori Keuangan 1', 'Kategori Keuangan 2', 'Kategori Keuangan 3', 'Kategori Keuangan 4', 'Kategori Keuangan 5', 'Kategori Keuangan 6', 'Kategori Keuangan 7', 'Kategori Keuangan 8', 'Kategori Keuangan 9', 'Kategori Keuangan 10', 'No. Pengiriman Pesanan'];
        fputcsv($output, $headers2);

        $headers3 = ['EXPENSE', 'No Biaya', 'Nama Biaya', 'Nilai Biaya', 'Catatan Biaya', 'Nama Dept Biaya', 'No Proyek Biaya', 'Kategori Keuangan 1', 'Kategori Keuangan 2', 'Kategori Keuangan 3', 'Kategori Keuangan 4', 'Kategori Keuangan 5', 'Kategori Keuangan 6', 'Kategori Keuangan 7', 'Kategori Keuangan 8', 'Kategori Keuangan 9', 'Kategori Keuangan 10'];
        fputcsv($output, $headers3);


        if (empty($data)) {
            fclose($output);
            return;
        }

        $groupedInvoices = [];
        foreach ($data as $row) {
            $groupedInvoices[$row['invoice_id']][] = $row;
        }

        foreach ($groupedInvoices as $invoiceId => $items) {
            $firstItem = $items[0];

            $headerData = array_fill(0, count($headers1), '');
            $headerData[0] = 'HEADER';
            $headerData[1] = $firstItem['invoice_number'];
            $headerData[2] = date('d-m-Y', strtotime($firstItem['invoice_date']));
            $headerData[3] = $firstItem['customer_id'];
            $headerData[6] = $firstItem['total_amount']; 
            fputcsv($output, $headerData);

            foreach ($items as $item) {
                $itemData = array_fill(0, count($headers2), ''); 
                $itemData[0] = 'ITEM';
                $itemData[1] = $item['product_id'];
                $itemData[2] = $item['product_name'];
                $itemData[3] = $item['quantity'];
                $itemData[5] = $item['price'];
                fputcsv($output, $itemData);
            }
        }

        fclose($output);
    }
}


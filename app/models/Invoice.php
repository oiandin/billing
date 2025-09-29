<?php

class Invoice
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getAllInvoicesWithCustomer($user_id)
    {
        $this->db->query("
            SELECT i.id, i.invoice_number, i.invoice_date, i.total_amount, i.status, c.name as customer_name 
            FROM invoices i 
            JOIN customers c ON i.customer_id = c.id 
            WHERE i.user_id = :user_id 
            ORDER BY i.invoice_date DESC
        ");
        $this->db->bind(':user_id', $user_id);
        return $this->db->resultSet();
    }

    // Saat membuat invoice, kita harus mencatat siapa user yang membuatnya
    public function createInvoice($data)
    {
        // 1. Hitung total amount
        $total_amount = 0;
        if (!empty($data['product_id'])) {
            for ($i = 0; $i < count($data['product_id']); $i++) {
                $total_amount += $data['quantity'][$i] * $data['price'][$i];
            }
        }
        
        // 2. Insert ke tabel invoices, sekarang dengan user_id
        $invoice_number = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
        $this->db->query("
            INSERT INTO invoices (customer_id, user_id, invoice_number, invoice_date, total_amount, status) 
            VALUES (:customer_id, :user_id, :invoice_number, :invoice_date, :total_amount, 'Belum Lunas')
        ");
        $this->db->bind(':customer_id', $data['customer_id']);
        $this->db->bind(':user_id', $data['user_id']); // Data user_id dari controller
        $this->db->bind(':invoice_number', $invoice_number);
        $this->db->bind(':invoice_date', $data['invoice_date']);
        $this->db->bind(':total_amount', $total_amount);
        
        if ($this->db->execute()) {
            $invoice_id = $this->db->lastInsertId();

            // 3. Insert ke tabel invoice_items
            if (!empty($data['product_id'])) {
                for ($i = 0; $i < count($data['product_id']); $i++) {
                    $item_total = $data['quantity'][$i] * $data['price'][$i];
                    $this->db->query("INSERT INTO invoice_items (invoice_id, product_id, quantity, price) VALUES (:invoice_id, :product_id, :quantity, :price)");
                    $this->db->bind(':invoice_id', $invoice_id);
                    $this->db->bind(':product_id', $data['product_id'][$i]);
                    $this->db->bind(':quantity', $data['quantity'][$i]);
                    $this->db->bind(':price', $data['price'][$i]);
                    $this->db->execute();
                }
            }
            return true;
        }
        return false;
    }

    // Memastikan user hanya bisa melihat detail invoice miliknya
    public function getInvoiceDetails($id, $user_id)
    {
        $this->db->query("
            SELECT i.*, c.name as customer_name, c.address as customer_address, c.email as customer_email, c.phone as customer_phone 
            FROM invoices i 
            JOIN customers c ON i.customer_id = c.id 
            WHERE i.id = :id AND i.user_id = :user_id
        ");
        $this->db->bind(':id', $id);
        $this->db->bind(':user_id', $user_id);
        return $this->db->single();
    }

    // Method ini tidak perlu user_id, karena keamanannya sudah ditangani oleh getInvoiceDetails
    public function getInvoiceItems($invoice_id)
    {
        $this->db->query("
            SELECT ii.*, p.name as product_name 
            FROM invoice_items ii 
            JOIN products p ON ii.product_id = p.id 
            WHERE ii.invoice_id = :invoice_id
        ");
        $this->db->bind(':invoice_id', $invoice_id);
        return $this->db->resultSet();
    }
    
    // Memastikan user hanya bisa mengubah status invoice miliknya
    public function updateStatus($id, $status, $user_id)
    {
        $this->db->query("UPDATE invoices SET status = :status WHERE id = :id AND user_id = :user_id");
        $this->db->bind(':id', $id);
        $this->db->bind(':status', $status);
        $this->db->bind(':user_id', $user_id);
        return $this->db->execute();
    }

    // Fungsi pembayaran juga perlu user_id untuk diteruskan ke updateStatus
    public function processPayment($invoice_id, $amount) {
        // 1. Simpan data pembayaran
        $this->db->query("INSERT INTO payments (invoice_id, payment_date, amount) VALUES (:invoice_id, :payment_date, :amount)");
        $this->db->bind(':invoice_id', $invoice_id);
        $this->db->bind(':payment_date', date('Y-m-d'));
        $this->db->bind(':amount', $amount);
        $this->db->execute();

        // 2. Cek apakah total pembayaran sudah mencukupi
        $this->db->query("SELECT SUM(amount) as total_paid FROM payments WHERE invoice_id = :invoice_id");
        $this->db->bind(':invoice_id', $invoice_id);
        $paid = $this->db->single()['total_paid'];

        $this->db->query("SELECT total_amount FROM invoices WHERE id = :invoice_id");
        $this->db->bind(':invoice_id', $invoice_id);
        $total = $this->db->single()['total_amount'];
        
        // 3. Update status invoice jika lunas
        if ($paid >= $total) {
            return $this->updateStatus($invoice_id, 'Lunas');
        }
        
        return true;
    }

    public function update($data)
    {
        // 1. Hitung ulang total amount
        $total_amount = 0;
        if (!empty($data['product_id'])) {
            for ($i = 0; $i < count($data['product_id']); $i++) {
                $total_amount += $data['quantity'][$i] * $data['price'][$i];
            }
        }

        // 2. Update data utama di tabel 'invoices'
        $this->db->query("
            UPDATE invoices 
            SET customer_id = :customer_id, invoice_date = :invoice_date, total_amount = :total_amount
            WHERE id = :id AND user_id = :user_id
        ");
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':customer_id', $data['customer_id']);
        $this->db->bind(':invoice_date', $data['invoice_date']);
        $this->db->bind(':total_amount', $total_amount);
        $this->db->execute();

        // 3. Hapus semua item invoice yang lama
        $this->db->query("DELETE FROM invoice_items WHERE invoice_id = :invoice_id");
        $this->db->bind(':invoice_id', $data['id']);
        $this->db->execute();

        // 4. Masukkan kembali item invoice yang baru dari form
        if (!empty($data['product_id'])) {
            for ($i = 0; $i < count($data['product_id']); $i++) {
                $this->db->query("INSERT INTO invoice_items (invoice_id, product_id, quantity, price) VALUES (:invoice_id, :product_id, :quantity, :price)");
                $this->db->bind(':invoice_id', $data['id']);
                $this->db->bind(':product_id', $data['product_id'][$i]);
                $this->db->bind(':quantity', $data['quantity'][$i]);
                $this->db->bind(':price', $data['price'][$i]);
                $this->db->execute();
            }
        }
        return true;
    }

    public function getStatsByUser($user_id)
    {
        $this->db->query("
            SELECT 
                COUNT(id) as total_invoices,
                SUM(CASE WHEN status = 'Lunas' THEN total_amount ELSE 0 END) as total_paid,
                SUM(CASE WHEN status = 'Belum Lunas' THEN total_amount ELSE 0 END) as total_unpaid
            FROM invoices 
            WHERE user_id = :user_id
        ");
        $this->db->bind(':user_id', $user_id);
        return $this->db->single();
    }
    
    public function delete($id, $user_id)
    {
        $this->db->query("DELETE FROM invoices WHERE id = :id AND user_id = :user_id");
        $this->db->bind(':id', $id);
        $this->db->bind(':user_id', $user_id);

        if ($this->db->execute()) {
            return $this->db->rowCount() > 0;
        }
        return false;
    }
}
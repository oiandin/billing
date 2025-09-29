<?php

class Report
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getReportData($filters)
    {
        $sql = "
            SELECT
                i.id AS invoice_id,
                i.invoice_number,
                i.invoice_date,
                i.total_amount,
                i.status,
                c.id AS customer_id,
                c.name AS customer_name,
                p.id AS product_id,
                p.name AS product_name,
                ii.quantity,
                ii.price,
                (ii.quantity * ii.price) AS item_total
            FROM
                invoices i
            JOIN
                customers c ON i.customer_id = c.id
            JOIN
                invoice_items ii ON i.id = ii.invoice_id
            JOIN
                products p ON ii.product_id = p.id
            WHERE
                i.user_id = :user_id 
        ";

        if (!empty($filters['customer_id'])) {
            $sql .= " AND i.customer_id = :customer_id";
        }
        if (!empty($filters['status'])) {
            $sql .= " AND i.status = :status";
        }

        $this->db->query($sql);
        $this->db->bind(':user_id', $filters['user_id']);

        if (!empty($filters['customer_id'])) {
            $this->db->bind(':customer_id', $filters['customer_id']);
        }
        if (!empty($filters['status'])) {
            $this->db->bind(':status', $filters['status']);
        }

        return $this->db->resultSet();
    }
}


<?php

class Customer
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    // Sekarang membutuhkan user_id untuk mengambil data yang relevan saja
    public function getAll($user_id)
    {
        $this->db->query("SELECT * FROM customers WHERE user_id = :user_id ORDER BY name ASC");
        $this->db->bind(':user_id', $user_id);
        return $this->db->resultSet();
    }

    // Memastikan user hanya bisa melihat data miliknya
    public function getById($id, $user_id)
    {
        $this->db->query("SELECT * FROM customers WHERE id = :id AND user_id = :user_id");
        $this->db->bind(':id', $id);
        $this->db->bind(':user_id', $user_id);
        return $this->db->single();
    }

    // Saat membuat data baru, kita harus mencatat siapa pemiliknya
    public function create($data)
    {
        $this->db->query("INSERT INTO customers (user_id, name, email, phone, address) VALUES (:user_id, :name, :email, :phone, :address)");
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':address', $data['address']);
        return $this->db->execute();
    }

    public function countByUser($user_id)
    {
        $this->db->query("SELECT COUNT(id) as total FROM customers WHERE user_id = :user_id");
        $this->db->bind(':user_id', $user_id);
        return $this->db->single()['total'];
    }

    public function update($data)
    {
        $this->db->query("UPDATE customers SET name = :name, email = :email, phone = :phone, address = :address WHERE id = :id AND user_id = :user_id");
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':address', $data['address']);
        return $this->db->execute();
    }

    // Memastikan user hanya bisa menghapus data miliknya
    public function delete($id, $user_id)
    {
        $this->db->query("DELETE FROM customers WHERE id = :id AND user_id = :user_id");
        $this->db->bind(':id', $id);
        $this->db->bind(':user_id', $user_id);
        return $this->db->execute();
    }
}
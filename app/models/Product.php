<?php
// Pastikan nama class-nya adalah ProductModel
class Product
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }
    
    public function getAll($user_id)
    {
        $this->db->query("SELECT * FROM products WHERE user_id = :user_id ORDER BY name ASC");
        $this->db->bind(':user_id', $user_id);
        return $this->db->resultSet();
    }


    public function countByUser($user_id)
    {
        $this->db->query("SELECT COUNT(id) as total FROM products WHERE user_id = :user_id");
        $this->db->bind(':user_id', $user_id);
        return $this->db->single()['total'];
    }

    public function getById($id, $user_id)
    {
        $this->db->query("SELECT * FROM products WHERE id = :id AND user_id = :user_id");
        $this->db->bind(':id', $id);
        $this->db->bind(':user_id', $user_id);
        return $this->db->single();
    }

    // Saat membuat produk baru, kita harus mencatat siapa pemiliknya
    public function create($data)
    {
        $this->db->query("INSERT INTO products (user_id, name, description, price) VALUES (:user_id, :name, :description, :price)");
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':price', $data['price']);
        return $this->db->execute();
    }

    // Memastikan user hanya bisa mengupdate produk miliknya
    public function update($data)
    {
        $this->db->query("UPDATE products SET name = :name, description = :description, price = :price WHERE id = :id AND user_id = :user_id");
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':price', $data['price']);
        return $this->db->execute();
    }

    // Memastikan user hanya bisa menghapus produk miliknya
    // Dan menangani error jika produk sedang digunakan
    public function delete($id, $user_id)
    {
        try {
            $this->db->query("DELETE FROM products WHERE id = :id AND user_id = :user_id");
            $this->db->bind(':id', $id);
            $this->db->bind(':user_id', $user_id);
            return $this->db->execute();
        } catch (\PDOException $e) {
            // Cek jika error adalah foreign key constraint (kode 23000)
            if ($e->getCode() == '23000') {
                return false;
            }
            throw $e; // Lempar error lain jika bukan karena constraint
        }
    }
}
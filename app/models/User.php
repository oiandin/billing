<?php
class User
{
    private $db;

    public function __construct()
    {
        // Inisialisasi koneksi database
        $this->db = new Database;
    }

    /**
     * Mendaftarkan user baru ke database
     * @param array $data Data user (name, email, password)
     * @return bool True jika berhasil, false jika gagal
     */
    public function register($data)
    {
        // Query untuk memasukkan data user baru
        $this->db->query('INSERT INTO users (name, email, password) VALUES(:name, :email, :password)');
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', $data['password']);
        return $this->db->execute();
    }

    /**
     * Memproses login user
     * @param string $email
     * @param string $password Password yang belum di-hash
     * @return array|false Mengembalikan array data user jika berhasil, false jika gagal
     */
    public function login($email, $password)
    {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);
        $row = $this->db->single();

        if ($row) {
            $hashed_password = $row['password'];
            if (password_verify($password, $hashed_password)) {
                return $row;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    public function findUserByEmail($email)
    {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);
        $this->db->single();
        return ($this->db->rowCount() > 0);
    }
}


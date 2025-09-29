<?php
class SessionHandler implements SessionHandlerInterface
{
    private $db;

    public function __construct()
    {
        // Koneksi ke database
        $this->db = new Database;
    }

    public function open($savePath, $sessionName): bool
    {
        // Koneksi sudah dibuat di constructor, jadi kita kembalikan true
        return true;
    }

    public function close(): bool
    {
        // Tidak perlu menutup koneksi secara manual dengan PDO
        return true;
    }

    public function read($id): string
    {
        $this->db->query('SELECT data FROM sessions WHERE id = :id');
        $this->db->bind(':id', $id);
        $row = $this->db->single();
        return $row ? $row['data'] : '';
    }

    public function write($id, $data): bool
    {
        // REPLACE adalah perintah MySQL yang akan INSERT jika belum ada, atau UPDATE jika sudah ada
        $this->db->query('REPLACE INTO sessions (id, access, data) VALUES (:id, :access, :data)');
        $this->db->bind(':id', $id);
        $this->db->bind(':access', time());
        $this->db->bind(':data', $data);
        return $this->db->execute();
    }

    public function destroy($id): bool
    {
        $this->db->query('DELETE FROM sessions WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function gc($maxlifetime): int
    {
        $old = time() - $maxlifetime;
        $this->db->query('DELETE FROM sessions WHERE access < :old');
        $this->db->bind(':old', $old);
        $this->db->execute();
        return $this->db->rowCount();
    }
}
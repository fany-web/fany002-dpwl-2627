<?php
class Penyewa_M002 {
    private $db;
    public function __construct() { $this->db = Database::connect(); }
    public function semua() {
        $result = $this->db->query("SELECT * FROM penyewa ORDER BY id_penyewa DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    public function detail($id) {
        $stmt = $this->db->prepare("SELECT * FROM penyewa WHERE id_penyewa=?");
        $stmt->bind_param('i', $id); $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function simpan($d) {
        $stmt = $this->db->prepare("INSERT INTO penyewa (nm_penyewa, alamat, telp, email, username, foto_ktp, foto_sim) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param('sssssss', $d['nm_penyewa'], $d['alamat'], $d['telp'], $d['email'], $d['username'], $d['foto_ktp'], $d['foto_sim']);
        return $stmt->execute();
    }
    public function ubah($id, $d) {
        $stmt = $this->db->prepare("UPDATE penyewa SET nm_penyewa=?, alamat=?, telp=?, email=?, username=?, foto_ktp=?, foto_sim=? WHERE id_penyewa=?");
        $stmt->bind_param('sssssssi', $d['nm_penyewa'], $d['alamat'], $d['telp'], $d['email'], $d['username'], $d['foto_ktp'], $d['foto_sim'], $id);
        return $stmt->execute();
    }
    public function hapus($id) {
        $stmt = $this->db->prepare("DELETE FROM penyewa WHERE id_penyewa=?");
        $stmt->bind_param('i', $id); return $stmt->execute();
    }
}

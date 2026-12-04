<?php
class Penyewa_M002 {
    private $db;
    public function __construct() { $this->db = new Database(); }

    public function getAll() {
        return $this->db->query(
            'SELECT * FROM penyewa ORDER BY user_plg002 ASC'
        )->fetchAll();
    }
    public function getByUsername($username) {
        return $this->db->query(
            'SELECT * FROM penyewa WHERE user_plg002 = ?',
            [$username]
        )->fetch();
    }
    public function insert($data) {
        return $this->db->query(
            'INSERT INTO penyewa
            (user_plg002, Sandi002, Nik002, nm_lngkp002, no_hp002, almt_lngkp002, ft_ktp, ft_sim_a)
            VALUES
            (:user_plg002, :Sandi002, :Nik002, :nm_lngkp002, :no_hp002, :almt_lngkp002, :ft_ktp, :ft_sim_a)',
            $data
        );
    }
    public function update($usernameLama, $data) {
        $sql = 'UPDATE penyewa SET user_plg002=:user_plg002, Nik002=:Nik002,
                nm_lngkp002=:nm_lngkp002, no_hp002=:no_hp002,
                almt_lngkp002=:almt_lngkp002, ft_ktp=:ft_ktp, ft_sim_a=:ft_sim_a';
        if ($data['Sandi002'] !== '') {
            $sql .= ', Sandi002=:Sandi002';
        } else {
            unset($data['Sandi002']);
        }
        $sql .= ' WHERE user_plg002=:username_lama';
        $data['username_lama'] = $usernameLama;
        return $this->db->query($sql, $data);
    }
    public function delete($username) {
        return $this->db->query(
            'DELETE FROM penyewa WHERE user_plg002 = ?', [$username]
        );
    }
}

<?php
class Penyewa_M002 extends Model
{
    public function datapenyewa()
    {
        $sql = $this->db->prepare("SELECT user_plg002, sandi002, nik002, nm_lngkp002, no_hp002, almt_lngkp002, ft_ktp002, ft_sim_a002 FROM penyewa");
        $sql->execute();
        return $sql->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function cekuser($user_plg002)
    {
        $sql = $this->db->prepare("SELECT user_plg002 FROM penyewa WHERE user_plg002 = ?");
        $sql->bind_param("s", $user_plg002);
        $sql->execute();
        $hasil = $sql->get_result();
        return $hasil->num_rows > 0;
    }

    public function simpan($data)
    {
        $sql = $this->db->prepare("INSERT INTO penyewa (user_plg002, sandi002, nik002, nm_lngkp002, no_hp002, almt_lngkp002, ft_ktp002, ft_sim_a002) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $sql->bind_param(
            "ssssssss",
            $data['user_plg002'],
            $data['sandi002'],
            $data['nik002'],
            $data['nm_lngkp002'],
            $data['no_hp002'],
            $data['almt_lngkp002'],
            $data['ft_ktp002'],
            $data['ft_sim_a002']
        );
        return $sql->execute();
    }

    public function detailpenyewa($user_plg002)
    {
        $sql = $this->db->prepare("SELECT * FROM penyewa WHERE user_plg002 = ?");
        $sql->bind_param("s", $user_plg002);
        $sql->execute();
        return $sql->get_result()->fetch_assoc();
    }

    public function update($data)
    {
        $sql = $this->db->prepare("UPDATE penyewa SET sandi002=?, nik002=?, nm_lngkp002=?, no_hp002=?, almt_lngkp002=?, ft_ktp002=?, ft_sim_a002=? WHERE user_plg002=?");
        $sql->bind_param(
            "ssssssss",
            $data['sandi002'],
            $data['nik002'],
            $data['nm_lngkp002'],
            $data['no_hp002'],
            $data['almt_lngkp002'],
            $data['ft_ktp002'],
            $data['ft_sim_a002'],
            $data['user_plg002']
        );
        return $sql->execute();
    }

    public function HapusDtPenyewa($user_plg002)
    {
        $sql = $this->db->prepare("DELETE FROM penyewa WHERE user_plg002 = ?");
        $sql->bind_param("s", $user_plg002);
        return $sql->execute();
    }
}
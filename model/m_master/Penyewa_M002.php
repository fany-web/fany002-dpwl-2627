<?php
class Penyewa_M002 extends Model
{
    public function datapenyewa()
    {
        $dtpenyewa = $this->db->prepare(
            "SELECT user_plg002, sandi002, nik002, nm_lngkp002, no_hp002, almt_lngkp002, ft_ktp, ft_sim_a
             FROM penyewa"
        );
        $dtpenyewa->execute();
        return $dtpenyewa->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function ceknik($nik002)
    {
        $sql = $this->db->prepare("SELECT nik002 FROM penyewa WHERE nik002 = ?");
        $sql->bind_param("s", $nik002);
        $sql->execute();
        $hasil = $sql->get_result();
        return $hasil->num_rows > 0;
    }

    public function simpan($data)
    {
        $sql = $this->db->prepare(
            "INSERT INTO penyewa (user_plg002, sandi002, nik002, nm_lngkp002, no_hp002, almt_lngkp002, ft_ktp, ft_sim_a)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $sql->bind_param(
            "ssssssss",
            $data['user_plg002'],
            $data['sandi002'],
            $data['nik002'],
            $data['nm_lngkp002'],
            $data['no_hp002'],
            $data['almt_lngkp002'],
            $data['ft_ktp'],
            $data['ft_sim_a']
        );

        $hasil = $sql->execute();
        $sql->close();
        return $hasil;
    }

    public function detailpenyewa($nik002)
    {
        $sql = $this->db->prepare(
            "SELECT user_plg002, sandi002, nik002, nm_lngkp002, no_hp002, almt_lngkp002, ft_ktp, ft_sim_a
             FROM penyewa
             WHERE nik002 = ?"
        );

        $sql->bind_param("s", $nik002);
        $sql->execute();

        return $sql->get_result()->fetch_assoc();
    }

    public function UbahDtPenyewa($data)
    {
        $stmt = $this->db->prepare(
            "UPDATE penyewa
             SET user_plg002 = ?, sandi002 = ?, nm_lngkp002 = ?, no_hp002 = ?, almt_lngkp002 = ?, ft_ktp = ?, ft_sim_a = ?
             WHERE nik002 = ?"
        );

        $stmt->bind_param(
            "ssssssss",
            $data['user_plg002'],
            $data['sandi002'],
            $data['nm_lngkp002'],
            $data['no_hp002'],
            $data['almt_lngkp002'],
            $data['ft_ktp'],
            $data['ft_sim_a'],
            $data['nik002']
        );

        $hasil = $stmt->execute();
        $stmt->close();
        return $hasil;
    }

    public function HapusDtPenyewa($nik002)
    {
        $dtpenyewa = $this->db->prepare("DELETE FROM penyewa WHERE nik002 = ?");
        $dtpenyewa->bind_param("s", $nik002);
        $hasil = $dtpenyewa->execute();
        $dtpenyewa->close();
        return $hasil;
    }
}
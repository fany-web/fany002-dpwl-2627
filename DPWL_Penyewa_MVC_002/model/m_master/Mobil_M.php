<?php
class Mobil_M extends Model
{
    public function datamobil()
    {
        $sql =$this->db->prepare("SELECT no_plat, nm_mobil, nkursi, nbagasi, jns_mobil, transmisi, thn_pembuatan, biaya_sewa, catatan_unit, status_unit, ft_dpn, ft_blkg, ft_inter FROM mobil");
        $sql->execute();
        return $sql->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function cekplat($no_plat)
    {
        $sql =$this->db->prepare("SELECT no_plat FROM mobil WHERE no_plat = ?");
        $sql->bind_param("s", $no_plat);$sql->execute();
        $hasil =$sql->get_result();
        return $hasil->num_rows > 0;
    }

    public function simpan($data)
    {
        $sql =$this->db->prepare("INSERT INTO mobil (no_plat, nm_mobil, nkursi, nbagasi, jns_mobil, transmisi, thn_pembuatan, biaya_sewa, catatan_unit, status_unit, ft_dpn, ft_blkg, ft_inter) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $sql->bind_param(
            "ssiissidsssss",
            $data['no_plat'],
            $data['nm_mobil'],$data['nkursi'],
            $data['nbagasi'],$data['jns_mobil'],
            $data['transmisi'],$data['thn_pembuatan'],
            $data['biaya_sewa'],$data['catatan_unit'],
            $data['status_unit'],$data['ft_dpn'],
            $data['ft_blkg'],$data['ft_inter']
        );
        return $sql->execute();
    }

    public function detailmobil($no_plat)
    {
        $sql =$this->db->prepare("SELECT * FROM mobil WHERE no_plat = ?");
        $sql->bind_param("s", $no_plat);$sql->execute();
        return $sql->get_result()->fetch_assoc();
    }

    public function update($data)
    {
        $sql =$this->db->prepare("UPDATE mobil SET nm_mobil=?, nkursi=?, nbagasi=?, jns_mobil=?, transmisi=?, thn_pembuatan=?, biaya_sewa=?, catatan_unit=?, status_unit=?, ft_dpn=?, ft_blkg=?, ft_inter=? WHERE no_plat=?");
        $sql->bind_param(
            "siissidssssss",
            $data['nm_mobil'],
            $data['nkursi'],$data['nbagasi'],
            $data['jns_mobil'],$data['transmisi'],
            $data['thn_pembuatan'],$data['biaya_sewa'],
            $data['catatan_unit'],$data['status_unit'],
            $data['ft_dpn'],$data['ft_blkg'],
            $data['ft_inter'],$data['no_plat']
        );
        return $sql->execute();
    }

    public function HapusDtMobil($no_plat)
    {
        $sql =$this->db->prepare("DELETE FROM mobil WHERE no_plat = ?");
        $sql->bind_param("s", $no_plat);
        return $sql->execute();
    }
}
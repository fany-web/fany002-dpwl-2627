<?php
class LoginPlg_M extends Model
{
    public function DataPlg($email)
    {
        $dtadmin = $this->db->prepare("SELECT user_plg002, Sandi002, nm_lngkp002 FROM penyewa WHERE user_plg002 = ?");
        $dtadmin->bind_param("s", $email);
        $dtadmin->execute();
        return $dtadmin->get_result()->fetch_assoc();
    }
}
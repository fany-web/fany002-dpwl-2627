<?php
class Penyewa_C002 extends Controller
{
    public function index()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser') ?? 'Admin')[0];
        $cekdata = $this->load->model('m_master/Penyewa_M002');
        $dt['dtpenyewa'] = $cekdata->datapenyewa();

        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/penyewaview002', $dt);
        $this->load->view('layout/footer');
    }

    public function create_penyewa()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser') ?? 'Admin')[0];
        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/create_penyewaview002');
        $this->load->view('layout/footer');
    }

    public function simpan()
    {
        $penyewa = $this->load->model('m_master/Penyewa_M002');
        $user_plg002 = $this->load->post('user_plg002');

        if ($penyewa->cekuser($user_plg002)) {
            echo "<script>alert('Username/ID Penyewa sudah terdaftar!'); window.history.back();</script>";
            exit;
        }

        if (!is_dir(dirname(__DIR__, 2) . '/img')) {
            mkdir(dirname(__DIR__, 2) . '/img', 0777, true);
        }

        // Upload Foto KTP
        $ft_ktp002 = '';
        if (!empty($_FILES['ft_ktp002']['name'])) {
            $ext_ktp = strtolower(pathinfo($_FILES['ft_ktp002']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext_ktp, ['jpg', 'jpeg', 'png'])) {
                echo "<script>alert('Format Foto KTP harus JPG, JPEG, atau PNG!'); window.history.back();</script>";
                exit;
            }
            $ft_ktp002 = 'KTP_' . $user_plg002 . '.' . $ext_ktp;
            move_uploaded_file($_FILES['ft_ktp002']['tmp_name'], dirname(__DIR__, 2) . '/img/' . $ft_ktp002);
        }

        // Upload Foto SIM A
        $ft_sim_a002 = '';
        if (!empty($_FILES['ft_sim_a002']['name'])) {
            $ext_sim = strtolower(pathinfo($_FILES['ft_sim_a002']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext_sim, ['jpg', 'jpeg', 'png'])) {
                echo "<script>alert('Format Foto SIM A harus JPG, JPEG, atau PNG!'); window.history.back();</script>";
                exit;
            }
            $ft_sim_a002 = 'SIM_' . $user_plg002 . '.' . $ext_sim;
            move_uploaded_file($_FILES['ft_sim_a002']['tmp_name'], dirname(__DIR__, 2) . '/img/' . $ft_sim_a002);
        }

        $data = [
            'user_plg002'   => $user_plg002,
            'sandi002'      => password_hash($this->load->post('sandi002'), PASSWORD_DEFAULT),
            'nik002'        => $this->load->post('nik002'),
            'nm_lngkp002'   => $this->load->post('nm_lngkp002'),
            'no_hp002'      => $this->load->post('no_hp002'),
            'almt_lngkp002' => $this->load->post('almt_lngkp002'),
            'ft_ktp002'     => $ft_ktp002,
            'ft_sim_a002'   => $ft_sim_a002
        ];

        if ($penyewa->simpan($data)) {
            echo "<script>alert('Data penyewa berhasil disimpan!'); window.location.href='" . base_url('Penyewa_C002/index') . "';</script>";
        } else {
            echo "<script>alert('Data penyewa gagal disimpan!'); window.history.back();</script>";
        }
    }

    public function edit($user_plg002)
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser') ?? 'Admin')[0];
        $model = $this->load->model('m_master/Penyewa_M002');
        $dt['penyewa'] = $model->detailpenyewa($user_plg002);

        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/update_penyewaview002', $dt);
        $this->load->view('layout/footer');
    }

    public function UpdatePenyewa()
    {
        $penyewa = $this->load->model('m_master/Penyewa_M002');
        $user_plg002 = $this->load->post('user_plg002');
        $data_lama = $penyewa->detailpenyewa($user_plg002);

        // Cek password baru atau tetap pakai password lama
        $sandi_baru = $this->load->post('sandi002');
        $sandi002 = !empty($sandi_baru) ? password_hash($sandi_baru, PASSWORD_DEFAULT) : $data_lama['sandi002'];

        // Cek upload KTP baru
        $ft_ktp002 = $data_lama['ft_ktp002'];
        if (!empty($_FILES['ft_ktp002']['name'])) {
            $ext_ktp = strtolower(pathinfo($_FILES['ft_ktp002']['name'], PATHINFO_EXTENSION));
            if (in_array($ext_ktp, ['jpg', 'jpeg', 'png'])) {
                $ft_ktp002 = 'KTP_' . $user_plg002 . '.' . $ext_ktp;
                move_uploaded_file($_FILES['ft_ktp002']['tmp_name'], dirname(__DIR__, 2) . '/img/' . $ft_ktp002);
            }
        }

        // Cek upload SIM A baru
        $ft_sim_a002 = $data_lama['ft_sim_a002'];
        if (!empty($_FILES['ft_sim_a002']['name'])) {
            $ext_sim = strtolower(pathinfo($_FILES['ft_sim_a002']['name'], PATHINFO_EXTENSION));
            if (in_array($ext_sim, ['jpg', 'jpeg', 'png'])) {
                $ft_sim_a002 = 'SIM_' . $user_plg002 . '.' . $ext_sim;
                move_uploaded_file($_FILES['ft_sim_a002']['tmp_name'], dirname(__DIR__, 2) . '/img/' . $ft_sim_a002);
            }
        }

        $data = [
            'user_plg002'   => $user_plg002,
            'sandi002'      => $sandi002,
            'nik002'        => $this->load->post('nik002'),
            'nm_lngkp002'   => $this->load->post('nm_lngkp002'),
            'no_hp002'      => $this->load->post('no_hp002'),
            'almt_lngkp002' => $this->load->post('almt_lngkp002'),
            'ft_ktp002'     => $ft_ktp002,
            'ft_sim_a002'   => $ft_sim_a002
        ];

        if ($penyewa->update($data)) {
            echo "<script>alert('Data penyewa berhasil diperbarui!'); window.location.href='" . base_url('Penyewa_C002/index') . "';</script>";
        } else {
            echo "<script>alert('Data penyewa gagal diperbarui!'); window.history.back();</script>";
        }
    }

    public function hapus($user_plg002)
    {
        $penyewa = $this->load->model('m_master/Penyewa_M002');
        $data = $penyewa->detailpenyewa($user_plg002);

        if ($data) {
            if (!empty($data['ft_ktp002']) && file_exists(dirname(__DIR__, 2) . '/img/' . $data['ft_ktp002'])) {
                unlink(dirname(__DIR__, 2) . '/img/' . $data['ft_ktp002']);
            }
            if (!empty($data['ft_sim_a002']) && file_exists(dirname(__DIR__, 2) . '/img/' . $data['ft_sim_a002'])) {
                unlink(dirname(__DIR__, 2) . '/img/' . $data['ft_sim_a002']);
            }
        }

        if ($penyewa->HapusDtPenyewa($user_plg002)) {
            echo "<script>alert('Data penyewa berhasil dihapus!'); window.location.href='" . base_url('Penyewa_C002/index') . "';</script>";
        } else {
            echo "<script>alert('Data penyewa gagal dihapus!'); window.history.back();</script>";
        }
    }
}
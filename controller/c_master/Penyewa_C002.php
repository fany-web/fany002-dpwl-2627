<?php
class Penyewa_C002 extends Controller
{
    public function index()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];
        $cekdata = $this->load->model('m_master/Penyewa_M002');
        $dt['dtpenyewa'] = $cekdata->datapenyewa();
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/penyewaview002', $dt);
        $this->load->view('layout/footer');
    }

    public function create_penyewa()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/create_penyewaview002');
        $this->load->view('layout/footer');
    }

    public function tambah()
    {
        $this->create_penyewa();
    }

    public function simpan()
    {
        $penyewa = $this->load->model('m_master/Penyewa_M002');
        $nik002 = $this->load->post('nik002');

        if ($penyewa->ceknik($nik002)) {
            echo "<script>
                alert('NIK penyewa sudah terdaftar!');
                window.history.back();
            </script>";
            exit;
        }

        $ft_ktp   = 'KTP ' . $nik002;
        $ft_sim_a = 'SIM_A ' . $nik002;

        $nmgambar = $_FILES['ft_ktp']['tmp_name'];
        $ekstensi = explode(".", $_FILES["ft_ktp"]["name"]);
        $ekstensi = strtolower(end($ekstensi));
        $ft_ktp = $ft_ktp . '.' . $ekstensi;
        $target_dir = dirname(__DIR__, 2) . '/img/' . $ft_ktp;
        if (!in_array($ekstensi, ["jpg", "png", "jpeg"])) {
            echo "<script>alert('Gagal simpan foto KTP, format jpg, png, dan jpeg..!');</script>";
        } else {
            move_uploaded_file($nmgambar, $target_dir);
        }

        $nmgambar_sim = $_FILES['ft_sim_a']['tmp_name'];
        $ekstensi_sim = explode(".", $_FILES["ft_sim_a"]["name"]);
        $ekstensi_sim = strtolower(end($ekstensi_sim));
        $ft_sim_a = $ft_sim_a . '.' . $ekstensi_sim;
        $target_dir_sim = dirname(__DIR__, 2) . '/img/' . $ft_sim_a;
        if (!in_array($ekstensi_sim, ["jpg", "png", "jpeg"])) {
            echo "<script>alert('Gagal simpan foto SIM A, format jpg, png, dan jpeg..!');</script>";
        } else {
            move_uploaded_file($nmgambar_sim, $target_dir_sim);
        }

        $data = [
            'user_plg002'   => $this->load->post('user_plg002'),
            'sandi002'      => password_hash($this->load->post('sandi002'), PASSWORD_DEFAULT),
            'nik002'        => $nik002,
            'nm_lngkp002'   => $this->load->post('nm_lngkp002'),
            'no_hp002'      => $this->load->post('no_hp002'),
            'almt_lngkp002' => $this->load->post('almt_lngkp002'),
            'ft_ktp'        => $ft_ktp,
            'ft_sim_a'      => $ft_sim_a
        ];

        $simpan = $penyewa->simpan($data);

        if ($simpan) {
            echo "<script>
                alert('Data penyewa berhasil disimpan!');
                window.location.href = '" . base_url('Penyewa_C002/index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Data penyewa gagal disimpan!');
                window.history.back();
            </script>";
        }
    }

    public function edit($nik002)
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];
        $penyewa = $this->load->model('m_master/Penyewa_M002');
        $dt['penyewa'] = $penyewa->detailpenyewa($nik002);
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/update_penyewaview002', $dt);
        $this->load->view('layout/footer');
    }

    public function UpdatePenyewa()
    {
        $penyewa = $this->load->model('m_master/Penyewa_M002');
        $nik002 = $this->load->post('nik002');

        $ft_ktp      = 'KTP ' . $nik002;
        $ft_ktp_asli = $this->load->post('ft_ktp_asli');
        if (isset($_FILES['ft_ktp']) && $_FILES['ft_ktp']['error'] !== UPLOAD_ERR_NO_FILE) {
            $nmgambar   = $_FILES['ft_ktp']['tmp_name'];
            $ekstensi   = explode(".", $_FILES["ft_ktp"]["name"]);
            $ekstensi   = strtolower(end($ekstensi));
            $ft_ktp     = $ft_ktp . '.' . $ekstensi;
            $target_dir = dirname(__DIR__, 2) . '/img/' . $ft_ktp;
            if (!in_array($ekstensi, ["jpg", "png", "jpeg"])) {
                echo "<script>alert('Gagal simpan foto KTP, format jpg, png, dan jpeg..!');</script>";
                $ft_ktp = $ft_ktp_asli;
            } else {
                move_uploaded_file($nmgambar, $target_dir);
            }
        } else {
            $ft_ktp = $ft_ktp_asli;
        }

        $ft_sim_a      = 'SIM_A ' . $nik002;
        $ft_sim_a_asli = $this->load->post('ft_sim_a_asli');
        if (isset($_FILES['ft_sim_a']) && $_FILES['ft_sim_a']['error'] !== UPLOAD_ERR_NO_FILE) {
            $nmgambar_sim   = $_FILES['ft_sim_a']['tmp_name'];
            $ekstensi_sim   = explode(".", $_FILES["ft_sim_a"]["name"]);
            $ekstensi_sim   = strtolower(end($ekstensi_sim));
            $ft_sim_a       = $ft_sim_a . '.' . $ekstensi_sim;
            $target_dir_sim = dirname(__DIR__, 2) . '/img/' . $ft_sim_a;
            if (!in_array($ekstensi_sim, ["jpg", "png", "jpeg"])) {
                echo "<script>alert('Gagal simpan foto SIM A, format jpg, png, dan jpeg..!');</script>";
                $ft_sim_a = $ft_sim_a_asli;
            } else {
                move_uploaded_file($nmgambar_sim, $target_dir_sim);
            }
        } else {
            $ft_sim_a = $ft_sim_a_asli;
        }

        $sandi_baru = $this->load->post('sandi002');
        $sandi_final = !empty($sandi_baru)
            ? password_hash($sandi_baru, PASSWORD_DEFAULT)
            : $this->load->post('sandi002_asli');

        $data = [
            'user_plg002'   => $this->load->post('user_plg002'),
            'sandi002'      => $sandi_final,
            'nik002'        => $nik002,
            'nm_lngkp002'   => $this->load->post('nm_lngkp002'),
            'no_hp002'      => $this->load->post('no_hp002'),
            'almt_lngkp002' => $this->load->post('almt_lngkp002'),
            'ft_ktp'        => $ft_ktp,
            'ft_sim_a'      => $ft_sim_a
        ];

        $simpan = $penyewa->UbahDtPenyewa($data);

        if ($simpan) {
            echo "<script>
                alert('Data penyewa berhasil diubah!');
                window.location.href = '" . base_url('Penyewa_C002/index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Data penyewa gagal diubah!');
                window.history.back();
            </script>";
        }
    }

    public function hapus($nik002)
    {
        $penyewa = $this->load->model('m_master/Penyewa_M002');
        $dt['Gambar_Penyewa'] = $penyewa->detailpenyewa($nik002);
        $ft_ktp   = $dt['Gambar_Penyewa']['ft_ktp'];
        $ft_sim_a = $dt['Gambar_Penyewa']['ft_sim_a'];
        $hapus = $penyewa->HapusDtPenyewa($nik002);

        if ($hapus) {
            $folder = dirname(__DIR__, 2) . '/img/';
            $gambar = [$ft_ktp, $ft_sim_a];
            foreach ($gambar as $file) {
                if (!empty($file) && file_exists($folder . $file)) {
                    unlink($folder . $file);
                }
            }
            echo "<script>
                alert('Data penyewa berhasil dihapus!');
                window.location.href = '" . base_url('Penyewa_C002/index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Data penyewa gagal dihapus!');
                window.history.back();
            </script>";
        }
    }
}
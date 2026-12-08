<?php
class Mobil_C extends Controller
{
    public function index()
    {
        $info['nm_user'] = explode('@',$this->session->userdata('emailuser'))[0];
        $cekdata =$this->load->model('m_master/Mobil_M');
        $dt['dtmobil'] =$cekdata->datamobil();
        $this->load->view('layout/header');$this->load->view('layout/sidebar', $info);$this->load->view('v_master/mobilview', $dt);$this->load->view('layout/footer');
    }

    public function create_mobil()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];$this->load->view('layout/header');
        $this->load->view('layout/sidebar',$info);
        $this->load->view('v_master/create_mobilview');$this->load->view('layout/footer');
    }

    public function tambah()
    {
        $this->create_mobil();
    }

    public function simpan()
    {
        $mobil =$this->load->model('m_master/Mobil_M');
        $no_plat = trim($this->load->post('no_plat'));

        if ($mobil->cekplat($no_plat)) {
            echo "<script>
                alert('Nomor plat sudah terdaftar!');
                window.history.back();
            </script>";
            exit;
        }

        // Pastikan folder /img/ tersedia
        $folder_img = dirname(__DIR__, 2) . '/img/';
        if (!is_dir($folder_img)) {
            mkdir($folder_img, 0777, true);
        }

        // 1. Upload Foto Depan
        $ft_depan = '';
        if (isset($_FILES['ft_depan']) &&$_FILES['ft_depan']['error'] === UPLOAD_ERR_OK) {
            $ekstensi = strtolower(pathinfo($_FILES['ft_depan']['name'], PATHINFO_EXTENSION));
            if (!in_array($ekstensi, ['jpg', 'png', 'jpeg'])) {
                echo "<script>alert('Gagal simpan gambar depan, format harus jpg, png, atau jpeg!'); window.history.back();</script>";
                exit;
            }
            $ft_depan = 'Depan ' . $no_plat . '.' .$ekstensi;
            move_uploaded_file($_FILES['ft_depan']['tmp_name'], $folder_img .$ft_depan);
        }

        // 2. Upload Foto Belakang
        $ft_blkg = '';
        if (isset($_FILES['ft_blkg']) &&$_FILES['ft_blkg']['error'] === UPLOAD_ERR_OK) {
            $ekstensi = strtolower(pathinfo($_FILES['ft_blkg']['name'], PATHINFO_EXTENSION));
            if (in_array($ekstensi, ['jpg', 'png', 'jpeg'])) {$ft_blkg = 'Belakang ' . $no_plat . '.' .$ekstensi;
                move_uploaded_file($_FILES['ft_blkg']['tmp_name'], $folder_img .$ft_blkg);
            }
        }

        // 3. Upload Foto Interior
        $ft_interior = '';
        if (isset($_FILES['ft_interior']) &&$_FILES['ft_interior']['error'] === UPLOAD_ERR_OK) {
            $ekstensi = strtolower(pathinfo($_FILES['ft_interior']['name'], PATHINFO_EXTENSION));
            if (in_array($ekstensi, ['jpg', 'png', 'jpeg'])) {$ft_interior = 'Interior ' . $no_plat . '.' .$ekstensi;
                move_uploaded_file($_FILES['ft_interior']['tmp_name'], $folder_img .$ft_interior);
            }
        }

        // Bersihkan format angka agar aman masuk ke kolom INT / DECIMAL MySQL
        $nkursi   = (int) preg_replace('/[^0-9]/', '',$this->load->post('nkursi'));
        $nbagasi  = (int) preg_replace('/[^0-9]/', '',$this->load->post('nbagasi'));
        $thn_buat = (int) preg_replace('/[^0-9]/', '',$this->load->post('thn_buat'));
        $hrg_hari = (float) preg_replace('/[^0-9.]/', '',$this->load->post('hrg_hari'));

        $data = [
            'no_plat'     => $no_plat,
            'nm_mobil'    => $this->load->post('nm_mobil'),
            'nkursi'      => $nkursi,
            'nbagasi'     => $nbagasi,
            'jns_mobil'   => $this->load->post('jns_mobil'),
            'transmisi'   => $this->load->post('transmisi'),
            'thn_buat'    => $thn_buat,
            'ft_depan'    => $ft_depan,
            'ft_blkg'     => $ft_blkg,
            'ft_interior' => $ft_interior,
            'hrg_hari'    => $hrg_hari,
            'cttn_unit'   => $this->load->post('cttn_unit') ?? '',
            'status_unit' => $this->load->post('status_unit') ?? 'Tersedia'
        ];

        $simpan = $mobil->simpan($data);

        if ($simpan) {
            echo "<script>
                alert('Data mobil berhasil disimpan!');
                window.location.href = '" . base_url('Mobil_C/index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Data mobil gagal disimpan!');
                window.history.back();
            </script>";
        }
    }

    public function edit($no_plat)
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];$mobil = $this->load->model('m_master/Mobil_M');$dt['mobil'] = $mobil->detailmobil($no_plat);
        $this->load->view('layout/header');$this->load->view('layout/sidebar', $info);$this->load->view('v_master/update_mobilview', $dt);$this->load->view('layout/footer');
    }

    public function UpdateMobil()
    {
        $mobil =$this->load->model('m_master/Mobil_M');

        $ft_depan      = 'Depan ' .$this->load->post('no_plat');
        $ft_depan_asli =$this->load->post('ft_depan_asli');
        if (isset($_FILES['ft_depan']) &&$_FILES['ft_depan']['error'] !== UPLOAD_ERR_NO_FILE) {
            $nmgambar   =$_FILES['ft_depan']['tmp_name'];
            $ekstensi   = strtolower(pathinfo($_FILES["ft_depan"]["name"], PATHINFO_EXTENSION));
            $ft_depan   = $ft_depan . '.' .$ekstensi;
            $target_dir = dirname(__DIR__, 2) . '/img/' .$ft_depan;
            if (!in_array($ekstensi, ['jpg', 'png', 'jpeg'])) {
                echo "<script>alert('Gagal simpan gambar depan, format jpg, png, dan jpeg..!');</script>";
                $ft_depan =$ft_depan_asli;
            } else {
                move_uploaded_file($nmgambar,$target_dir);
            }
        } else {
            $ft_depan =$ft_depan_asli;
        }

        $ft_blkg      = 'Belakang ' .$this->load->post('no_plat');
        $ft_blkg_asli =$this->load->post('ft_blkg_asli');
        if (isset($_FILES['ft_blkg']) &&$_FILES['ft_blkg']['error'] !== UPLOAD_ERR_NO_FILE) {
            $nmgambar   =$_FILES['ft_blkg']['tmp_name'];
            $ekstensi   = strtolower(pathinfo($_FILES["ft_blkg"]["name"], PATHINFO_EXTENSION));
            $ft_blkg    = $ft_blkg . '.' .$ekstensi;
            $target_dir = dirname(__DIR__, 2) . '/img/' .$ft_blkg;
            if (!in_array($ekstensi, ['jpg', 'png', 'jpeg'])) {
                echo "<script>alert('Gagal simpan gambar belakang, format jpg, png, dan jpeg..!');</script>";
                $ft_blkg =$ft_blkg_asli;
            } else {
                move_uploaded_file($nmgambar,$target_dir);
            }
        } else {
            $ft_blkg =$ft_blkg_asli;
        }

        $ft_interior      = 'Interior ' .$this->load->post('no_plat');
        $ft_interior_asli =$this->load->post('ft_interior_asli');
        if (isset($_FILES['ft_interior']) &&$_FILES['ft_interior']['error'] !== UPLOAD_ERR_NO_FILE) {
            $nmgambar     =$_FILES['ft_interior']['tmp_name'];
            $ekstensi     = strtolower(pathinfo($_FILES["ft_interior"]["name"], PATHINFO_EXTENSION));
            $ft_interior  = $ft_interior . '.' .$ekstensi;
            $target_dir   = dirname(__DIR__, 2) . '/img/' .$ft_interior;
            if (!in_array($ekstensi, ['jpg', 'png', 'jpeg'])) {
                echo "<script>alert('Gagal simpan gambar interior, format jpg, png, dan jpeg..!');</script>";
                $ft_interior =$ft_interior_asli;
            } else {
                move_uploaded_file($nmgambar,$target_dir);
            }
        } else {
            $ft_interior =$ft_interior_asli;
        }

        $data = [
            'no_plat'     => $this->load->post('no_plat'),
            'nm_mobil'    => $this->load->post('nm_mobil'),
            'nkursi'      => (int) preg_replace('/[^0-9]/', '', $this->load->post('nkursi')),
            'nbagasi'     => (int) preg_replace('/[^0-9]/', '', $this->load->post('nbagasi')),
            'jns_mobil'   => $this->load->post('jns_mobil'),
            'transmisi'   => $this->load->post('transmisi'),
            'thn_buat'    => (int) preg_replace('/[^0-9]/', '', $this->load->post('thn_buat')),
            'ft_depan'    => $ft_depan,
            'ft_blkg'     => $ft_blkg,
            'ft_interior' => $ft_interior,
            'hrg_hari'    => (float) preg_replace('/[^0-9.]/', '', $this->load->post('hrg_hari')),
            'cttn_unit'   => $this->load->post('cttn_unit'),
            'status_unit' => $this->load->post('status_unit')
        ];

        $simpan = $mobil->UbahDtMobil($data);

        if ($simpan) {
            echo "<script>
                alert('Data mobil berhasil diubah!');
                window.location.href = '" . base_url('Mobil_C/index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Data mobil gagal diubah!');
                window.history.back();
            </script>";
        }
    }

    public function hapus($no_plat)
    {
        $mobil =$this->load->model('m_master/Mobil_M');
        $dt['Gambar_Mobil'] =$mobil->detailmobil($no_plat);$ft_depan    = $dt['Gambar_Mobil']['ft_depan'];$ft_blkg     = $dt['Gambar_Mobil']['ft_blkg'];$ft_interior = $dt['Gambar_Mobil']['ft_interior'];$hapus = $mobil->HapusDtMobil($no_plat);
        if ($hapus) {$folder = dirname(__DIR__, 2) . '/img/';
            $gambar = [$ft_depan, $ft_blkg,$ft_interior];
            foreach ($gambar as$file) {
                if (!empty($file) && file_exists($folder .$file)) {
                    unlink($folder .$file);
                }
            }
            echo "<script>alert('Data mobil berhasil dihapus!');
                window.location.href = '" . base_url('Mobil_C/index') . "';
                </script>";
        } else {
            echo "<script>alert('Data mobil gagal dihapus!');window.history.back();</script>";
        }
    }
}
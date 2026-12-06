<?php
class Mobil_C extends Controller
{
    public function index()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser') ?? 'Admin')[0];
        $cekdata = $this->load->model('m_master/Mobil_M');
        $dt['dtmobil'] = $cekdata->datamobil();

        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/mobilview', $dt);
        $this->load->view('layout/footer');
    }

    public function create_mobil()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser') ?? 'Admin')[0];
        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/create_mobilview');
        $this->load->view('layout/footer');
    }

    public function simpan()
    {
        $mobil = $this->load->model('m_master/Mobil_M');
        $no_plat = $this->load->post('no_plat');

        if ($mobil->cekplat($no_plat)) {
            echo "<script>alert('Nomor Plat mobil sudah terdaftar!'); window.history.back();</script>";
            exit;
        }

        if (!is_dir(dirname(__DIR__, 2) . '/img')) {
            mkdir(dirname(__DIR__, 2) . '/img', 0777, true);
        }

        $plat_clean = str_replace(' ', '_', $no_plat);

        $ft_dpn = '';
        if (!empty($_FILES['ft_dpn']['name'])) {
            $ext = strtolower(pathinfo($_FILES['ft_dpn']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                $ft_dpn = 'DPN_' . $plat_clean . '.' . $ext;
                move_uploaded_file($_FILES['ft_dpn']['tmp_name'], dirname(__DIR__, 2) . '/img/' . $ft_dpn);
            }
        }

        $ft_blkg = '';
        if (!empty($_FILES['ft_blkg']['name'])) {
            $ext = strtolower(pathinfo($_FILES['ft_blkg']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                $ft_blkg = 'BLKG_' . $plat_clean . '.' . $ext;
                move_uploaded_file($_FILES['ft_blkg']['tmp_name'], dirname(__DIR__, 2) . '/img/' . $ft_blkg);
            }
        }

        $ft_inter = '';
        if (!empty($_FILES['ft_inter']['name'])) {
            $ext = strtolower(pathinfo($_FILES['ft_inter']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                $ft_inter = 'INTER_' . $plat_clean . '.' . $ext;
                move_uploaded_file($_FILES['ft_inter']['tmp_name'], dirname(__DIR__, 2) . '/img/' . $ft_inter);
            }
        }

        $data = [
            'no_plat'       => $no_plat,
            'nm_mobil'      => $this->load->post('nm_mobil'),
            'nkursi'        => $this->load->post('nkursi'),
            'nbagasi'       => $this->load->post('nbagasi'),
            'jns_mobil'     => $this->load->post('jns_mobil'),
            'transmisi'     => $this->load->post('transmisi'),
            'thn_pembuatan' => $this->load->post('thn_pembuatan'),
            'biaya_sewa'    => $this->load->post('biaya_sewa'),
            'catatan_unit'  => $this->load->post('catatan_unit'),
            'status_unit'   => $this->load->post('status_unit'),
            'ft_dpn'        => $ft_dpn,
            'ft_blkg'       => $ft_blkg,
            'ft_inter'      => $ft_inter
        ];

        if ($mobil->simpan($data)) {
            echo "<script>alert('Data mobil berhasil disimpan!'); window.location.href='" . base_url('Mobil_C/index') . "';</script>";
        } else {
            echo "<script>alert('Data mobil gagal disimpan!'); window.history.back();</script>";
        }
    }

    public function edit($no_plat)
    {
        $no_plat = urldecode($no_plat);
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser') ?? 'Admin')[0];
        $model = $this->load->model('m_master/Mobil_M');
        $dt['mobil'] = $model->detailmobil($no_plat);

        $this->load->view('layout/header', $info);
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/update_mobilview', $dt);
        $this->load->view('layout/footer');
    }

    public function UpdateMobil()
    {
        $mobil = $this->load->model('m_master/Mobil_M');
        $no_plat = $this->load->post('no_plat');
        $data_lama = $mobil->detailmobil($no_plat);
        $plat_clean = str_replace(' ', '_', $no_plat);

        $ft_dpn = $data_lama['ft_dpn'];
        if (!empty($_FILES['ft_dpn']['name'])) {
            $ext = strtolower(pathinfo($_FILES['ft_dpn']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                $ft_dpn = 'DPN_' . $plat_clean . '.' . $ext;
                move_uploaded_file($_FILES['ft_dpn']['tmp_name'], dirname(__DIR__, 2) . '/img/' . $ft_dpn);
            }
        }

        $ft_blkg = $data_lama['ft_blkg'];
        if (!empty($_FILES['ft_blkg']['name'])) {
            $ext = strtolower(pathinfo($_FILES['ft_blkg']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                $ft_blkg = 'BLKG_' . $plat_clean . '.' . $ext;
                move_uploaded_file($_FILES['ft_blkg']['tmp_name'], dirname(__DIR__, 2) . '/img/' . $ft_blkg);
            }
        }

        $ft_inter = $data_lama['ft_inter'];
        if (!empty($_FILES['ft_inter']['name'])) {
            $ext = strtolower(pathinfo($_FILES['ft_inter']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                $ft_inter = 'INTER_' . $plat_clean . '.' . $ext;
                move_uploaded_file($_FILES['ft_inter']['tmp_name'], dirname(__DIR__, 2) . '/img/' . $ft_inter);
            }
        }

        $data = [
            'no_plat'       => $no_plat,
            'nm_mobil'      => $this->load->post('nm_mobil'),
            'nkursi'        => $this->load->post('nkursi'),
            'nbagasi'       => $this->load->post('nbagasi'),
            'jns_mobil'     => $this->load->post('jns_mobil'),
            'transmisi'     => $this->load->post('transmisi'),
            'thn_pembuatan' => $this->load->post('thn_pembuatan'),
            'biaya_sewa'    => $this->load->post('biaya_sewa'),
            'catatan_unit'  => $this->load->post('catatan_unit'),
            'status_unit'   => $this->load->post('status_unit'),
            'ft_dpn'        => $ft_dpn,
            'ft_blkg'       => $ft_blkg,
            'ft_inter'      => $ft_inter
        ];

        if ($mobil->update($data)) {
            echo "<script>alert('Data mobil berhasil diperbarui!'); window.location.href='" . base_url('Mobil_C/index') . "';</script>";
        } else {
            echo "<script>alert('Data mobil gagal diperbarui!'); window.history.back();</script>";
        }
    }

    public function hapus($no_plat)
    {
        $no_plat = urldecode($no_plat);
        $mobil = $this->load->model('m_master/Mobil_M');
        $data = $mobil->detailmobil($no_plat);

        if ($data) {
            foreach (['ft_dpn', 'ft_blkg', 'ft_inter'] as $foto) {
                if (!empty($data[$foto]) && file_exists(dirname(__DIR__, 2) . '/img/' . $data[$foto])) {
                    unlink(dirname(__DIR__, 2) . '/img/' . $data[$foto]);
                }
            }
        }

        if ($mobil->HapusDtMobil($no_plat)) {
            echo "<script>alert('Data mobil berhasil dihapus!'); window.location.href='" . base_url('Mobil_C/index') . "';</script>";
        } else {
            echo "<script>alert('Data mobil gagal dihapus!'); window.history.back();</script>";
        }
    }
}
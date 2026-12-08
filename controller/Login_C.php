<?php
class Login_C extends Controller
{
    public function index()
    {
        $isipsn['psn'] = $this->session->set_flashdata('pesan');
        $this->load->view('login', $isipsn);
    }

    public function penyewa()
    {
        $this->session->set_userdata('userplg', 'penyewa');
        $this->load->view('login');
    }

    public function CekLogin()
    {
        if (!empty($this->session->userdata('userplg'))) {
            $email = $this->load->post('email');
            $password = $this->load->post('pass');
            $cekdata = $this->load->model('LoginPlg_M');
            $datauser = $cekdata->DataPlg($email);

            $sandi_db = $datauser['sandi'] ?? ($datauser['sandi002'] ?? '');
            $nama_db  = $datauser['nm_lngkp'] ?? ($datauser['nm_lngkp002'] ?? '');

            if ($datauser && !empty($sandi_db) && (password_verify($password, $sandi_db) || $password == $sandi_db)) {
                $this->session->set_userdata('EmailPlg', $datauser['user_plg'] ?? ($datauser['user_plg002'] ?? $email));
                $this->session->set_userdata('NmPlg', $nama_db);
                $this->session->set_flashdata('pesan', 'Login berhasil...');
                redirect('Shopping/index');
                exit();
            } else {
                $this->session->set_flashdata('pesan', 'Gagal: Silahkan cek user, password Anda...');
                redirect('Login_C/penyewa');
                exit();
            }
        }

        $email = $this->load->post('email');
        $password = $this->load->post('pass');

        $cekdata = $this->load->model('Login_M');
        $datauser = $cekdata->ambildata($email);

        if ($datauser && (password_verify($password, $datauser['password']) || $password == $datauser['password'])) {
            $this->session->set_userdata('emailuser', $datauser['username']);
            redirect('Admin_C');
            exit();
        } else {
            $this->session->set_flashdata('pesan', 'Gagal: Silahkan cek email, password, atau status akun Anda...');
            redirect('Login_C/index');
            exit();
        }
    }

    public function keluar()
    {
        $this->session->unset_userdata('userplg');
        $this->session->unset_userdata('EmailPlg');
        $this->session->unset_userdata('NmPlg');
        $this->session->set_flashdata('pesan', 'Berhasil Logout');
        redirect('Shopping/index');
        exit();
    }
}
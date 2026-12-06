<?php
class Login_C extends Controller
{
    public function index()
    {
        $isipsn['psn'] = $this->session->set_flashdata('pesan');
        $this->load->view('login', $isipsn);
    }

    public function CekLogin()
    {
        $email = $this->load->post('email');
        $password = $this->load->post('pass');
        $cekdata = $this->load->model('Login_M');
        $datauser = $cekdata->ambildata($email);

        if ($datauser && password_verify($password, $datauser['password'])) {
            $this->session->set_userdata('emailuser', $email);
            $this->session->set_flashdata('pesan', 'Login berhasil sebagai ' . $email);
            redirect('Admin_C/index');
        } else {
            $this->session->set_flashdata('pesan', 'Gagal: Silahkan cek email, password, atau status akun Anda...');
            redirect('Login_C/index');
        }
    }

    public function keluar()
    {
        $this->session->unset_userdata('emailuser');
        $this->session->set_flashdata('pesan', 'Berhasil Logout');
        redirect('Login_C/index');
        exit;
    }
}
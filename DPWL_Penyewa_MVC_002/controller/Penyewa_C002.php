<?php
class Penyewa_C002 extends Controller {
    private $model;
    public function __construct() { $this->model = new Penyewa_M002(); }

    public function index() {
        $this->view('penyewa/daftar_penyewaview002', [
            'judul' => 'Daftar Penyewa',
            'penyewa' => $this->model->getAll()
        ]);
    }
    public function tambah() {
        $this->view('penyewa/create_penyewaview002', [
            'judul' => 'Entri Data Penyewa'
        ]);
    }
    public function simpan() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('penyewa/index');
        $username = trim($_POST['user_plg002'] ?? '');
        $password = $_POST['Sandi002'] ?? '';
        $nama = trim($_POST['nm_lngkp002'] ?? '');
        $nik = trim($_POST['Nik002'] ?? '');
        $hp = trim($_POST['no_hp002'] ?? '');
        $alamat = trim($_POST['almt_lngkp002'] ?? '');
        if ($username === '' || $password === '' || $nama === '' || $nik === '' || $hp === '' || $alamat === '') {
            exit('Semua field wajib diisi.');
        }
        if ($this->model->getByUsername($username)) exit('Username sudah digunakan.');
        $ktp = $this->upload('ft_ktp');
        $sim = $this->upload('ft_sim_a');
        $this->model->insert([
            'user_plg002' => $username,
            'Sandi002' => password_hash($password, PASSWORD_DEFAULT),
            'Nik002' => $nik,
            'nm_lngkp002' => $nama,
            'no_hp002' => $hp,
            'almt_lngkp002' => $alamat,
            'ft_ktp' => $ktp,
            'ft_sim_a' => $sim
        ]);
        $this->redirect('penyewa/index');
    }
    public function edit($username) {
        $data = $this->model->getByUsername($username);
        if (!$data) exit('Data penyewa tidak ditemukan.');
        $this->view('penyewa/edit_penyewaview002', [
            'judul' => 'Edit Data Penyewa',
            'data' => $data
        ]);
    }
    public function ubah($usernameLama) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('penyewa/index');
        $lama = $this->model->getByUsername($usernameLama);
        if (!$lama) exit('Data penyewa tidak ditemukan.');
        $username = trim($_POST['user_plg002'] ?? '');
        $password = $_POST['Sandi002'] ?? '';
        $nama = trim($_POST['nm_lngkp002'] ?? '');
        $nik = trim($_POST['Nik002'] ?? '');
        $hp = trim($_POST['no_hp002'] ?? '');
        $alamat = trim($_POST['almt_lngkp002'] ?? '');
        if ($username === '' || $nama === '' || $nik === '' || $hp === '' || $alamat === '') {
            exit('Username, nama, NIK, nomor HP, dan alamat wajib diisi.');
        }
        $ktp = $this->upload('ft_ktp') ?? $lama['ft_ktp'];
        $sim = $this->upload('ft_sim_a') ?? $lama['ft_sim_a'];
        $this->model->update($usernameLama, [
            'user_plg002' => $username,
            'Sandi002' => ($password === '' ? '' : password_hash($password, PASSWORD_DEFAULT)),
            'Nik002' => $nik,
            'nm_lngkp002' => $nama,
            'no_hp002' => $hp,
            'almt_lngkp002' => $alamat,
            'ft_ktp' => $ktp,
            'ft_sim_a' => $sim
        ]);
        $this->redirect('penyewa/index');
    }
    public function hapus($username) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('penyewa/index');
        $this->model->delete($username);
        $this->redirect('penyewa/index');
    }
    private function upload($field) {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return null;
        if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) exit('Upload foto gagal.');
        if ($_FILES[$field]['size'] > 2 * 1024 * 1024) exit('Ukuran foto maksimal 2 MB.');
        $mime = mime_content_type($_FILES[$field]['tmp_name']);
        $types = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
        if (!isset($types[$mime])) exit('Foto harus JPG atau PNG.');
        $folder = __DIR__ . '/../uploads/';
        $name = bin2hex(random_bytes(12)) . '.' . $types[$mime];
        if (!move_uploaded_file($_FILES[$field]['tmp_name'], $folder . $name)) exit('Foto tidak dapat disimpan.');
        return $name;
    }
}

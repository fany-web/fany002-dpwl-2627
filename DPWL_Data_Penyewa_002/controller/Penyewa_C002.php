<?php
class Penyewa_C002 extends Controller {
    private $model;
    public function __construct() {
        $this->model = new Penyewa_M002();
    }
    public function index() {
        $this->view('v_master/penyewaview002', ['data' => $this->model->semua()]);
    }
    public function tambah() {
        $this->view('v_master/create_penyewaview002');
    }
    public function simpan() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect();
        $data = $this->ambilInput();
        $fotoKtp = $this->upload('foto_ktp');
        $fotoSim = $this->upload('foto_sim');
        if (!$fotoKtp || !$fotoSim) {
            $_SESSION['flash'] = 'Kedua foto identitas wajib diunggah (JPG, PNG, WEBP; maks. 2 MB).';
            $this->redirect('Penyewa_C002/tambah');
        }
        $data['foto_ktp'] = $fotoKtp;
        $data['foto_sim'] = $fotoSim;
        $this->model->simpan($data);
        $_SESSION['flash'] = 'Data penyewa berhasil ditambahkan.';
        $this->redirect();
    }
    public function edit($id = null) {
        $penyewa = $this->model->detail((int)$id);
        if (!$penyewa) { http_response_code(404); exit('Data penyewa tidak ditemukan.'); }
        $this->view('v_master/update_penyewaview002', ['penyewa' => $penyewa]);
    }
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect();
        $id = (int)($_POST['id_penyewa'] ?? 0);
        $lama = $this->model->detail($id);
        if (!$lama) $this->redirect();
        $data = $this->ambilInput();
        $data['foto_ktp'] = $lama['foto_ktp'];
        $data['foto_sim'] = $lama['foto_sim'];
        foreach (['foto_ktp', 'foto_sim'] as $field) {
            if (!empty($_FILES[$field]['name'])) {
                $new = $this->upload($field);
                if ($new) {
                    $old = __DIR__ . '/../uploads/' . $lama[$field];
                    if (is_file($old)) unlink($old);
                    $data[$field] = $new;
                }
            }
        }
        $this->model->ubah($id, $data);
        $_SESSION['flash'] = 'Data penyewa berhasil diperbarui.';
        $this->redirect();
    }
    public function hapus($id = null) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect();
        $data = $this->model->detail((int)$id);
        if ($data) {
            foreach (['foto_ktp', 'foto_sim'] as $field) {
                $path = __DIR__ . '/../uploads/' . $data[$field];
                if (is_file($path)) unlink($path);
            }
            $this->model->hapus((int)$id);
            $_SESSION['flash'] = 'Data penyewa berhasil dihapus.';
        }
        $this->redirect();
    }
    private function ambilInput() {
        return [
            'nm_penyewa' => trim($_POST['nm_penyewa'] ?? ''),
            'alamat' => trim($_POST['alamat'] ?? ''),
            'telp' => trim($_POST['telp'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'username' => trim($_POST['username'] ?? '')
        ];
    }
    private function upload($field) {
        if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return false;
        if ($_FILES[$field]['size'] > 2 * 1024 * 1024) return false;
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES[$field]['tmp_name']);
        $allowed = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
        if (!isset($allowed[$mime])) return false;
        $name = $field . '_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
        if (!move_uploaded_file($_FILES[$field]['tmp_name'], __DIR__ . '/../uploads/' . $name)) return false;
        return $name;
    }
}

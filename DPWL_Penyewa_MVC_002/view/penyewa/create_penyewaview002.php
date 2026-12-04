<h2>Entri Data Penyewa</h2>
<form method="post" enctype="multipart/form-data" action="<?= BASEURL ?>/index.php?url=penyewa/simpan">
    <label>Username (User Pelanggan)</label>
    <input type="text" name="user_plg002" maxlength="50" required>
    <label>Kata Sandi (Password)</label>
    <input type="password" name="Sandi002" maxlength="225" required>
    <label>NIK</label>
    <input type="text" name="Nik002" maxlength="20" required>
    <label>Nama Lengkap</label>
    <input type="text" name="nm_lngkp002" maxlength="100" required>
    <label>Nomor HP</label>
    <input type="text" name="no_hp002" maxlength="20" required>
    <label>Alamat Lengkap</label>
    <input type="text" name="almt_lngkp002" maxlength="20" required>
    <label>Foto KTP</label>
    <input type="file" name="ft_ktp" accept=".jpg,.jpeg,.png" required>
    <label>Foto SIM A</label>
    <input type="file" name="ft_sim_a" accept=".jpg,.jpeg,.png" required>
    <button type="submit">Simpan</button>
    <a class="button secondary" href="<?= BASEURL ?>/index.php?url=penyewa/index">Kembali</a>
</form>

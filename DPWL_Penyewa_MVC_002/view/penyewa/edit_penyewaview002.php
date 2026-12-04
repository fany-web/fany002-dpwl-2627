<h2>Edit Data Penyewa</h2>
<form method="post" enctype="multipart/form-data" action="<?= BASEURL ?>/index.php?url=penyewa/ubah/<?= rawurlencode($data['user_plg002']) ?>">
    <label>Username (User Pelanggan)</label>
    <input type="text" name="user_plg002" maxlength="50" value="<?= htmlspecialchars($data['user_plg002']) ?>" required>
    <label>Kata Sandi Baru</label>
    <input type="password" name="Sandi002" maxlength="225" placeholder="Kosongkan jika tidak diganti">
    <label>NIK</label>
    <input type="text" name="Nik002" maxlength="20" value="<?= htmlspecialchars($data['Nik002']) ?>" required>
    <label>Nama Lengkap</label>
    <input type="text" name="nm_lngkp002" maxlength="100" value="<?= htmlspecialchars($data['nm_lngkp002']) ?>" required>
    <label>Nomor HP</label>
    <input type="text" name="no_hp002" maxlength="20" value="<?= htmlspecialchars($data['no_hp002']) ?>" required>
    <label>Alamat Lengkap</label>
    <input type="text" name="almt_lngkp002" maxlength="20" value="<?= htmlspecialchars($data['almt_lngkp002']) ?>" required>
    <label>Foto KTP (pilih baru jika ingin mengganti)</label>
    <input type="file" name="ft_ktp" accept=".jpg,.jpeg,.png">
    <label>Foto SIM A (pilih baru jika ingin mengganti)</label>
    <input type="file" name="ft_sim_a" accept=".jpg,.jpeg,.png">
    <button type="submit">Simpan Perubahan</button>
    <a class="button secondary" href="<?= BASEURL ?>/index.php?url=penyewa/index">Kembali</a>
</form>

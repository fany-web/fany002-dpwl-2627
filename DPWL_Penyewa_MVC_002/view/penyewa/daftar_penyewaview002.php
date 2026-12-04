<h2>Daftar Penyewa</h2>
<a class="button" href="<?= BASEURL ?>/index.php?url=penyewa/tambah">+ Entri Data Penyewa</a>
<table>
<thead><tr>
<th>No.</th><th>Username</th><th>NIK</th><th>Nama Lengkap</th><th>No. HP</th><th>Alamat Lengkap</th><th>Foto KTP</th><th>Foto SIM A</th><th>Aksi</th>
</tr></thead>
<tbody>
<?php if (empty($penyewa)): ?>
<tr><td colspan="9">Belum ada data penyewa.</td></tr>
<?php else: $no=1; foreach ($penyewa as $p): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= htmlspecialchars($p['user_plg002']) ?></td>
<td><?= htmlspecialchars($p['Nik002']) ?></td>
<td><?= htmlspecialchars($p['nm_lngkp002']) ?></td>
<td><?= htmlspecialchars($p['no_hp002']) ?></td>
<td><?= htmlspecialchars($p['almt_lngkp002']) ?></td>
<td><?= $p['ft_ktp'] ? '<a target="_blank" href="' . BASEURL . '/uploads/' . rawurlencode($p['ft_ktp']) . '">Lihat KTP</a>' : '-' ?></td>
<td><?= $p['ft_sim_a'] ? '<a target="_blank" href="' . BASEURL . '/uploads/' . rawurlencode($p['ft_sim_a']) . '">Lihat SIM</a>' : '-' ?></td>
<td>
<a class="button secondary" href="<?= BASEURL ?>/index.php?url=penyewa/edit/<?= rawurlencode($p['user_plg002']) ?>">Edit</a>
<form class="inline" method="post" action="<?= BASEURL ?>/index.php?url=penyewa/hapus/<?= rawurlencode($p['user_plg002']) ?>" onsubmit="return confirm('Yakin menghapus data ini?')">
<button class="danger" type="submit">Hapus</button>
</form>
</td>
</tr>
<?php endforeach; endif; ?>
</tbody></table>

<div class="card"><div class="card-header"><h3 class="card-title">Daftar Data Penyewa</h3><div class="card-tools"><a class="btn btn-primary btn-sm" href="<?= base_url('Penyewa_C002/tambah') ?>"><i class="fas fa-plus"></i> Tambah Penyewa</a></div></div>
<div class="card-body">
<?php if (!empty($_SESSION['flash'])): ?><div class="alert alert-info"><?= htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?></div><?php endif; ?>
<div class="table-responsive"><table class="table table-bordered table-striped"><thead><tr><th>No</th><th>Nama</th><th>Alamat</th><th>Telepon</th><th>Email</th><th>Username</th><th>Foto KTP</th><th>Foto SIM A</th><th>Aksi</th></tr></thead><tbody>
<?php if (empty($data)): ?><tr><td colspan="9" class="text-center">Belum ada data penyewa.</td></tr><?php else: foreach ($data as $i=>$row): ?><tr>
<td><?= $i+1 ?></td><td><?= htmlspecialchars($row['nm_penyewa']) ?></td><td><?= htmlspecialchars($row['alamat']) ?></td><td><?= htmlspecialchars($row['telp']) ?></td><td><?= htmlspecialchars($row['email']) ?></td><td><?= htmlspecialchars($row['username']) ?></td>
<td><a target="_blank" href="<?= base_url('uploads/'.rawurlencode($row['foto_ktp'])) ?>"><img class="thumb" src="<?= base_url('uploads/'.rawurlencode($row['foto_ktp'])) ?>" alt="KTP"></a></td>
<td><a target="_blank" href="<?= base_url('uploads/'.rawurlencode($row['foto_sim'])) ?>"><img class="thumb" src="<?= base_url('uploads/'.rawurlencode($row['foto_sim'])) ?>" alt="SIM A"></a></td>
<td class="text-nowrap"><a class="btn btn-warning btn-xs" href="<?= base_url('Penyewa_C002/edit/'.$row['id_penyewa']) ?>">Edit</a>
<form method="post" action="<?= base_url('Penyewa_C002/hapus/'.$row['id_penyewa']) ?>" style="display:inline" onsubmit="return confirm('Hapus data penyewa ini?')"><button class="btn btn-danger btn-xs">Hapus</button></form></td>
</tr><?php endforeach; endif; ?></tbody></table></div></div></div>

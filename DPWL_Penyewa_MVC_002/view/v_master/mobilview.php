<div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">DATA MOBIL</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= base_url('Admin_C/index') ?>">Home</a></li>
              <li class="breadcrumb-item active">Data Mobil</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-body">
                <a href="<?= base_url('Mobil_C/create_mobil') ?>" class="btn btn-primary mb-3">
                  <i class="fas fa-car mr-1"></i> Tambah Data Mobil
                </a>
                <div class="table-responsive">
                  <table class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>No. Plat</th>
                        <th>Nama Mobil</th>
                        <th>Jumlah Kursi</th>
                        <th>Jumlah Bagasi</th>
                        <th>Jenis Mobil</th>
                        <th>Transmisi</th>
                        <th>Tahun</th>
                        <th>Foto</th>
                        <th>Biaya Perhari</th>
                        <th>Catatan Unit</th>
                        <th>Status Unit</th>
                        <th>Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($dtmobil as $m) : ?>
                        <tr>
                          <td><?= htmlspecialchars($m['no_plat']) ?></td>
                          <td><?= htmlspecialchars($m['nm_mobil']) ?></td>
                          <td><?= htmlspecialchars($m['nkursi']) ?></td>
                          <td><?= htmlspecialchars($m['nbagasi']) ?></td>
                          <td><?= htmlspecialchars($m['jns_mobil']) ?></td>
                          <td><?= htmlspecialchars($m['transmisi']) ?></td>
                          <td><?= htmlspecialchars($m['thn_pembuatan']) ?></td>
                          <td>
                            <?php if (!empty($m['ft_dpn'])): ?>
                              <img src="<?= base_url('img/' . $m['ft_dpn']) ?>" width="60" class="img-thumbnail mb-1" alt="Depan"><br>
                            <?php endif; ?>
                            <?php if (!empty($m['ft_blkg'])): ?>
                              <img src="<?= base_url('img/' . $m['ft_blkg']) ?>" width="60" class="img-thumbnail mb-1" alt="Belakang"><br>
                            <?php endif; ?>
                            <?php if (!empty($m['ft_inter'])): ?>
                              <img src="<?= base_url('img/' . $m['ft_inter']) ?>" width="60" class="img-thumbnail" alt="Dalam">
                            <?php endif; ?>
                          </td>
                          </td>
                          <td><?= number_format($m['biaya_sewa'], 2, '.', '') ?></td>
                          <td><?= htmlspecialchars($m['catatan_unit'] ?? '') ?></td>
                          <td><?= htmlspecialchars($m['status_unit']) ?></td>
                          <td>
                            <a href="<?= base_url('Mobil_C/edit/' . rawurlencode($m['no_plat'])) ?>" class="btn btn-warning btn-sm mb-1">Edit</a><br>
                            <a href="<?= base_url('Mobil_C/hapus/' . rawurlencode($m['no_plat'])) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
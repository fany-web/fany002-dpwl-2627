<div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">DATA PENYEWA</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= base_url('Admin_C/index') ?>">Home</a></li>
              <li class="breadcrumb-item active">Data Penyewa</li>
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
                <a href="<?= base_url('Penyewa_C002/create_penyewa') ?>" class="btn btn-primary mb-3">
                  <i class="fas fa-user-plus mr-1"></i> Tambah Data Penyewa
                </a>
                <div class="table-responsive">
                  <table class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>Username</th>
                        <th>NIK</th>
                        <th>Nama Lengkap</th>
                        <th>No. HP</th>
                        <th>Alamat Lengkap</th>
                        <th>Foto Identitas<br>(KTP &amp; SIM A)</th>
                        <th>Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($dtpenyewa as $p) : ?>
                        <tr>
                          <td><?= htmlspecialchars($p['user_plg002']) ?></td>
                          <td><?= htmlspecialchars($p['nik002']) ?></td>
                          <td><?= htmlspecialchars($p['nm_lngkp002']) ?></td>
                          <td><?= htmlspecialchars($p['no_hp002']) ?></td>
                          <td><?= htmlspecialchars($p['almt_lngkp002']) ?></td>
                          <td>
                            <strong>KTP:</strong><br>
                            <?php if (!empty($p['ft_ktp002'])): ?>
                              <img src="<?= base_url('img/' . $p['ft_ktp002']) ?>" width="60" class="mb-2 border" alt="KTP">
                            <?php else: ?>
                              -
                            <?php endif; ?>
                            <br>
                            <strong>SIM A:</strong><br>
                            <?php if (!empty($p['ft_sim_a002'])): ?>
                              <img src="<?= base_url('img/' . $p['ft_sim_a002']) ?>" width="60" class="border" alt="SIM A">
                            <?php else: ?>
                              -
                            <?php endif; ?>
                          </td>
                          <td>
                            <a href="<?= base_url('Penyewa_C002/edit/' . $p['user_plg002']) ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="<?= base_url('Penyewa_C002/hapus/' . $p['user_plg002']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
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
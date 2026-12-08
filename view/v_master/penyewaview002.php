<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Data Penyewa</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('Penyewa_C002/index') ?>">Home</a></li>
            <li class="breadcrumb-item active">Data Penyewa</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <div class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <a href="<?= base_url('Penyewa_C002/create_penyewa') ?>" class="btn btn-primary mb-3">
                <i class="fas fa-user-plus"></i>
                Tambah Data Penyewa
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
                      <th>Foto KTP</th>
                      <th>Foto SIM A</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (!empty($dtpenyewa)) : ?>
                      <?php foreach ($dtpenyewa as $p) : ?>
                        <tr>
                          <td><?= htmlspecialchars($p['user_plg002'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                          <td><?= htmlspecialchars($p['nik002'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                          <td><?= htmlspecialchars($p['nm_lngkp002'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                          <td><?= htmlspecialchars($p['no_hp002'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                          <td><?= htmlspecialchars($p['almt_lngkp002'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                          <td>
                            <?php if (!empty($p['ft_ktp'])) : ?>
                              <img src="<?= base_url('img/' . rawurlencode($p['ft_ktp'])) ?>" alt="Foto KTP" style="width: 60px; height: auto;">
                            <?php else : ?>
                              <span class="text-muted">-</span>
                            <?php endif; ?>
                          </td>
                          <td>
                            <?php if (!empty($p['ft_sim_a'])) : ?>
                              <img src="<?= base_url('img/' . rawurlencode($p['ft_sim_a'])) ?>" alt="Foto SIM A" style="width: 60px; height: auto;">
                            <?php else : ?>
                              <span class="text-muted">-</span>
                            <?php endif; ?>
                          </td>
                          <td>
                            <a href="<?= base_url('Penyewa_C002/edit/' . rawurlencode($p['nik002'])) ?>"
                               class="btn btn-warning btn-sm">Edit</a>
                            <a href="<?= base_url('Penyewa_C002/hapus/' . rawurlencode($p['nik002'])) ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else : ?>
                      <tr>
                        <td colspan="8" class="text-center">Belum ada data penyewa.</td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <!-- /.col-lg-12 -->
      </div>
      <!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
  <!-- Control sidebar content goes here -->
  <div class="p-3">
    <h5>Title</h5>
    <p>Sidebar content</p>
  </div>
</aside>
<!-- /.control-sidebar -->
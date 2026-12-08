<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Update Data Penyewa</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item">
              <a href="<?= base_url('Penyewa_C002/index') ?>">Master Penyewa</a>
            </li>
            <li class="breadcrumb-item active">Update Penyewa</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <section class="content">
    <div class="container-fluid">

      <div class="card card-warning">

        <div class="card-header">
          <h3 class="card-title">
            <i class="fas fa-user-edit"></i>
            Form Update Data Penyewa
          </h3>
        </div>

        <form action="<?= base_url('Penyewa_C002/UpdatePenyewa') ?>" method="post" enctype="multipart/form-data">

          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="nik002">NIK</label>
                  <input type="text" class="form-control" id="nik002" name="nik002" value="<?= htmlspecialchars($penyewa['nik002'] ?? '', ENT_QUOTES, 'UTF-8') ?>" readonly required>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="user_plg002">Username Pelanggan</label>
                  <input type="text" class="form-control" id="user_plg002" name="user_plg002" value="<?= htmlspecialchars($penyewa['user_plg002'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="nm_lngkp002">Nama Lengkap</label>
                  <input type="text" class="form-control" id="nm_lngkp002" name="nm_lngkp002" value="<?= htmlspecialchars($penyewa['nm_lngkp002'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="no_hp002">No. HP</label>
                  <input type="text" class="form-control" id="no_hp002" name="no_hp002" value="<?= htmlspecialchars($penyewa['no_hp002'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="almt_lngkp002">Alamat Lengkap</label>
                  <input type="text" class="form-group" style="width:100%; padding: .375rem .75rem; border: 1px solid #ced4da; border-radius: .25rem;" id="almt_lngkp002" name="almt_lngkp002" value="<?= htmlspecialchars($penyewa['almt_lngkp002'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="sandi002">Password / Sandi Baru</label>
                  <input type="password" class="form-control" id="sandi002" name="sandi002" placeholder="Kosongkan jika tidak ingin mengubah sandi">
                  <input type="hidden" name="sandi002_asli" value="<?= htmlspecialchars($penyewa['sandi002'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="ft_ktp">Foto KTP</label>
                  <?php if (!empty($penyewa['ft_ktp'])) : ?>
                    <div class="mb-2">
                      <img src="<?= base_url('img/' . rawurlencode($penyewa['ft_ktp'])) ?>" alt="Foto KTP" class="img-thumbnail" style="max-height: 100px;">
                    </div>
                  <?php endif; ?>
                  <input type="file" class="form-control-file" id="ft_ktp" name="ft_ktp" accept="image/*">
                  <small class="form-text text-muted">Format JPG, JPEG atau PNG</small>
                  <input type="hidden" name="ft_ktp_asli" value="<?= htmlspecialchars($penyewa['ft_ktp'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="ft_sim_a">Foto SIM A</label>
                  <?php if (!empty($penyewa['ft_sim_a'])) : ?>
                    <div class="mb-2">
                      <img src="<?= base_url('img/' . rawurlencode($penyewa['ft_sim_a'])) ?>" alt="Foto SIM A" class="img-thumbnail" style="max-height: 100px;">
                    </div>
                  <?php endif; ?>
                  <input type="file" class="form-control-file" id="ft_sim_a" name="ft_sim_a" accept="image/*">
                  <small class="form-text text-muted">Format JPG, JPEG atau PNG</small>
                  <input type="hidden" name="ft_sim_a_asli" value="<?= htmlspecialchars($penyewa['ft_sim_a'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
              </div>
            </div>
          </div>

          <div class="card-footer">
            <button type="submit" class="btn btn-warning">
              <i class="fas fa-save"></i> Update Data
            </button>
            <a href="<?= base_url('Penyewa_C002/index') ?>" class="btn btn-secondary">
              <i class="fas fa-arrow-left"></i> Kembali
            </a>
          </div>

        </form>
      </div>
    </div>
  </section>
</div>
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Entri Data Penyewa</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item">
              <a href="<?= base_url('Penyewa_C002/index') ?>">Master Penyewa</a>
            </li>
            <li class="breadcrumb-item active">Entri Penyewa</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <section class="content">
    <div class="container-fluid">

      <div class="card card-primary">

        <div class="card-header">
          <h3 class="card-title">
            <i class="fas fa-user-plus"></i>
            Form Entri Data Penyewa
          </h3>
        </div>

        <form action="<?= base_url('Penyewa_C002/simpan') ?>" method="post" enctype="multipart/form-data">

          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="user_plg002">Username Pelanggan</label>
                  <input type="text" class="form-control" id="user_plg002" name="user_plg002" placeholder="Contoh: budi002" required>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="sandi002">Password / Sandi</label>
                  <input type="password" class="form-control" id="sandi002" name="sandi002" placeholder="Masukkan sandi" required>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="nik002">NIK</label>
                  <input type="text" class="form-control" id="nik002" name="nik002" maxlength="50" placeholder="Contoh: 1971010100010001" required>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="nm_lngkp002">Nama Lengkap</label>
                  <input type="text" class="form-control" id="nm_lngkp002" name="nm_lngkp002" placeholder="Contoh: Budi Santoso" required>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="no_hp002">No. HP</label>
                  <input type="text" class="form-control" id="no_hp002" name="no_hp002" placeholder="Contoh: 081234567890" required>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="almt_lngkp002">Alamat Lengkap</label>
                  <input type="text" class="form-control" id="almt_lngkp002" name="almt_lngkp002" placeholder="Contoh: Jl. Merdeka No. 10, Pangkalpinang" required>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="ft_ktp">Foto KTP</label>
                  <input type="file" class="form-control-file" id="ft_ktp" name="ft_ktp" accept="image/*" required>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="ft_sim_a">Foto SIM A</label>
                  <input type="file" class="form-control-file" id="ft_sim_a" name="ft_sim_a" accept="image/*" required>
                </div>
              </div>
            </div>
          </div>

          <div class="card-footer">
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-save"></i> Simpan Data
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
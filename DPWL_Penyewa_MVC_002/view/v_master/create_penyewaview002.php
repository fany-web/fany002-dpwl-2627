<div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Entri Data Penyewa</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= base_url('Penyewa_C002/index') ?>">Master Penyewa</a></li>
              <li class="breadcrumb-item active">Entri Penyewa</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <section class="content">
      <div class="container-fluid">
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-user-plus mr-2"></i>Form Entri Data Penyewa</h3>
          </div>
          <form action="<?= base_url('Penyewa_C002/simpan') ?>" method="post" enctype="multipart/form-data">
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Username (User Pelanggan)</label>
                    <input type="text" name="user_plg002" class="form-control" placeholder="Contoh: Budi123" required>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Kata Sandi (Password)</label>
                    <input type="password" name="sandi002" class="form-control" placeholder="Masukkan kata sandi" required>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-4">
                  <div class="form-group">
                    <label>NIK</label>
                    <input type="text" name="nik002" class="form-control" placeholder="Nomor Induk Kependudukan" required>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nm_lngkp002" class="form-control" placeholder="Contoh: Budi Santoso" required>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>No. Handphone</label>
                    <input type="text" name="no_hp002" class="form-control" placeholder="Contoh: 081234567890" required>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label>Alamat Lengkap</label>
                <textarea name="almt_lngkp002" class="form-control" rows="3" placeholder="Masukkan alamat lengkap penyewa" required></textarea>
              </div>

              <hr>
              <h5 class="mb-3"><i class="fas fa-id-card mr-2"></i>Dokumen Identitas</h5>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Foto KTP (ft_ktp)</label>
                    <input type="file" name="ft_ktp002" class="form-control" style="height: auto; padding: 4px;" accept=".jpg,.jpeg,.png" required>
                    <small class="form-text text-muted">Format JPG, JPEG atau PNG</small>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Foto SIM A (ft_sim_a)</label>
                    <input type="file" name="ft_sim_a002" class="form-control" style="height: auto; padding: 4px;" accept=".jpg,.jpeg,.png" required>
                    <small class="form-text text-muted">Format JPG, JPEG atau PNG</small>
                  </div>
                </div>
              </div>
            </div>

            <div class="card-footer">
              <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan</button>
              <a href="<?= base_url('Penyewa_C002/index') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
            </div>
          </form>
        </div>
      </div>
    </section>
  </div>
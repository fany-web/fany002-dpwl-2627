<div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Entri Data Mobil</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= base_url('Mobil_C/index') ?>">Master Mobil</a></li>
              <li class="breadcrumb-item active">Entri Mobil</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <section class="content">
      <div class="container-fluid">
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-car mr-2"></i>Form Entri Data Mobil</h3>
          </div>
          <form action="<?= base_url('Mobil_C/simpan') ?>" method="post" enctype="multipart/form-data">
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>No. Plat</label>
                    <input type="text" name="no_plat" class="form-control" placeholder="Contoh: BN 1234 AB" required>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Nama Mobil</label>
                    <input type="text" name="nm_mobil" class="form-control" placeholder="Contoh: Toyota Avanza" required>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-3">
                  <div class="form-group">
                    <label>Jumlah Kursi</label>
                    <input type="number" name="nkursi" class="form-control" min="1" required>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label>Jumlah Bagasi</label>
                    <input type="number" name="nbagasi" class="form-control" min="0" required>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label>Jenis Mobil</label>
                    <select name="jns_mobil" class="form-control" required>
                      <option value="">-- Pilih Jenis --</option>
                      <option value="Sedan">Sedan</option>
                      <option value="Hatchback">Hatchback</option>
                      <option value="MPV">MPV</option>
                      <option value="SUV">SUV</option>
                      <option value="Pickup">Pickup</option>
                      <option value="Minibus">Minibus</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label>Transmisi</label>
                    <select name="transmisi" class="form-control" required>
                      <option value="">-- Pilih Transmisi --</option>
                      <option value="Manual">Manual</option>
                      <option value="Matic">Matic</option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Tahun Pembuatan</label>
                    <input type="number" name="thn_pembuatan" class="form-control" placeholder="Contoh: 2024" required>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Biaya Per Hari</label>
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Rp</span>
                      </div>
                      <input type="number" step="0.01" name="biaya_sewa" class="form-control" placeholder="Contoh: 350000" required>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Status Unit</label>
                    <select name="status_unit" class="form-control" required>
                      <option value="">-- Pilih Status --</option>
                      <option value="Tersedia">Tersedia</option>
                      <option value="Disewa">Disewa</option>
                      <option value="Perawatan">Perawatan</option>
                    </select>
                  </div>
                </div>
              </div>

              <hr>
              <h5 class="mb-3"><i class="fas fa-camera mr-2"></i>Foto Mobil</h5>

              <div class="row">
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Foto Depan</label>
                    <input type="file" name="ft_dpn" class="form-control" style="height: auto; padding: 4px;" accept=".jpg,.jpeg,.png" required>
                    <small class="form-text text-muted">Format JPG, JPEG atau PNG</small>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Foto Belakang</label>
                    <input type="file" name="ft_blkg" class="form-control" style="height: auto; padding: 4px;" accept=".jpg,.jpeg,.png" required>
                    <small class="form-text text-muted">Format JPG, JPEG atau PNG</small>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Foto Interior</label>
                    <input type="file" name="ft_inter" class="form-control" style="height: auto; padding: 4px;" accept=".jpg,.jpeg,.png" required>
                    <small class="form-text text-muted">Format JPG, JPEG atau PNG</small>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label>Catatan Unit</label>
                <textarea name="catatan_unit" class="form-control" rows="3" placeholder="Masukkan catatan mengenai kendaraan" required></textarea>
              </div>
            </div>

            <div class="card-footer">
              <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan</button>
              <a href="<?= base_url('Mobil_C/index') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
            </div>
          </form>
        </div>
      </div>
    </section>
  </div>
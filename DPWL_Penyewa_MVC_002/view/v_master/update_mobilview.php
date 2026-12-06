<div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Ubah Data Mobil</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= base_url('Mobil_C/index') ?>">Master Mobil</a></li>
              <li class="breadcrumb-item active">Ubah Mobil</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <section class="content">
      <div class="container-fluid">
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-car mr-2"></i>Form Ubah Data Mobil</h3>
          </div>
          <form action="<?= base_url('Mobil_C/UpdateMobil') ?>" method="post" enctype="multipart/form-data">
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>No. Plat</label>
                    <input type="text" name="no_plat" class="form-control" placeholder="Contoh: BN 1234 AB" value="<?= htmlspecialchars($mobil['no_plat']) ?>" readonly>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Nama Mobil</label>
                    <input type="text" name="nm_mobil" class="form-control" placeholder="Contoh: Toyota Avanza" value="<?= htmlspecialchars($mobil['nm_mobil']) ?>" required>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-3">
                  <div class="form-group">
                    <label>Jumlah Kursi</label>
                    <input type="number" name="nkursi" class="form-control" min="1" value="<?= htmlspecialchars($mobil['nkursi']) ?>" required>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label>Jumlah Bagasi</label>
                    <input type="number" name="nbagasi" class="form-control" min="0" value="<?= htmlspecialchars($mobil['nbagasi']) ?>" required>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label>Jenis Mobil</label>
                    <select name="jns_mobil" class="form-control" required>
                      <option value="">-- Pilih Jenis --</option>
                      <option value="Sedan" <?= $mobil['jns_mobil'] == 'Sedan' ? 'selected' : '' ?>>Sedan</option>
                      <option value="Hatchback" <?= $mobil['jns_mobil'] == 'Hatchback' ? 'selected' : '' ?>>Hatchback</option>
                      <option value="MPV" <?= $mobil['jns_mobil'] == 'MPV' ? 'selected' : '' ?>>MPV</option>
                      <option value="SUV" <?= $mobil['jns_mobil'] == 'SUV' ? 'selected' : '' ?>>SUV</option>
                      <option value="Pickup" <?= $mobil['jns_mobil'] == 'Pickup' ? 'selected' : '' ?>>Pickup</option>
                      <option value="Minibus" <?= $mobil['jns_mobil'] == 'Minibus' ? 'selected' : '' ?>>Minibus</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <label>Transmisi</label>
                    <select name="transmisi" class="form-control" required>
                      <option value="">-- Pilih Transmisi --</option>
                      <option value="Manual" <?= $mobil['transmisi'] == 'Manual' ? 'selected' : '' ?>>Manual</option>
                      <option value="Matic" <?= $mobil['transmisi'] == 'Matic' ? 'selected' : '' ?>>Matic</option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Tahun Pembuatan</label>
                    <input type="number" name="thn_pembuatan" class="form-control" value="<?= htmlspecialchars($mobil['thn_pembuatan']) ?>" required>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Biaya Per Hari</label>
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Rp</span>
                      </div>
                      <input type="number" step="0.01" name="biaya_sewa" class="form-control" value="<?= htmlspecialchars($mobil['biaya_sewa']) ?>" required>
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Status Unit</label>
                    <select name="status_unit" class="form-control" required>
                      <option value="">-- Pilih Status --</option>
                      <option value="Tersedia" <?= $mobil['status_unit'] == 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                      <option value="Disewa" <?= $mobil['status_unit'] == 'Disewa' ? 'selected' : '' ?>>Disewa</option>
                      <option value="Perawatan" <?= $mobil['status_unit'] == 'Perawatan' ? 'selected' : '' ?>>Perawatan</option>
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
                    <input type="file" name="ft_dpn" class="form-control" style="height: auto; padding: 4px;" accept=".jpg,.jpeg,.png">
                    <small class="form-text text-muted">Format JPG, JPEG atau PNG</small>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Foto Belakang</label>
                    <input type="file" name="ft_blkg" class="form-control" style="height: auto; padding: 4px;" accept=".jpg,.jpeg,.png">
                    <small class="form-text text-muted">Format JPG, JPEG atau PNG</small>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group">
                    <label>Foto Interior</label>
                    <input type="file" name="ft_inter" class="form-control" style="height: auto; padding: 4px;" accept=".jpg,.jpeg,.png">
                    <small class="form-text text-muted">Format JPG, JPEG atau PNG</small>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label>Catatan Unit</label>
                <textarea name="catatan_unit" class="form-control" rows="3" required><?= htmlspecialchars($mobil['catatan_unit'] ?? '') ?></textarea>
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
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-10">
            <div class="card shadow mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="m-0 font-weight-bold">
                        Edit Produk : <strong><?= $record['kode_produk'] ?></strong>
                    </h5>
                </div>
                <div class="card-body">

                    <?php if($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <?= $this->session->flashdata('success') ?>
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    <?php endif; ?>

                    <?php if($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
                    <?php endif; ?>

                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Kode Produk</label>
                                    <input type="text" class="form-control" value="<?= $record['kode_produk'] ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Nama Produk <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_produk" class="form-control" 
                                           value="<?= set_value('nama_produk', $record['nama_produk']) ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Kategori <span class="text-danger">*</span></label>
                                    <select name="kategori_id" class="form-control" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        <?php foreach($kategori as $k): ?>
                                            <option value="<?= $k->kategori_id ?>" 
                                                <?= ($record['kategori_id'] == $k->kategori_id) ? 'selected' : '' ?>>
                                                <?= $k->nama_kategori ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Merek</label>
                                    <input type="text" name="merek" class="form-control" 
                                           value="<?= set_value('merek', $record['merek']) ?>">
                                </div>

                                <div class="form-group">
                                    <label>Tipe / Model</label>
                                    <input type="text" name="tipe" class="form-control" 
                                           value="<?= set_value('tipe', $record['tipe']) ?>">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Harga Beli</label>
                                    <input type="number" name="harga_beli" class="form-control" 
                                           value="<?= set_value('harga_beli', $record['harga_beli']) ?>">
                                </div>

                                <div class="form-group">
                                    <label>Harga Jual <span class="text-danger">*</span></label>
                                    <input type="number" name="harga_jual" class="form-control" 
                                           value="<?= set_value('harga_jual', $record['harga_jual']) ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Stok <span class="text-danger">*</span></label>
                                    <input type="number" name="stok" class="form-control" 
                                           value="<?= set_value('stok', $record['stok']) ?>" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Garansi Toko</label>
                                            <select name="garansi_toko" class="form-control">
                                                <option value="30 hari" <?= ($record['garansi_toko'] == '30 hari') ? 'selected' : '' ?>>30 hari</option>
                                                <option value="60 hari" <?= ($record['garansi_toko'] == '60 hari') ? 'selected' : '' ?>>60 hari</option>
                                                <option value="90 hari" <?= ($record['garansi_toko'] == '90 hari') ? 'selected' : '' ?>>90 hari</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Garansi Resmi</label>
                                            <select name="garansi_resmi" class="form-control">
                                                <option value="1 tahun" <?= ($record['garansi_resmi'] == '1 tahun') ? 'selected' : '' ?>>1 tahun</option>
                                                <option value="2 tahun" <?= ($record['garansi_resmi'] == '2 tahun') ? 'selected' : '' ?>>2 tahun</option>
                                                <option value="3 tahun" <?= ($record['garansi_resmi'] == '3 tahun') ? 'selected' : '' ?>>3 tahun</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control" rows="3"><?= set_value('deskripsi', $record['deskripsi']) ?></textarea>
                                </div>

                                <!-- GAMBAR PRODUK -->
                                <div class="form-group">
                                    <label>Gambar Saat Ini</label><br>
                                    <?php if (!empty($record['gambar_produk'])): ?>
                                        <img src="<?= base_url('assets/images/produk/'.$record['gambar_produk']) ?>" 
                                             width="200" class="img-thumbnail mb-2">
                                        <p class="text-muted"><small>Ganti gambar (biarkan kosong jika tidak ingin ganti)</small></p>
                                    <?php else: ?>
                                        <p class="text-muted"><em>Belum ada gambar</em></p>
                                    <?php endif; ?>
                                    <input type="file" name="gambar_produk" class="form-control" accept="image/*">
                                </div>
                            </div>
                        </div>

                        <hr>
                        <button type="submit" name="submit" class="btn btn-warning btn-lg">
                            <i class="fa-solid fa-save"></i> Update Produk
                        </button>
                        <a href="<?= base_url('produk') ?>" class="btn btn-secondary btn-lg">
                            Kembali
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
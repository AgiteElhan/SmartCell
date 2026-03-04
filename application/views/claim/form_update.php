<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fa-solid fa-clipboard-check"></i> Update Claim Garansi
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('dashboard'); ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('claim'); ?>">Claim</a></li>
                <li class="breadcrumb-item active">Update</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-6 mx-auto">
            <div class="card shadow mb-4">
                <div class="card-header bg-gradient-warning text-dark">
                    <h6 class="m-0 font-weight-bold">
                        No Nota :
                        <span class="badge badge-dark"><?= $record->no_nota; ?></span>
                    </h6>
                </div>

                <div class="card-body">

                    <!-- Flash Message -->
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success">
                            <?= $this->session->flashdata('success'); ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('claim/update/'.$record->id_claim); ?>" method="post">
                        <input type="hidden" name="id_claim" value="<?= $record->id_claim; ?>">
                        <input type="hidden" name="id_detail" value="<?= $record->id_detail; ?>">

                        <!-- STATUS CLAIM -->
                        <div class="form-group">
                            <label>
                                <i class="fa-solid fa-list-check"></i> Status Claim
                            </label>
                            <select name="status" class="form-control" required>
                                <option value="Diterima" <?= ($record->status == 'Diterima') ? 'selected' : ''; ?>>Diterima</option>
                                <option value="Diproses" <?= ($record->status == 'Diproses') ? 'selected' : ''; ?>>Diproses</option>
                                <option value="Selesai" <?= ($record->status == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                                <option value="Ditolak" <?= ($record->status == 'Ditolak') ? 'selected' : ''; ?>>Ditolak</option>
                            </select>
                        </div>

                        <!-- GANTI UNIT -->
                        <div class="form-group">
                            <label>
                                <i class="fa-solid fa-box-open"></i> Ganti Unit
                            </label>
                            <select name="ganti_unit" class="form-control">
                                <option value="Tidak" <?= ($record->ganti_unit == 'Tidak') ? 'selected' : ''; ?>>Tidak</option>
                                <option value="Ya" <?= ($record->ganti_unit == 'Ya') ? 'selected' : ''; ?>>Ya</option>
                            </select>
                        </div>

                        <!-- KETERANGAN -->
                        <div class="form-group">
                            <label>
                                <i class="fa-solid fa-note-sticky"></i> Keterangan
                            </label>
                            <textarea name="keterangan" class="form-control" rows="3"
                                placeholder="Catatan tambahan..."><?= $record->keterangan; ?></textarea>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="<?= base_url('claim'); ?>" class="btn btn-secondary">
                                <i class="fa-solid fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" name="submit" class="btn btn-warning">
                                <i class="fa-solid fa-save"></i> Update Claim
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

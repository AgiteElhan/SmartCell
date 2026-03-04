<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <i class="fas fa-wallet text-primary" style="font-size: 3rem;"></i>
                    </div>
                    
                    <h4 class="text-primary font-weight-bold mb-4">Bayar via GoPay</h4>

                    <div class="va-container mb-4 p-4 bg-light rounded">
                        <p class="mb-2 text-muted">Virtual Account Anda:</p>
                        <h3 class="text-dark font-weight-bold"><?= $virtual_account ?></h3>
                        <small class="text-muted d-block mt-2">Gunakan nomor ini untuk transfer di aplikasi GoPay</small>
                    </div>

                    <!-- Rincian Harga -->
                    <div class="mb-4 text-left">
                        <table class="table table-sm">
                            <tr>
                                <td>Total Harga</td>
                                <td class="text-end">Rp <?= number_format($total_harga,0,',','.'); ?></td>
                            </tr>
                            <tr class="table-secondary">
                                <td><strong>Total Bayar</strong></td>
                                <td class="text-end"><strong>Rp <?= number_format($total_bayar,0,',','.'); ?></strong></td>
                            </tr>
                        </table>
                    </div>

                    <form action="<?= base_url('penjualan/bayar') ?>" method="post" target="_blank">
                        <button type="submit" class="btn btn-success btn-lg btn-block mt-3 py-3">
                            <i class="fas fa-check-circle mr-2"></i> BAYAR
                        </button>
                    </form>

                    <div class="mt-4">
                        <small class="text-muted">
                            <i class="fas fa-info-circle mr-1"></i>
                            Masukkan nomor Virtual Account di aplikasi GoPay Anda untuk membayar
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

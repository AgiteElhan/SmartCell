 <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-gradient-primary text-white">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th>Tanggal Retur</th>
                            <th>Nomor Pembelian</th>
                            <th>Nama Produk</th>
                            <th>Quantity Retur</th>
                            <th>Keterangan</th>
                            <th>Alasan</th>
                            <th>Bukti Kerusakan</th>
                            <th><i class="fas fa-solid fa-cog"></i></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($record)): ?>
                            <?php $no=1; foreach($record as $r): ?>
                            <tr>
                                <td class="text-center font-weight-bold"><?= $no++; ?></td>
                                <td>
                                    <i class="far fa-calendar-alt text-primary"></i>
                                    <?= date('d/m/Y', strtotime($r['tanggal_retur'])); ?>
                                </td>
                                <td>
                                    <?= $r['no_faktur']; ?>
                                </td>
                                <td class="font-weight-bold text-gray-800">
                                    <?= $r['nama_produk']; ?>
                                </td>
                                <td class="font-weight-bold text-gray-800">
                                    <?= $r['qty_retur']; ?>
                                </td>
                                <td>
                                    <small class="text-muted"><?= $r['keterangan']; ?></small>
                                </td>
                                <td><?= $r['alasan']; ?></td>

                                <td class="text-center">
                                    <?php if (!empty($r['bukti_kerusakan'])): ?>
                                        <a href="<?= base_url('assets/images/retur/'.$r['bukti_kerusakan']); ?>" 
                                           target="_blank"
                                           data-toggle="tooltip" 
                                           title="Klik untuk memperbesar">
                                            <img 
                                                src="<?= base_url('assets/images/retur/'.$r['bukti_kerusakan']); ?>" 
                                                class="img-thumbnail shadow-sm"
                                                style="max-width: 80px; max-height: 80px; cursor: pointer;"
                                                alt="Bukti Kerusakan">
                                        </a>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">
                                            <i class="fas fa-times"></i> Tidak ada
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('retur/detail/'.$r['id_retur']); ?>"
                                        class="btn btn-info btn-sm btn-circle shadow-sm"
                                        data-toggle="tooltip"
                                        title="Lihat Detail Retur">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="fas fa-inbox fa-3x text-gray-300 mb-3"></i>
                                    <p class="text-gray-600">Belum ada data retur pembelian</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
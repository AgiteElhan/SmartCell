
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead class="bg-gradient-primary text-white">
                            <tr>
                                <th width="5%">No</th>
                                <th>No Nota</th>
                                <th>Tanggal</th>
                                <th>Nama Customer</th>
                                <th>Nama Produk</th>
                                <th>Total Bayar</th>
                                <th>Pembayaran</th>
                                <th><i class="fas fa-solid fa-cog"></i></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach ($record as $p): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= $p->no_nota ?></td>
                                <td><?= date('d-m-Y', strtotime($p->tanggal)) ?></td>
                                
                                <td><?= $p->nama_member ?: ($p->nama_customer ?: 'Umum') ?></td>
                                <td><?= $p->nama_produk ?></td>

                                <td>Rp <?= number_format($p->total_bayar) ?></td>
                                <td><?= $p->metode_pembayaran ?></td>
                                <td class="text-center">
                                    <button type="button"
                                            onclick="window.open('<?= base_url('penjualan/detail/'.$p->id_penjualan) ?>','_blank')"
                                            class="btn btn-info btn-sm btn-circle shadow-sm">
                                            <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach ?>
                        </tbody>
                </table>  
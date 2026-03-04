
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead class="bg-gradient-primary text-white">
                            <tr>
                                <th width="5%">No</th>
                                <th>No Faktur</th>
                                <th>Tanggal</th>
                                <th>Supplier</th>
                                <th>Nama Produk</th>
                                <th>Quantity</th>
                                <th>Total Bayar</th>
                                <th><i class="fas fa-solid fa-cog"></i></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach ($record as $p): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= $p->no_faktur ?></td>
                                <td><?= date('d-m-Y', strtotime($p->tanggal)) ?></td>

                                <!-- INI INTINYA -->
                                <td><?= $p->nama_supplier ?></td>

                                <td><?= $p->nama_produk ?></td>
                                <td><?= $p->total_qty ?></td>
                                <td>Rp <?= number_format($p->total_pembelian) ?></td>
                                <td class="text-center">
                                    <button type="button"
                                            onclick="window.open('<?= base_url('pembelian/detail/'.$p->id_pembelian) ?>','_blank')"
                                            class="btn btn-info btn-sm btn-circle shadow-sm">
                                            <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach ?>
                        </tbody>
                </table>  
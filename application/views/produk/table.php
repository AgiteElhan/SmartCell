<table class="table table-bordered table-hover" id="dataTable">
                    <thead class="bg-gradient-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Merek / Tipe</th>
                            <th>Stok</th>
                            <th>Harga Jual</th>
                            <th>Garansi</th>
                            <th>Gambar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($record)): ?>
                            <?php $no = 1; foreach ($record as $r): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong><?= $r->kode_produk ?></strong></td>
                                <td><?= $r->nama_produk ?></td>
                                <td><?= $r->nama_kategori ?? '-' ?></td>
                                <td><?= $r->merek ?> / <?= $r->tipe ?></td>
                                <td>
                                    <span class="badge badge-<?= $r->stok > 0 ? 'success' : 'danger' ?>">
                                        <?= $r->stok ?>
                                    </span>
                                </td>
                                <td>Rp <?= number_format($r->harga_jual,0,',','.') ?></td>
                                <td><?= $r->garansi_toko ?> / <?= $r->garansi_resmi ?></td>
                                <td>
                                    <?php if ($r->gambar_produk): ?>
                                        <img src="<?= base_url('assets/images/produk/'.$r->gambar_produk) ?>" width="60" class="img-thumbnail">
                                    <?php else: ?>
                                        <span class="text-muted">No Image</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= anchor('produk/edit/'.$r->id_produk,'<i class="fa fa-edit"></i>',['class'=>'btn btn-sm btn-warning']) ?>
                                    <a href="#" 
                                        class="btn btn-sm btn-danger btn-delete-produk"
                                        data-url="<?= base_url('produk/delete/'.$r->id_produk); ?>">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted">
                                    <?php if ($this->input->get('keyword')): ?>
                                        🔍 <strong>Pencarian tidak ada</strong>
                                    <?php else: ?>
                                        📦 <strong>Data produk masih kosong</strong>
                                    <?php endif; ?>
                                </td>
                            </tr>

                        <?php endif; ?>
                    </tbody>
                </table>
<table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-gradient-primary text-white">
                        <tr>
                            <th width="5%">No</th>
                            <th>Tanggal Claim Garansi</th>
                            <th>Nomor Nota</th>
                            <th>Nama Produk</th>
                            <th>Nama Customer</th>
                            <th>Keluhan</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th>Ganti Unit/Tidak</th>
                            <th><i class="fas fa-solid fa-cog"></i></th>
                        </tr>
                    </thead>
                    <tbody>
                            <?php $no = 1; foreach ($record as $r): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><?= !empty($r->tanggal_claim) ? date('d-m-Y', strtotime($r->tanggal_claim)) : '-' ?></td>
                                    <td><?= !empty($r->no_nota) ? ucwords($r->no_nota) : '-' ?></td>
                                    <td><?= !empty($r->nama_produk) ? ucwords($r->nama_produk) : '-' ?></td>
                                    <td><?= !empty($r->nama_customer) ? ucwords($r->nama_customer) : '-' ?></td>
                                    <td><?= !empty($r->keluhan) ? $r->keluhan : '-' ?></td>
                                    <td><?= !empty($r->keterangan) ? $r->keterangan : '-' ?></td>
                                    <td>
                                        <span class="badge badge-<?= 
                                            ($r->status == 'Pending') ? 'warning' : 
                                            (($r->status == 'Selesai') ? 'success' : 'info') 
                                        ?>">
                                            <?= !empty($r->status) ? $r->status : '-' ?>
                                        </span>
                                    </td>
                                    <td><?= isset($r->ganti_unit) ? ($r->ganti_unit == 1 ? 'Ya' : 'Tidak') : '-' ?></td>
                                    <td class="text-center">
                                        <?= anchor(
                                            'claim/update/' . $r->id_claim,
                                            '<i class="fa-solid fa-pen-to-square"></i>',
                                            [
                                                'class' => 'btn btn-sm btn-warning',
                                                'title' => 'Edit'
                                            ]
                                        ); ?>
                                        <a href="<?= base_url('claim/detail/'.$r->id_claim); ?>"
                                            class="btn btn-info btn-sm btn-circle shadow-sm"
                                            title="Lihat Detail Claim">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                           
                    </tbody>
                </table>
<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead class="bg-gradient-primary text-white">
                                        <tr>
                                            <th>No</th>
                                            <th>Metode Pembayaran</th>
                                            <th><i class="fas fa-cog"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($record)): ?>

                                        <?php 
                                        $no = 1;
                                        foreach ($record as $r) { ?>
                                            <tr class="gradeU">
                                                <td><?php echo $no ?></td>
                                                <td><?php echo $r->metode_pembayaran ?></td>
                                                <td class="center">
                                                    <?php echo anchor(
                                                        'pembayaran/edit/'.$r->id_pembayaran,
                                                        '<i class="fa-solid fa-pen-to-square"></i>',
                                                        [
                                                            'class' => 'btn btn-sm btn-warning text-white',
                                                            'title' => 'Edit Data'
                                                        ]
                                                    ); ?>

                                                    <a href="#" 
                                                        class="btn btn-sm btn-danger btn-delete-pembayaran"
                                                        data-url="<?= base_url('pembayaran/delete/'.$r->id_pembayaran); ?>">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php 
                                            $no++;
                                        } ?>
                                            <!-- <tr>
                                                <td colspan="9" class="text-center text-muted">Belum ada data metode pembayaran</td>
                                            </tr> -->
                                        <?php endif; ?>
                                    </tbody>

                                </table>
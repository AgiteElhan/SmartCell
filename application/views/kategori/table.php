<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead class="bg-gradient-primary text-white">
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Kategori</th>
                                            <th><i class="fas fa-cog"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $no = 1;
                                        foreach ($record as $r) { ?>
                                            <tr class="gradeU">
                                                <td><?php echo $no ?></td>
                                                <td><?php echo $r->nama_kategori ?></td>
                                                <td class="center">
                                                    <?php echo anchor(
                                                        'kategori/edit/'.$r->kategori_id,
                                                        '<i class="fa-solid fa-pen-to-square"></i>',
                                                        [
                                                            'class' => 'btn btn-sm btn-warning text-white',
                                                            'title' => 'Edit Data'
                                                        ]
                                                    ); ?>

                                                    <a href="#" 
                                                        class="btn btn-sm btn-danger btn-delete-kategori"
                                                        data-url="<?= base_url('kategori/delete/'.$r->kategori_id); ?>">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php 
                                            $no++;
                                        } ?>
                                        <?php if (!empty($record)): ?>
                                            <tr>
                                                <td colspan="9" class="text-center text-muted">Belum ada data kategori</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>

                                </table>
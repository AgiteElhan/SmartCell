<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead class="bg-gradient-primary text-white">
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Supplier</th>
                                            <th>Nomor Handphone</th>
                                            <th>Email</th>
                                            <th>Alamat</th>
                                            <th>Keterangan</th>
                                            <th><i class="fas fa-cog"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $no = 1;
                                        foreach ($record as $r) { ?>
                                            <tr class="gradeU">
                                                <td><?php echo $no ?></td>
                                                <td><?php echo $r->nama_supplier ?></td>
                                                <td><?php echo $r->no_hp ?></td>
                                                <td><?php echo $r->email ?></td>
                                                <td><?php echo $r->alamat ?></td>
                                                <td><?php echo $r->keterangan ?></td>
                                                <td class="center">
                                                    <?php echo anchor(
                                                        'supplier/edit/'.$r->id_supplier,
                                                        '<i class="fa-solid fa-pen-to-square"></i>',
                                                        [
                                                            'class' => 'btn btn-sm btn-warning text-white',
                                                            'title' => 'Edit Data'
                                                        ]
                                                    ); ?>

                                                    <a href="#" 
                                                        class="btn btn-sm btn-danger btn-delete-supplier"
                                                        data-url="<?= base_url('supplier/delete/'.$r->id_supplier); ?>">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php 
                                            $no++;
                                        } ?>
                                    </tbody>

                                </table>
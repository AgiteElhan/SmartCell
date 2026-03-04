<table class="table table-hover table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-gradient-primary text-white">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th width="30%">Nama Lengkap</th>
                            <th width="20%">Username</th>
                            <th width="25%">Login Terakhir</th>
                            <th class="text-center" width="20%">
                                <i class="fas fa-cog"></i> Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach ($record as $r) { ?>
                            <tr>
                                <td class="text-center font-weight-bold"><?php echo $no ?></td>
                                <td>
                                    <i class="fa-solid fa-user-circle text-primary mr-2"></i>
                                    <?php echo $r->nama_lengkap ?>
                                </td>
                                <td>
                                    <span class="badge badge-info badge-pill">
                                        <?php echo $r->username ?>
                                    </span>
                                </td>
                                <td>
                                    <i class="fa-solid fa-clock text-muted mr-2"></i>
                                    <small><?php echo $r->last_login ?></small>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <?php echo anchor(
                                            'operator/edit/'.$r->operator_id,
                                            '<i class="fa-solid fa-pen-to-square"></i>',
                                            [
                                                'class' => 'btn btn-sm btn-warning text-white',
                                                'title' => 'Edit Data',
                                                'data-toggle' => 'tooltip'
                                            ]
                                        ); ?>

                                         <a href="#" 
                                            class="btn btn-sm btn-danger btn-delete-operator"
                                            data-url="<?= base_url('operator/delete/'.$r->operator_id); ?>">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php 
                            $no++;
                        } ?>
                    </tbody>
                </table>
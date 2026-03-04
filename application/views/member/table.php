<table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-gradient-primary text-white">
                        <tr>
                            <th width="5%">No</th>
                            <th>Kode Member</th>
                            <th>Nama Member</th>
                            <th>Jenis Kelamin</th>
                            <th>No. HP</th>
                            <th>Alamat</th>
                            <th>Level</th>
                            <th>Tanggal Daftar</th>
                            <th><i class="fas fa-solid fa-cog"></i></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($record)): ?>

                            <?php $no = 1; ?>
                            <?php foreach ($record as $r): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td>
                                        <strong><?= $r->kode_member; ?></strong>
                                    </td>
                                    <td><?= ucwords($r->nama_member); ?></td>
                                    <td>
                                        <?= ($r->jenis_kelamin == 'L') ? 'Laki-Laki' : 'Perempuan'; ?>
                                    </td>
                                    <td><?= $r->no_hp; ?></td>
                                    <td><?= $r->alamat; ?></td>
                                    <td>
                                        <span class="badge badge-info">
                                            <?= $r->level_member; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= date('d-m-Y', strtotime($r->tanggal_daftar)); ?>
                                    </td>
                                    <td class="text-center">
                                        <?= anchor(
                                            'member/edit/' . $r->id_member,
                                            '<i class="fa-solid fa-pen-to-square"></i>',
                                            [
                                                'class' => 'btn btn-sm btn-warning',
                                                'title' => 'Edit'
                                            ]
                                        ); ?>

                                        <a href="#" 
                                            class="btn btn-sm btn-danger btn-delete-member"
                                            data-url="<?= base_url('member/delete/'.$r->id_member); ?>">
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
                                        <strong>Belum ada data member</strong>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>

                </table>
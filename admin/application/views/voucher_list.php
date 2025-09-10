<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">🎟️ Manajemen Voucher</h3>
        <a href="<?php echo base_url('voucher/tambah') ?>" class="btn btn-success">
            <i class="fas fa-plus-circle"></i> Tambah Voucher
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-striped table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>Kode Voucher</th>
                    <th>Potongan</th>
                    <th>Status</th>
                    <th width="160" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($voucher as $row): ?>
                    <tr>
                        <td><strong><?php echo $row['kode_voucher'] ?></strong></td>
                        <td>Rp <?php echo number_format($row['potongan'], 0, ',', '.') ?></td>
                        <td>
    <?php if ($row['aktif']): ?>
        <span class="text-success">Aktif</span>
    <?php else: ?>
        <span class="text-danger">Nonaktif</span>
    <?php endif; ?>
</td>

                        <td class="text-center">
                            <a href="<?php echo base_url('voucher/ubah/'.$row['id_voucher']) ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="<?php echo base_url('voucher/hapus/'.$row['id_voucher']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus voucher ini?')">
                                <i class="fas fa-trash-alt"></i> Hapus
                            </a>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>

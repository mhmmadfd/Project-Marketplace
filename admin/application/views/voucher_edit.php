<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary">✏️ Edit Voucher</h3>
        <a href="<?php echo base_url('voucher') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow rounded-4">
        <div class="card-body p-4">
            <form method="post" action="<?php echo base_url('voucher/ubah/' . $voucher['id_voucher']) ?>">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kode Voucher</label>
                    <input type="text" name="kode_voucher" class="form-control rounded-3 shadow-sm" 
                        value="<?php echo $voucher['kode_voucher'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Potongan (Rp)</label>
                    <input type="number" name="potongan" class="form-control rounded-3 shadow-sm" 
                        value="<?php echo $voucher['potongan'] ?>" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="aktif" class="form-select rounded-3 shadow-sm">
                        <option value="1" <?php if ($voucher['aktif'] == 1) echo 'selected'; ?>>Aktif</option>
                        <option value="0" <?php if ($voucher['aktif'] == 0) echo 'selected'; ?>>Nonaktif</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>



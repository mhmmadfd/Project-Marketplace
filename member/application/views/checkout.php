<div class="container">
	<h3>Checkout</h3>

	<?php if (isset($voucher_berhasil)): ?>
		<div class="alert alert-success"><?php echo $voucher_berhasil ?></div>
	<?php elseif (isset($voucher_gagal)): ?>
		<div class="alert alert-danger"><?php echo $voucher_gagal ?></div>
	<?php endif ?>

	<table class="table">
		<tbody>
			<?php $total = 0; ?>
			<?php foreach ($keranjang as $key => $per_produk): ?>
				<?php $subtotal = $per_produk['jumlah'] * $per_produk['harga_produk']; ?>
				<?php $total += $subtotal; ?>
				<tr>
					<td>
						<img src="<?php echo $this->config->item("url_produk") . $per_produk["foto_produk"] ?>" width="70"><br>
						<?php echo $per_produk['nama_produk'] ?>
					</td>
					<td><?php echo number_format($per_produk['harga_produk']) ?></td>
					<td><?php echo $per_produk['jumlah'] ?></td>
					<td><?php echo number_format($subtotal) ?></td>
				</tr>
			<?php endforeach ?>
		</tbody>
		<tfoot>
			<tr>
				<th colspan="3">Total</th>
				<th><?php echo number_format($total) ?></th>
			</tr>
			<?php if (!empty($potongan)): ?>
			<tr>
				<th colspan="3">Potongan Voucher</th>
				<th>-<?php echo number_format($potongan) ?></th>
			</tr>
			<tr>
				<th colspan="3">Total Setelah Diskon</th>
				<th><?php echo number_format($total_setelah_diskon) ?></th>
			</tr>
			<?php endif ?>
		</tfoot>
	</table>

	<div class="row">
		<div class="col-md-4">
			<h4>Dikirim oleh</h4>
			<span><?php echo $member_jual["nama_member"] ?></span><br>
			<small><?php echo $member_jual["nama_distrik_member"] ?></small><br>
			<small><?php echo $member_jual["alamat_member"] ?></small>
		</div>

		<div class="col-md-4">
			<h4>Diterima oleh</h4>
			<span><?php echo $member_beli["nama_member"] ?></span><br>
			<small><?php echo $member_beli["nama_distrik_member"] ?></small><br>
			<small><?php echo $member_beli["alamat_member"] ?></small><br>
			<small><?php echo $member_beli["wa_member"] ?></small>
		</div>

		<div class="col-md-4">
			<h4>Pengiriman & Voucher</h4>
			<form method="post">
				<!-- Select Ongkir -->
				<select class="form-control mb-3" name="ongkir" required>
					<option value="">Pilih Ongkir</option>
					<?php foreach ($biaya as $key => $value): ?>
						<option value="<?php echo $key ?>">
							<?php echo $value['name'] ?> - <?php echo $value['service'] ?> - 
							<?php echo $value['description'] ?> - Rp <?php echo number_format($value['cost']) ?> - Estimasi <?php echo $value['etd'] ?> hari
						</option>
					<?php endforeach ?>
				</select>
				<div class="text-danger"><?php echo form_error("ongkir") ?></div>

				<!-- Select Voucher -->
				<select class="form-control mb-3" name="id_voucher">
					<option value="">Pilih Voucher</option>
					<?php foreach ($voucher_list as $v): ?>
						<option value="<?php echo $v['id_voucher'] ?>" 
							<?php if (isset($voucher_terpakai) && $voucher_terpakai['id_voucher'] == $v['id_voucher']) echo 'selected'; ?>>
							<?php echo $v['kode_voucher'] ?> - Diskon Rp <?php echo number_format($v['potongan']) ?>
						</option>
					<?php endforeach ?>
				</select>
				<div class="text-muted">* Pilih jika punya voucher aktif</div>

				<!-- Tombol Checkout -->
				<button class="btn btn-primary mt-3">Checkout</button>
			</form>
		</div>
	</div>
</div>

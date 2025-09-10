<div class="container">
	<h5>Tambah Produk Terlaris</h5>

	<form method="post" enctype="multipart/form-data">
		<div class="mb-3">
			<label>nama produk</label>
			<input type="text" name="judul_artikel" class="form-control" value="<?php echo set_value("judul_artikel") ?>">
			<span class="small text-danger">
				<?php echo form_error("judul_artikel") ?>
			</span>
		</div>
		<div class="mb-3">
			<label>isi produk</label>
			<textarea class="form-control" id="editorku" name="isi_artikel"><?php echo set_value("isi_artikel") ?></textarea>
			<span class="small text-danger">
				<?php echo form_error("isi_artikel") ?>
			</span>
		</div>
		<div class="mb-3">
			<label>Foto produk</label>
			<input type="file" name="foto_artikel" class="form-control">
		</div>
		<button type="submit" class="btn btn-dark">Simpan</button>
	</form>
</div>
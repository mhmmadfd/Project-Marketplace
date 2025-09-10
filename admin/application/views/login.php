<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Marketplace</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
      /* Gradasi berjalan */
      body {
        margin: 0;
        height: 100vh;
        overflow: hidden;
        background: linear-gradient(-45deg, #0f2027, #203a43, #2c5364, #0f2027);
        background-size: 400% 400%;
        animation: gradientBG 12s ease infinite;
      }

      @keyframes gradientBG {
        0% {
          background-position: 0% 50%;
        }
        50% {
          background-position: 100% 50%;
        }
        100% {
          background-position: 0% 50%;
        }
      }

      /* Form transparan modern */
      .form-container {
        background-color: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(8px);
        border-radius: 10px;
        color: white;
      }

      label {
        color: white;
      }
    </style>
  </head>

  <body>
    <div class="container mt-5">
      <div class="row">
        <div class="col-md-4 mt-5 offset-md-4 shadow p-5 form-container">
          <form method="post">
            <div class="mb-3">
              <label>Username</label>
              <input type="text" name="username" class="form-control" value="<?php echo set_value('username') ?>">
              <div class="text-danger small">
                <?php echo form_error('username') ?>
              </div>
            </div>
            <div class="mb-3">
              <label>Password</label>
              <input type="text" name="password" class="form-control" value="<?php echo set_value('password') ?>">
              <div class="text-danger small">
                <?php echo form_error('password') ?>
              </div>
            </div>
            <button class="btn btn-warning w-100">Login</button>
          </form>
        </div>
      </div>
    </div>

    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <?php if ($this->session->flashdata('pesan_sukses')): ?>
      <script>
        swal("Sukses!", "<?php echo $this->session->flashdata('pesan_sukses'); ?>", "success");
      </script>
    <?php endif ?>

    <?php if ($this->session->flashdata('pesan_gagal')): ?>
      <script>
        swal("Gagal!", "<?php echo $this->session->flashdata('pesan_gagal'); ?>", "error");
      </script>
    <?php endif ?>
  </body>
</html>

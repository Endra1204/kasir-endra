<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #0062E6, #33AEFF);
    }
    .btn-login {
      font-size: 0.9rem;
      letter-spacing: 0.05rem;
      padding: 0.75rem 1rem;
    }
    .btn-google {
      color: white !important;
      background-color: #ea4335;
    }
    .btn-facebook {
      color: white !important;
      background-color: #3b5998;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="row">
      <div class="col-sm-9 col-md-7 col-lg-5 mx-auto">
        <div class="card border-0 shadow rounded-3 my-5">
          <div class="card-body p-4 p-sm-5">
            <h5 class="card-title text-center mb-5 fw-light fs-5">Halaman Login</h5>
            <?php if ($this->session->flashdata('pesan')): ?>
              <div class="alert alert-danger">
                <?= $this->session->flashdata('pesan'); ?>
              </div>
            <?php endif; ?>
            <form id="formlogin" action="<?= base_url('halaman/proseslogin'); ?>" method="post">
              <div class="form-floating mb-3">
                <input type="text" class="form-control" id="username" name="username" placeholder="name@example.com">
                <label>Username</label>
              </div>
              <div class="form-floating mb-3">
                <input type="password" class="form-control" id="password" name="password" placeholder="Password">
                <label>Password</label>
              </div>
              <div class="d-grid">
                <button class="btn btn-primary btn-login text-uppercase fw-bold" type="submit">Sign in</button>
              </div>
              <div class="d-grid mt-3">
                <p>Aplikasi Kasir berbasis Web</p>
              </div>
              <hr class="my-4">
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script>
    $(document).ready(function() {
      $('#formlogin').on('submit', function(event) {
        var username = $('#username').val().trim();
        var password = $('#password').val().trim();
        if (!username) {
          alert("Username masih kosong");
          $('#username').focus();
          event.preventDefault();
        } else if (!password) {
          alert("Password masih kosong");
          $('#password').focus();
          event.preventDefault();
        }
      });
    });
  </script>
</body>
</html>

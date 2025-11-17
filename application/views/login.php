<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Admiro Template</title>
  <!-- Favicon -->
  <link rel="icon" href="<?= base_url('assets/images/favicon.png') ?>" type="image/x-icon">
  <link rel="shortcut icon" href="<?= base_url('assets/images/favicon.png') ?>" type="image/x-icon">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <!-- Stylesheets -->
  <link rel="stylesheet" href="assets/css/vendors/flag-icon.css">
  <link rel="stylesheet" href="assets/css/iconly-icon.css">
  <link rel="stylesheet" href="assets/css/fontawesome-min.css">
  <link rel="stylesheet" href="assets/css/color-1.css" id="color">
  <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
</head>
<body>

<!-- Loader -->
<div class="loader-wrapper">
  <div class="loader"><span></span><span></span><span></span><span></span><span></span></div>
</div>

<!-- Login Form -->
<div class="container-fluid p-0">
  <div class="row m-0">
    <div class="col-12 p-0">
      <div class="login-card login-light">
        <div>
          <div class="text-center">
            <a class="logo" href="#">
              <img class="img-fluid for-light m-auto" src="assets/images/logo/logo1.png" alt="logo">
             
            </a>
          </div>
          <div class="login-main">
            <div class="text-center mb-3">
                <img src="<?= base_url(); ?>images/image.png" alt="logo" style="height: 40px;" />
            </div>
            <form class="theme-form" method="post">
                <h2 class="text-center">Sign in to your account</h2>
                <p class="text-center">Enter your username and password</p>

                <?php $reset = $this->session->flashdata('reset_username'); ?>
                  <div class="form-group">
                    <label class="col-form-label">Username</label>
                    <input class="form-control" type="text" name="username" placeholder="Enter username"
                      value="<?= $reset ? '' : set_value('username') ?>" required>
                  </div>

              <div class="form-group">
                <label class="col-form-label">Password</label>
                <div class="form-input position-relative">
                  <input id="login-password" class="form-control" type="password" name="password" placeholder="Enter Password" required>
                  <div class="show-hide" id="toggle-password">
                    <span class="show"></span>
                  </div>
                </div>
              </div>

             <!-- <div class="form-group mb-0 checkbox-checked">
                <div class="form-check checkbox-solid-info">
                  <input class="form-check-input" id="remember" type="checkbox">
                  <label class="form-check-label" for="remember">Remember password</label>
                </div>-->
                <div class="text-end mt-3">
                  <button class="btn btn-primary w-100" type="submit">Sign in</button>
                  <p class="mt-4 mb-0 text-center">© <?= date('Y') ?> All rights reserved</p>
                </div>
              </div>
            </form>
          </div>  
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card-body position-relative common-flex">
    <div class="toast-container position-fixed top-0 end-0 p-3 toast-index toast-rtl">
        <div class="toast hide toast fade" id="liveToast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header"><i class="toast-icons toast-primary" data-feather="bell"></i><strong
                    class="me-auto">Success</strong><small class="text-success">just now</small>
                <button class="btn-close" type="button" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div id="texts" class="toast-body toast-dark"></div>
        </div>
    </div>
    <div class="toast-container position-fixed top-0 end-0 p-3 toast-index toast-rtl">
        <div class="toast hide toast fade" id="liveToastf" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header toast-dark"><i class="toast-icons toast-danger" data-feather="bell"></i><strong
                    class="me-auto">Failed</strong><small class="text-danger">just now</small>
                <button class="btn-close" type="button" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body toast-light" id="textf"></div>
        </div>
    </div>  


<script>  
  document.addEventListener("DOMContentLoaded", function () {
    const toggle = document.getElementById("toggle-password");
    const input = document.getElementById("login-password");

    toggle.addEventListener("click", function () {
      const isPassword = input.getAttribute("type") === "password";
      input.setAttribute("type", isPassword ? "text" : "password");

      toggle.classList.toggle("active"); 
    });
  });
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    <?php if ($this->session->flashdata('msg')): ?>
        const toastLive = document.getElementById('liveToast');
        if (toastLive) {
            document.getElementById('texts').innerHTML = <?= json_encode($this->session->flashdata('msg')) ?>;
            const toast = new bootstrap.Toast(toastLive);
            toast.show();
        }
    <?php elseif ($this->session->flashdata('failed')): ?>
        const toastLive = document.getElementById('liveToastf');
        if (toastLive) {
            document.getElementById('textf').innerHTML = <?= json_encode($this->session->flashdata('failed')) ?>;
            const toast = new bootstrap.Toast(toastLive);
            toast.show();
        }
    <?php endif; ?>
});

  document.addEventListener('DOMContentLoaded', function () {
  
    const passwordInput = document.querySelector('input[name="password"]');
    if (passwordInput) passwordInput.value = '';

    <?php if ($this->session->flashdata('failed')): ?>
      const usernameInput = document.querySelector('input[name="username"]');
      if (usernameInput) usernameInput.focus();
    <?php endif; ?>
  });
</script>

</body>
</html>

<?php $this->load->view("footer") ?>

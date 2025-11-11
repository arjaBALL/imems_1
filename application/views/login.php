
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard</title>
<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
  />
  <script>
    const BASE_URL = "<?= base_url() ?>";
  </script>
  <?php
  $cssFile = 'main.css'; 
  $jsFile  = 'main.js'; 
  ?>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script type="module" src="<?= base_url('/assets/js/login.js') ?>"></script>
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body style="background: #00006e; background: linear-gradient(90deg, rgba(0, 0, 110, 1) 12%, rgba(59, 198, 225, 1) 100%);">
<form id="loginForm" class="container vh-100 d-flex justify-content-center align-items-center">
  <div class="row w-50 border rounded shadow overflow-hidden">
    
    <!-- Left column (Logo) -->
    <div class="col-md-5 bg-primary d-flex flex-column justify-content-center align-items-center text-white p-4">
      <img src="<?= base_url('public/logo.png') ?>" class="rounded-circle mb-3" style="width:150px" alt="Logo">
      <h4 class="fw-bold mb-0">IMEMS</h4>
      <small>Integrated Monitoring System</small>
    </div>

    <!-- Right column (Form) -->
    <div class="col-md-7 p-4 bg-light">
      <h5 class="fw-bold mb-4 text-primary border-bottom pb-2">Login</h5>

      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" placeholder="Enter username" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-primary">Login</button>
      </div>
    </div>
  </div>
</form>

</body>
</html>

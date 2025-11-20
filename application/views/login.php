<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>
  <link rel="icon" type="image/png" href="<?= base_url('public/logo.png') ?>">

  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
  />
  <script>
    const BASE_URL = "<?= base_url() ?>";
  </script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script type="module" src="<?= base_url('/assets/js/login.js') ?>"></script>
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body style="background: linear-gradient(90deg, rgba(0, 0, 110, 1) 12%, rgba(59, 198, 225, 1) 100%);">

<form id="loginForm" class="container vh-100 d-flex justify-content-center align-items-center">
  <div class="row w-50 border rounded shadow overflow-hidden">
    
    <!-- Left column (Logo & Info) -->
    <div class="col-md-5 bg-primary d-flex flex-column align-items-center text-white p-4  shadow">
      <img src="<?= base_url('public/logo.png') ?>" class="rounded-circle mb-4" style="width:100px;" alt="Logo">
      
      <div class="d-flex flex-column align-items-start w-75">
        <p class="fs-4 mb-2 d-flex align-items-center">
          <span class="d-inline-flex justify-content-center align-items-center fw-bold rounded-circle me-2" 
                style="width:2rem; height:2rem; font-size:1.2rem; background-color:#FFD700; color:#0d6efd;">R</span>
          <span class="fs-5">EGIONAL</span>
        </p>
        <p class="fs-4 mb-2 d-flex align-items-center">
          <span class="d-inline-flex justify-content-center align-items-center fw-bold rounded-circle me-2" 
                style="width:2rem; height:2rem; font-size:1.2rem; background-color:#FF7F50; color:white;">F</span>
          <span class="fs-5">ISHERIES</span>
        </p>
        <p class="fs-4 mb-2 d-flex align-items-center">
          <span class="d-inline-flex justify-content-center align-items-center fw-bold rounded-circle me-2" 
                style="width:2rem; height:2rem; font-size:1.2rem; background-color:#40E0D0; color:#0d6efd;">M</span>
          <span class="fs-5">ONITORING</span>
        </p>
        <p class="fs-4 mb-3 d-flex align-items-center">
          <span class="d-inline-flex justify-content-center align-items-center fw-bold rounded-circle me-2" 
                style="width:2rem; height:2rem; font-size:1.2rem; background-color:#FF69B4; color:white;">C</span>
          <span class="fs-5">ENTER</span>
        </p>
      </div>

      <span class="p-1 border text-center rounded stamp">
        <small class="d-block" style="font-size:13px;">IMEMS PROJECT</small>
        <small class="d-block" style="font-size:13px;">VMS Operators Reporting System</small>
      </span>
    </div>

    <!-- Right column (Form) -->
    <div class="col-md-7 p-4 bg-light">
      <h5 class="fw-bold mb-4 text-primary border-bottom pb-2">Login</h5>

      <!-- Username -->
      <div class="mb-3">
        <label class="form-label"><i class="fa-solid fa-user"></i> Username</label>
        <input type="text" name="username" class="form-control" placeholder="Enter username" required>
      </div>

      <!-- Password with eye icon -->
      <div class="mb-3">
        <label class="form-label"><i class="fa-solid fa-user-lock"></i> Password</label>
        <div class="input-group">
          <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
          <span class="input-group-text" style="cursor: pointer;">
            <i id="togglePassword" class="fa-solid fa-eye"></i>
          </span>
        </div>
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-primary">Login</button>
      </div>
    </div>
  </div>
</form>

</body>
</html>

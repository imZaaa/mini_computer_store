<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('<?= base_url('assets/css.jpg'); ?>');
            background-size: cover; /* Agar gambar mengisi seluruh area */
            background-position: center; /* Agar gambar terpusat */
            background-repeat: no-repeat;
            font-family: 'Arial', sans-serif;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            background-color: rgba(28, 28, 28, 0.7); /* Background semi-transparan */
            backdrop-filter: blur(10px); /* Efek blur pada latar belakang */
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
            padding: 2rem;
            width: 100%;
            max-width: 400px;
        }

        .card h2 {
            font-weight: bold;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: #fff;
            border-radius: 10px;
        }

        .form-control:focus {
            box-shadow: 0 0 10px #dc3545;
            outline: none;
        }

        .btn {
            background: linear-gradient(135deg, #dc3545, #ff6347);
            border: none;
            padding: 10px;
            font-size: 1rem;
            transition: transform 0.2s, box-shadow 0.2s;
            border-radius: 10px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(220, 53, 69, 0.5);
        }

        .btn:active {
            transform: translateY(0);
            box-shadow: 0 4px 8px rgba(220, 53, 69, 0.5);
        }

        a.text-light:hover {
            color: #ff6347;
            text-decoration: underline;
        }

        .modal-content {
            border-radius: 15px;
        }

        .modal-content .form-control {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }

        .modal-content .btn {
            border-radius: 10px;
        }
    </style>
</head>
<body>

<?php if ($this->session->flashdata('message')): ?>
    <?= $this->session->flashdata('message'); ?>
<?php endif; ?>

<div class="container">
    <div class="card">
        <h2 class="text-center text-light mb-4">Login</h2>
        <form method="post" action="<?= site_url('Masuk/proses_login') ?>">
            <div class="mb-3">
                <label for="username" class="form-label text-light">Username</label>
                <input type="text" class="form-control" name="username" id="username" placeholder="Enter username">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label text-light">Password</label>
                <input type="password" class="form-control" name="password" id="password" placeholder="Enter password">
            </div>
            <input type="submit" value="Login" class="btn w-100">
        </form>
        <div class="mt-3 text-center">
            <a href="#" class="text-light" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">Forgot password?</a>
        </div>
        <!-- Button trigger modal -->
<!-- <button type="button" class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#exampleModal">
  Click
</button> -->
    </div>
</div>


<!-- Modal Forgot Password -->
<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-light">
            <div class="modal-header">
                <h5 class="modal-title" id="forgotPasswordModalLabel">Forgot Password</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="post" action="<?= site_url('Masuk/forgot_password') ?>">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email" required>
                    </div>
                    <input type="submit" value="Submit" class="btn w-100">
                </form>
            </div>
        </div>
    </div>
</div>

<!-- <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Akun</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Username: Rheza <br>
        Password: 123
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div> -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

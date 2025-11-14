<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Not So Fresh 🍎</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600&family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #8be0ff, #a8ffae);
      color: #2c2c2c;
      min-height: 100vh;
      margin: 0;
      padding: 0;
    }

    .navbar {
      background: linear-gradient(90deg, #ff5f6d, #ffc371);
      box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }

    .navbar-brand {
      font-family: 'Baloo 2', cursive;
      font-size: 1.6rem;
      color: #fff !important;
      text-shadow: 2px 2px #ffb347;
    }

    h2.page-title {
      font-family: 'Baloo 2', cursive;
      color: #fff;
      text-align: center;
      text-shadow: 2px 3px rgba(0,0,0,0.2);
      background: linear-gradient(90deg, #ff5f6d, #ffc371);
      padding: 15px;
      border-radius: 12px;
      margin-bottom: 30px;
    }

    .container-box {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .btn-primary {
      background-color: #ff5f6d;
      border: none;
    }

    .btn-primary:hover {
      background-color: #ff2e4d;
    }

    .alert-success {
      background: #c3ffb6;
      border: 2px solid #5cd65c;
      color: #155724;
      font-weight: 600;
      border-radius: 10px;
      box-shadow: 0 3px 6px rgba(0,0,0,0.15);
    }

    footer {
      text-align: center;
      padding: 15px;
      color: #fff;
      margin-top: 40px;
      font-size: 0.9rem;
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="#">🍏 Not So Fresh</a>
    </div>
  </nav>

  <div class="container mt-5">
    <h2 class="page-title">CRUD Menu Makanan</h2>

    <div class="container-box">
      @if(session('success'))
        <div id="alertMessage" class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('success') }}
        </div>

        <script>
          // Setelah 3 detik, sembunyikan alert
          setTimeout(() => {
            const alertBox = document.getElementById('alertMessage');
            if (alertBox) {
              alertBox.classList.remove('show');
              alertBox.classList.add('fade');
              setTimeout(() => alertBox.remove(), 500);
            }
          }, 3000);
        </script>
      @endif

      @yield('content')
    </div>
  </div>

  <footer>
    <p>© 2025 Not So Fresh 🍎 | Handmade with ❤️</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
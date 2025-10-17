<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>UTS Pemrograman Web II</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


  <style>
    * {
      font-family: "Poppins", sans-serif;
    }

    body {
      background-color: #f5f7fa;
      color: #2c2c2c;
    }

    html, body {
      height: 100%;
      margin: 0;
      display: flex;
      flex-direction: column;
    }

    main {
      flex: 1 0 auto;
    }

    /* ==== Navbar minimal elegan ==== */
    nav {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      box-shadow: 0 1px 6px rgba(0, 0, 0, 0.05);
    }

    nav .navbar-brand {
      font-weight: 600;
      color: #1e88e5 !important;
    }

    nav .nav-link {
      color: #333 !important;
      font-weight: 500;
      margin-left: 15px;
      transition: 0.2s;
    }

    nav .nav-link:hover {
      color: #1e88e5 !important;
    }

    /* ==== Card modern tanpa gradient ==== */
    .card {
      border: none;
      border-radius: 12px;
      background-color: #fff;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
      transition: 0.25s ease;
    }

    .card:hover {
      transform: translateY(-3px);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    /* ==== Button clean ==== */
    .btn {
      border-radius: 8px;
      font-weight: 500;
    }

    .btn-primary {
      background-color: #1e88e5;
      border: none;
    }

    .btn-primary:hover {
      background-color: #1565c0;
    }

    .btn-success {
      background-color: #43a047;
      border: none;
    }

    .btn-success:hover {
      background-color: #388e3c;
    }

    .btn-secondary {
      background-color: #9e9e9e;
      border: none;
    }

    /* ==== Table ==== */
    table {
      background-color: #fff;
      border-radius: 8px;
      overflow: hidden;
    }

    th {
      background-color: #1e88e5;
      color: #fff;
    }

    td, th {
      vertical-align: middle !important;
    }

    /* ==== Footer ==== */
    footer {
      background-color: #fff;
      color: #555;
      text-align: center;
      padding: 16px 0;
      margin-top: 60px;
      box-shadow: 0 -1px 6px rgba(0, 0, 0, 0.05);
      flex-shrink: 0;
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
      <a class="navbar-brand" href="index.php">UTS Web II</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="index.php?page=mahasiswa">Mahasiswa</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?page=jurusan">Jurusan</a></li>
        </ul>
      </div>
    </div>
  </nav>

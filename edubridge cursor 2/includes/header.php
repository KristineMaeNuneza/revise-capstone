<?php
// header.php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduBridge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        :root {
            --primary: #8E7DBE;
            --secondary: #8F87F1;
            --accent: #C68EFD;
            --light: #E9A5F1;
            --pink: #FED2E2;
        }
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            font-family: 'Comic Sans MS', cursive, sans-serif;
            display: flex;
            flex-direction: column;
        }
        .main-content {
            flex: 1;
        }
        .navbar {
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%) !important;
            box-shadow: 0 4px 15px rgba(142, 125, 190, 0.3);
        }
        .navbar-brand {
            color: white !important;
            font-weight: bold;
            font-size: 1.5rem;
        }
        .btn-primary {
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            border: none;
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(142, 125, 190, 0.3);
            color: white;
        }
        .btn-primary:hover {
            background: linear-gradient(45deg, var(--secondary), var(--accent));
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(142, 125, 190, 0.4);
            color: white;
        }
        .btn-outline-primary {
            border: 2px solid var(--primary);
            color: var(--primary);
            border-radius: 25px;
            padding: 8px 20px;
            font-weight: bold;
        }
        .btn-outline-primary:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }
        .card {
            border-radius: 20px;
            border: none;
            box-shadow: 0 8px 25px rgba(142, 125, 190, 0.15);
            background: white;
        }
        .card-header {
            background: linear-gradient(45deg, var(--light), var(--pink));
            border-radius: 20px 20px 0 0 !important;
            color: white;
            font-weight: bold;
        }
        .table {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(142, 125, 190, 0.1);
            background: white;
        }
        .table thead th {
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            color: white;
            border: none;
        }
        .dropdown-menu {
            border-radius: 15px;
            border: none;
            box-shadow: 0 8px 25px rgba(142, 125, 190, 0.2);
            background: white;
        }
        .dropdown-item:hover {
            background: linear-gradient(45deg, var(--light), var(--pink));
            color: white;
        }
        h1, h2, h3 {
            color: var(--primary);
            font-weight: bold;
        }
        .alert {
            border-radius: 15px;
            border: none;
        }
        .form-control, .form-select {
            border-radius: 15px;
            border: 2px solid #e9ecef;
            background: white;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 0.2rem rgba(198, 142, 253, 0.25);
            background: white;
        }
        .btn-outline-light {
            border: 2px solid white;
            color: white;
            border-radius: 25px;
            padding: 8px 20px;
            font-weight: bold;
        }
        .btn-outline-light:hover {
            background: white;
            color: var(--primary);
        }
        .back-btn {
            background: linear-gradient(45deg, var(--light), var(--pink));
            border: none;
            border-radius: 25px;
            padding: 8px 20px;
            color: white;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
        }
        .back-btn:hover {
            background: linear-gradient(45deg, var(--pink), var(--light));
            color: white;
            transform: translateY(-2px);
            text-decoration: none;
        }
        .sidebar {
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(142, 125, 190, 0.15);
            padding: 20px;
            height: fit-content;
        }
        .progress {
            height: 20px;
            border-radius: 10px;
            background: #e9ecef;
        }
        .progress-bar {
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            border-radius: 10px;
        }
        .badge-item {
            background: linear-gradient(45deg, var(--light), var(--pink));
            color: white;
            border-radius: 15px;
            padding: 10px;
            margin: 5px 0;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?php 
        if (isset($_SESSION['user_id'])) {
            if ($_SESSION['role'] === 'admin') echo '/admin/dashboard.php';
            elseif ($_SESSION['role'] === 'teacher') echo '/teacher/dashboard.php';
            else echo '/student/dashboard.php';
        } else {
            echo '/index.php';
        }
    ?>">🎓 EduBridge</a>
    <div class="d-flex ms-auto">
      <?php if (isset($_SESSION['user_id'])): ?>
        <div class="dropdown">
          <button class="btn btn-outline-light dropdown-toggle" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            👤 Profile
          </button>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
            <li><a class="dropdown-item" href="/profile.php">Edit Profile</a></li>
            <?php if ($_SESSION['role'] !== 'admin'): ?>
              <li><a class="dropdown-item" href="/feedback.php">Submit Feedback</a></li>
            <?php endif; ?>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="/logout.php">Logout</a></li>
          </ul>
        </div>
      <?php endif; ?>
    </div>
  </div>
</nav>
<div class="main-content">
<div class="container mt-4"> 
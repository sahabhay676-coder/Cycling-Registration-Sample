<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { display: flex; flex-direction: column; min-height: 100vh; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .navbar { flex-shrink: 0; background-color: rgba(0,0,0,0.8) !important; }
        main { flex: 1; }
        .menu-card { transition: transform 0.3s, box-shadow 0.3s; height: 100%; }
        .menu-card:hover { transform: translateY(-8px); box-shadow: 0 15px 40px rgba(0,0,0,0.2) !important; }
        .menu-icon { font-size: 2.5rem; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-5 shadow-lg">
        <div class="container">
            <a class="navbar-brand fw-bold fs-5" href="index.html">Cit-E Cycling</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="register_form.html">Register</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php?logout=1">Logout (<?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?>)</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <div class="container">
            <div class="row mb-5">
                <div class="col-12">
                    <h1 class="text-white text-center fw-bold">Admin Dashboard</h1>
                    <p class="text-white-50 text-center">Welcome, <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Administrator') ?></p>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-md-6 col-lg-6">
                    <a href="view_participants_edit_delete.php" class="text-decoration-none">
                        <div class="card menu-card shadow-lg border-0 bg-white">
                            <div class="card-body text-center p-4">
                                <div class="menu-icon text-primary">
                                    <i class="bi bi-people-fill" style="font-size: 3rem;"></i>
                                </div>
                                <h5 class="card-title fw-bold text-dark">Manage Participants</h5>
                                <p class="card-text text-muted">View, edit, and delete participant records with scores</p>
                                <span class="badge bg-primary">Edit • Delete</span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-lg-6">
                    <a href="search_form.php" class="text-decoration-none">
                        <div class="card menu-card shadow-lg border-0 bg-white">
                            <div class="card-body text-center p-4">
                                <div class="menu-icon text-info">
                                    <i class="bi bi-search" style="font-size: 3rem;"></i>
                                </div>
                                <h5 class="card-title fw-bold text-dark">Search Records</h5>
                                <p class="card-text text-muted">Find participants and clubs, view performance statistics</p>
                                <span class="badge bg-info">Analytics</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card shadow-lg border-0 bg-white">
                        <div class="card-body p-4 text-center">
                            <h5 class="card-title fw-bold text-dark mb-3">Quick Actions</h5>
                            <p class="text-muted mb-3">Additional admin functions</p>
                            <a href="login.php?logout=1" class="btn btn-outline-danger me-2">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                            <a href="index.html" class="btn btn-outline-secondary">
                                <i class="bi bi-house-door"></i> Back to Home
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.html');
    exit;
}

include 'dbconnect.php';

$participants = [];
$errorMessage = '';

try {
    $conn = getConnection();
    $stmt = $conn->query('SELECT p.id, p.firstname, p.surname, p.email, p.power_output, p.distance, c.name AS club_name FROM participant p LEFT JOIN club c ON p.club_id = c.id ORDER BY p.firstname, p.surname');
    $participants = $stmt->fetchAll();
} catch (PDOException $e) {
    $errorMessage = 'Unable to load participants right now.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>View participants</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { display: flex; flex-direction: column; min-height: 100vh; }
        .navbar { flex-shrink: 0; }
        main { flex: 1; }
        .table th { background-color: #2c3e50; color: white; font-weight: 600; }
        .table tbody tr:hover { background-color: #f8f9fa; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-5 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-5" href="index.html">Cit-E Cycling</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="register_form.html">Register</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php?logout=1">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <div class="container">
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Participant Management</h4>
                    <a href="admin_menu.php" class="btn btn-outline-light btn-sm">Back to Admin Menu</a>
                </div>
                <div class="card-body p-4">
                    <?php if (!empty($errorMessage)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error:</strong> <?= htmlspecialchars($errorMessage) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-bordered align-middle">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Club</th>
                                        <th class="text-center">Power Output</th>
                                        <th class="text-center">Distance (KM)</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($participants as $participant): ?>
                                        <tr>
                                            <td class="fw-bold"><?= htmlspecialchars($participant['firstname'] . ' ' . $participant['surname']) ?></td>
                                            <td><small><?= htmlspecialchars($participant['email']) ?></small></td>
                                            <td><?= htmlspecialchars($participant['club_name'] ?? 'N/A') ?></td>
                                            <td class="text-center"><strong><?= htmlspecialchars((string)($participant['power_output'] ?? 0)) ?></strong></td>
                                            <td class="text-center"><strong><?= htmlspecialchars((string)($participant['distance'] ?? 0)) ?></strong></td>
                                            <td class="text-center">
                                                <a href="edit_participant.php?id=<?= (int)$participant['id'] ?>" class="btn btn-sm btn-warning me-2"><i class="bi bi-pencil"></i> Edit</a>
                                                <a href="delete.php?id=<?= (int)$participant['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this participant?')"><i class="bi bi-trash"></i> Delete</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <hr>
                        <p class="text-muted text-center">Total Participants: <strong><?= count($participants) ?></strong></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
include 'dbconnect.php';

$message = '';
$results = [];
$aggregates = [];

try {
    $conn = getConnection();

    if (isset($_POST['participant']) && $_POST['participant'] === '1') {
        $term = trim($_POST['firstname'] ?? '');
        if ($term === '') {
            $message = 'Please enter a participant name to search.';
        } else {
            $searchTerm = '%' . $term . '%';
            $stmt = $conn->prepare('SELECT p.id, p.firstname, p.surname, p.email, p.power_output, p.distance, c.name AS club_name FROM participant p LEFT JOIN club c ON p.club_id = c.id WHERE p.firstname LIKE ? OR p.surname LIKE ? ORDER BY p.firstname, p.surname');
            $stmt->execute([$searchTerm, $searchTerm]);
            $results = $stmt->fetchAll();
            if (empty($results)) {
                $message = 'No participants matched your search criteria.';
            }
        }
    } else {
        $term = trim($_POST['club'] ?? '');
        if ($term === '') {
            $message = 'Please enter a club name to search.';
        } else {
            $searchTerm = '%' . $term . '%';
            $stmt = $conn->prepare('SELECT p.id, p.firstname, p.surname, p.email, p.power_output, p.distance, c.name AS club_name FROM participant p JOIN club c ON p.club_id = c.id WHERE c.name LIKE ? ORDER BY p.firstname, p.surname');
            $stmt->execute([$searchTerm]);
            $results = $stmt->fetchAll();

            $aggStmt = $conn->prepare('SELECT SUM(p.distance) AS total_distance, SUM(p.power_output) AS total_power_output, AVG(p.distance) AS average_distance, AVG(p.power_output) AS average_power_output FROM participant p JOIN club c ON p.club_id = c.id WHERE c.name LIKE ?');
            $aggStmt->execute([$searchTerm]);
            $aggregates = $aggStmt->fetch();

            if (empty($results)) {
                $message = 'No club matched your search criteria.';
            }
        }
    }
} catch (PDOException $e) {
    $message = 'Unable to complete the search right now. Please try again later.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Search results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { display: flex; flex-direction: column; min-height: 100vh; }
        .navbar { flex-shrink: 0; }
        main { flex: 1; }
        .table th { background-color: #2c3e50; color: white; font-weight: 600; }
        .table tbody tr:hover { background-color: #f8f9fa; }
        .metric-card { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .metric-card.total { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .metric-card.avg { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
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
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <div class="container">
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Search Results</h4>
                    <a href="search_form.php" class="btn btn-outline-light btn-sm">New Search</a>
                </div>
                <div class="card-body p-4">
                    <?php if ($message !== ''): ?>
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="bi bi-info-circle-fill"></i> <?= htmlspecialchars($message) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($results)): ?>
                        <h5 class="mb-3 mt-4">Matching Records</h5>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-bordered align-middle">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Club</th>
                                        <th class="text-center">Power Output</th>
                                        <th class="text-center">Distance (KM)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($results as $row): ?>
                                        <tr>
                                            <td class="fw-bold"><?= htmlspecialchars($row['firstname'] . ' ' . $row['surname']) ?></td>
                                            <td><small><?= htmlspecialchars($row['email']) ?></small></td>
                                            <td><?= htmlspecialchars($row['club_name'] ?? 'N/A') ?></td>
                                            <td class="text-center"><strong><?= htmlspecialchars((string)($row['power_output'] ?? 0)) ?></strong></td>
                                            <td class="text-center"><strong><?= htmlspecialchars((string)($row['distance'] ?? 0)) ?></strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($aggregates)): ?>
                        <h5 class="mb-3 mt-5">Club Performance Metrics</h5>
                        <div class="row g-3">
                            <div class="col-md-6 col-lg-3">
                                <div class="card metric-card shadow-sm border-0">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-white-50 mb-1">Total Distance</h6>
                                        <h3 class="mb-0"><?= htmlspecialchars(number_format((float)($aggregates['total_distance'] ?? 0), 2)) ?> KM</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <div class="card metric-card total shadow-sm border-0">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-white-50 mb-1">Total Power Output</h6>
                                        <h3 class="mb-0"><?= htmlspecialchars(number_format((float)($aggregates['total_power_output'] ?? 0), 0)) ?> W</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <div class="card metric-card shadow-sm border-0">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-white-50 mb-1">Avg Distance</h6>
                                        <h3 class="mb-0"><?= htmlspecialchars(number_format((float)($aggregates['average_distance'] ?? 0), 2)) ?> KM</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <div class="card metric-card avg shadow-sm border-0">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-white-50 mb-1">Avg Power Output</h6>
                                        <h3 class="mb-0"><?= htmlspecialchars(number_format((float)($aggregates['average_power_output'] ?? 0), 0)) ?> W</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

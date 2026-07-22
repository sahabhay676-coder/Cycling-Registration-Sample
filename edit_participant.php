<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.html');
    exit;
}

include 'dbconnect.php';

$participant = null;
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if ($id !== false && $id > 0) {
        try {
            $conn = getConnection();
            $stmt = $conn->prepare('SELECT id, firstname, surname, power_output, distance FROM participant WHERE id = ?');
            $stmt->execute([$id]);
            $participant = $stmt->fetch();

            if (!$participant) {
                $message = 'Participant not found.';
                $messageType = 'danger';
            }
        } catch (PDOException $e) {
            $message = 'Unable to load participant data.';
            $messageType = 'danger';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $power_output = filter_input(INPUT_POST, 'power_output', FILTER_VALIDATE_FLOAT);
    $distance = filter_input(INPUT_POST, 'distance', FILTER_VALIDATE_FLOAT);

    $errors = [];
    if ($id === false || $id <= 0) {
        $errors[] = 'Invalid participant ID.';
    }
    if ($power_output === false || $power_output < 0) {
        $errors[] = 'Power output must be a valid number.';
    }
    if ($distance === false || $distance < 0) {
        $errors[] = 'Distance must be a valid number.';
    }

    if (empty($errors)) {
        try {
            $conn = getConnection();
            $stmt = $conn->prepare('UPDATE participant SET power_output = ?, distance = ? WHERE id = ?');
            $stmt->execute([$power_output, $distance, $id]);

            $message = 'Participant record updated successfully!';
            $messageType = 'success';

            $stmt = $conn->prepare('SELECT id, firstname, surname, power_output, distance FROM participant WHERE id = ?');
            $stmt->execute([$id]);
            $participant = $stmt->fetch();
        } catch (PDOException $e) {
            $message = 'Failed to update participant record.';
            $messageType = 'danger';
        }
    } else {
        $message = implode('<br>', $errors);
        $messageType = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit participant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { display: flex; flex-direction: column; min-height: 100vh; }
        .navbar { flex-shrink: 0; }
        main { flex: 1; }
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
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="card shadow-lg border-0 mb-4">
                        <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">Edit Participant Scores</h4>
                            <a href="view_participants_edit_delete.php" class="btn btn-outline-light btn-sm">Back</a>
                        </div>
                        <div class="card-body p-4">
                            <?php if ($message !== ''): ?>
                                <div class="alert alert-<?= htmlspecialchars($messageType) ?> alert-dismissible fade show" role="alert">
                                    <?php if ($messageType === 'success'): ?>
                                        <i class="bi bi-check-circle-fill"></i> <strong>Success!</strong>
                                    <?php else: ?>
                                        <i class="bi bi-exclamation-triangle-fill"></i> <strong>Error:</strong>
                                    <?php endif; ?>
                                    <br><?= $message ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>

                            <?php if ($participant): ?>
                                <form action="edit_participant.php" method="POST" class="needs-validation" novalidate>
                                    <input type="hidden" name="id" value="<?= (int)$participant['id'] ?>">

                                    <div class="mb-3">
                                        <label for="firstname" class="form-label fw-bold">First Name</label>
                                        <input type="text" class="form-control form-control-lg" id="firstname" value="<?= htmlspecialchars($participant['firstname']) ?>" disabled>
                                    </div>

                                    <div class="mb-3">
                                        <label for="surname" class="form-label fw-bold">Surname</label>
                                        <input type="text" class="form-control form-control-lg" id="surname" value="<?= htmlspecialchars($participant['surname']) ?>" disabled>
                                    </div>

                                    <div class="mb-3">
                                        <label for="power_output" class="form-label fw-bold">Power Output (W)</label>
                                        <input type="number" class="form-control form-control-lg border-2" id="power_output" name="power_output" step="0.01" value="<?= htmlspecialchars((string)($participant['power_output'] ?? 0)) ?>" required>
                                        <div class="invalid-feedback">Please enter a valid power output.</div>
                                    </div>

                                    <div class="mb-4">
                                        <label for="distance" class="form-label fw-bold">Distance (KM)</label>
                                        <input type="number" class="form-control form-control-lg border-2" id="distance" name="distance" step="0.01" value="<?= htmlspecialchars((string)($participant['distance'] ?? 0)) ?>" required>
                                        <div class="invalid-feedback">Please enter a valid distance.</div>
                                    </div>

                                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">Update Scores</button>
                                </form>
                            <?php else: ?>
                                <div class="alert alert-danger">Please select a participant to edit from the participant list.</div>
                                <a href="view_participants_edit_delete.php" class="btn btn-secondary btn-lg w-100">Back to Participants</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (() => {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');
            Array.from(forms).forEach((form) => {
                form.addEventListener('submit', (event) => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    </script>
</body>
</html>

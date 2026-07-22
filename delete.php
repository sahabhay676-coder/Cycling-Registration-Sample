<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.html');
    exit;
}

include 'dbconnect.php';

$message = '';
$messageType = '';

try {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($id === false || $id === null) {
        $message = 'No participant selected for deletion.';
        $messageType = 'danger';
    } else {
        $conn = getConnection();
        $stmt = $conn->prepare('DELETE FROM participant WHERE id = ?');
        $stmt->execute([$id]);
        $message = 'Participant deleted successfully.';
        $messageType = 'success';
    }
} catch (PDOException $e) {
    $message = 'Unable to delete the participant at the moment.';
    $messageType = 'danger';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Delete Participant</title>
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
                        <div class="card-header bg-danger text-white py-3 d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">Participant Deletion</h4>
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
                                    <br><?= htmlspecialchars($message) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>

                            <?php if ($messageType === 'success'): ?>
                                <div class="text-center mt-4">
                                    <p class="text-muted mb-4">The participant has been permanently removed from the system.</p>
                                    <a href="view_participants_edit_delete.php" class="btn btn-primary btn-lg">
                                        Back to Participants List
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="text-center mt-4">
                                    <p class="text-muted mb-4">Please select a participant from the list to delete.</p>
                                    <a href="view_participants_edit_delete.php" class="btn btn-primary btn-lg">
                                        Go to Participants List
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
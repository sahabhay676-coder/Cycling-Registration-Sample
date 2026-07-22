<?php
include 'dbconnect.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = trim($_POST['firstname'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $email = trim(strtolower($_POST['email'] ?? ''));
    $terms = isset($_POST['terms']) ? 1 : 0;

    $errors = [];

    if ($firstname === '') {
        $errors[] = 'Please enter your first name.';
    }

    if ($surname === '') {
        $errors[] = 'Please enter your surname.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if ($terms !== 1) {
        $errors[] = 'You must accept the terms and conditions.';
    }

    if (empty($errors)) {
        try {
            $conn = getConnection();
            $check = $conn->prepare('SELECT id FROM interest WHERE email = ? LIMIT 1');
            $check->execute([$email]);

            if ($check->fetch()) {
                $message = 'This email address is already registered. Please use a different email.';
                $messageType = 'danger';
            } else {
                $stmt = $conn->prepare('INSERT INTO interest (firstname, surname, email, terms) VALUES (?, ?, ?, ?)');
                $stmt->execute([$firstname, $surname, $email, $terms]);

                $message = 'Thank you! Your interest has been recorded successfully. We\'ll be in touch soon!';
                $messageType = 'success';
            }
        } catch (PDOException $e) {
            $message = 'We could not save your interest at the moment. Please try again later.';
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
    <title>Register your interest</title>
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
                    <li class="nav-item"><a class="nav-link active" href="register_form.html">Register</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-10 col-md-8 col-lg-6">
                    <div class="card shadow-lg border-0 mb-4">
                        <div class="card-header bg-success text-white py-3">
                            <h4 class="mb-0">Register Your Interest</h4>
                            <small class="text-white-50">Join our cycling community today</small>
                        </div>
                        <div class="card-body p-4">
                            <?php if ($message !== ''): ?>
                                <div class="alert alert-<?= htmlspecialchars($messageType) ?> alert-dismissible fade show" role="alert">
                                    <?php if ($messageType === 'success'): ?>
                                        <i class="bi bi-check-circle-fill"></i> <strong>Success!</strong>
                                    <?php else: ?>
                                        <i class="bi bi-exclamation-triangle-fill"></i> <strong>Please fix the errors:</strong>
                                    <?php endif; ?>
                                    <br><?= $message ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>

                            <form action="register.php" method="POST" class="needs-validation" novalidate>
                                <div class="mb-3">
                                    <label for="firstname" class="form-label fw-bold">First Name</label>
                                    <input type="text" class="form-control form-control-lg border-2" id="firstname" name="firstname" placeholder="Your first name" required>
                                    <div class="invalid-feedback">Please enter your first name.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="surname" class="form-label fw-bold">Surname</label>
                                    <input type="text" class="form-control form-control-lg border-2" id="surname" name="surname" placeholder="Your surname" required>
                                    <div class="invalid-feedback">Please enter your surname.</div>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label fw-bold">Email Address</label>
                                    <input type="email" class="form-control form-control-lg border-2" id="email" name="email" placeholder="your.email@example.com" required>
                                    <div class="invalid-feedback">Please enter a valid email address.</div>
                                </div>

                                <div class="form-check mb-4 p-3 border rounded bg-light">
                                    <input class="form-check-input" type="checkbox" id="terms" name="terms" value="yes" required>
                                    <label class="form-check-label" for="terms">
                                        <strong>I agree to the terms and conditions</strong>
                                        <small class="d-block text-muted mt-1">I consent to receive updates about cycling events and community news.</small>
                                    </label>
                                    <div class="invalid-feedback">You must accept the terms and conditions.</div>
                                </div>

                                <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">Register Interest</button>
                            </form>
                        </div>
                    </div>
                    <p class="text-center"><a href="index.html" class="text-decoration-none">Back to Home</a></p>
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

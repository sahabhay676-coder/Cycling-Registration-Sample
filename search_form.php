<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Search participants and clubs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { display: flex; flex-direction: column; min-height: 100vh; }
        .navbar { flex-shrink: 0; }
        main { flex: 1; }
        .search-card { transition: transform 0.2s, box-shadow 0.2s; }
        .search-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important; }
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
            <div class="row mb-4">
                <div class="col-12">
                    <h2 class="text-center text-dark fw-bold mb-4">Search Cycling Community</h2>
                </div>
            </div>

            <div class="row g-4">
                <!-- Participant Search -->
                <div class="col-lg-6">
                    <div class="card search-card shadow-lg border-0">
                        <div class="card-header bg-info text-white py-3">
                            <h5 class="mb-0"><i class="bi bi-person-circle"></i> Search Participants</h5>
                            <small class="text-white-50">Find participants by name</small>
                        </div>
                        <div class="card-body p-4">
                            <form action="search_result.php" method="POST" class="needs-validation" novalidate>
                                <div class="mb-3">
                                    <label for="firstname" class="form-label fw-bold">Participant Name</label>
                                    <input type="text" class="form-control form-control-lg border-2" id="firstname" name="firstname" placeholder="Enter first or last name" required>
                                    <div class="invalid-feedback">Please enter a name to search.</div>
                                    <small class="text-muted d-block mt-2">You can search by first name or surname.</small>
                                </div>

                                <input type="hidden" name="participant" value="1">
                                <button type="submit" class="btn btn-info btn-lg w-100 fw-bold">Search Participants</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Club Search -->
                <div class="col-lg-6">
                    <div class="card search-card shadow-lg border-0">
                        <div class="card-header bg-warning text-dark py-3">
                            <h5 class="mb-0"><i class="bi bi-building"></i> Search Clubs</h5>
                            <small class="text-muted">Find clubs and view statistics</small>
                        </div>
                        <div class="card-body p-4">
                            <form action="search_result.php" method="POST" class="needs-validation" novalidate>
                                <div class="mb-3">
                                    <label for="club" class="form-label fw-bold">Club Name</label>
                                    <input type="text" class="form-control form-control-lg border-2" id="club" name="club" placeholder="Enter club name" required>
                                    <div class="invalid-feedback">Please enter a club name to search.</div>
                                    <small class="text-muted d-block mt-2">Search for a club to see all members and performance metrics.</small>
                                </div>

                                <button type="submit" class="btn btn-warning btn-lg w-100 fw-bold">Search Clubs</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-12 text-center">
                    <p class="text-muted">
                        <i class="bi bi-info-circle"></i> Tip: You can search by partial names. For example, searching for "John" will find all Johns in the system.
                    </p>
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

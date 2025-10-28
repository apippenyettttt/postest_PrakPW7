<?php
session_start();

// Jika sudah login, langsung ke home
if (isset($_SESSION['username'])) {
    header("Location: home.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Session</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg">
                    <div class="card-header text-center bg-primary text-white">
                        <h3>Form Login</h3>
                    </div>
                    <div class="card-body">
                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger text-center"><?= htmlspecialchars($_GET['error']); ?></div>
                        <?php endif; ?>

                        <?php if (isset($_GET['logout'])): ?>
                            <div class="alert alert-success text-center"><?= htmlspecialchars($_GET['logout']); ?></div>
                        <?php endif; ?>

                        <form action="cekLogin.php" method="POST">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>
                    </div>
                    <div class="card-footer text-center text-muted">
                        Gunakan username: <b>admin</b> | password: <b>111</b>
                    </div>
                </div>
                <br>
                <div class="card">
                    <div class="card-body text-center">
                        <small class="text-muted">123240031 - Muhammad Afif P</small><br>
                        <small class="text-muted">123240094 - Muhammad Rafli W</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<?php
session_start();
 
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}
 
$userId = $_GET["user"] ?? null;
$user = $_SESSION["user"]; // get from SESSION
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 shadow" style="width: 400px;">
        <h4 class="mb-3 text-center">User Profile</h4>
        <ul class="list-group">
            <li class="list-group-item"><strong>ID:</strong> <?= htmlspecialchars($userId) ?></li>
            <li class="list-group-item"><strong>Name:</strong> <?= htmlspecialchars($user["name"]) ?></li>
            <li class="list-group-item"><strong>Email:</strong> <?= htmlspecialchars($user["email"]) ?></li>
        </ul>
        <a href="login.php" class="btn btn-danger mt-3 w-100">Logout</a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
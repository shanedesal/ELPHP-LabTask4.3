<?php
session_start();

$users = [
    1 => ["email" => "test@example.com", "password" => "1234", "name" => "John Doe"],
    2 => ["email" => "shane@example.com", "password" => "abcd", "name" => "Jane Smith"]
];
 
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];
 
    foreach ($users as $id => $user) {
        if ($user["email"] == $email && $user["password"] == $password) {
            $_SESSION["user"] = $user;
            header("Location: profile.php?user=$id");
            exit();
        }
    }
    $error = "Invalid email or password!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 shadow" style="width: 350px;">
        <h4 class="text-center mb-3">Login</h4>
        <?php if ($error): ?>
            <div class="alert alert-danger py-1"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST" action="login.php">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</body>
</html>
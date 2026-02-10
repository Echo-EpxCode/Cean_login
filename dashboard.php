<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-dark text-white">

<div class="container mt-5">

    <!-- Header -->
    <div class="text-center mb-4">
        <h1 class="fw-bold">Dashboard</h1>
        <p class="text-secondary">Control Panel</p>
    </div>

    <!-- Main Card -->
    <div class="card bg-black text-white shadow-lg p-4 mx-auto" style="max-width:500px;">

        <!-- Avatar -->
        <div class="text-center mb-3">
            <i class="bi bi-person-circle fs-1 text-info"></i>
            <h4 class="mt-2">Welcome Back 👊</h4>
        </div>

        <hr class="border-secondary">

        <!-- User Info -->
        <p class="text-center">
            <i class="bi bi-envelope-fill text-warning"></i>
            <strong><?php echo $_SESSION['email']; ?></strong>
        </p>

        <!-- Actions -->
        <div class="d-grid gap-2 mt-4">

            <a href="logout.php" class="btn btn-danger">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>


</div>

</body>
</html>

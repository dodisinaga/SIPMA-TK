<?php
session_start();
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header('Location: admin/dashboard.php');
        exit();
    } elseif ($_SESSION['role'] == 'user') {
        header('Location: user/dashboard.php');
        exit();
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'includes/header.php'; ?>
</head>

<body>

    <?php include 'includes/navbar.php'; ?>



    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>
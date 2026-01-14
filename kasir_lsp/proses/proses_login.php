<?php
session_start();
include '../config/koneksi.php';

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($username === '' || $password === '') {
    header('Location: ../index.php?error=empty');
    exit();
}

$sql = "SELECT UserID, Username, password, level FROM pengguna WHERE Username = ? LIMIT 1";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) === 1) {
    $row = mysqli_fetch_assoc($result);

    if ($row['password'] === $password) {
        $_SESSION['UserID']   = $row['UserID'];
        $_SESSION['Username'] = $row['Username'];
        $_SESSION['Role']     = $row['Role'];

        header('Location: ../halaman/dashboard.php');
        exit();
    } else {
        header('Location: ../index.php?error=wrong_password');
        exit();
    }
} else {
    header('Location: ../index.php?error=user_not_found');
    exit();
}
?>

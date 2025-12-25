<?php
session_start(); // Start the session
include 'database.php';

function validatePassword($password) {
    return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $password);
}

function resetpassword($email, $newpassword) {
    global $conn; // Add this line to use the global $conn variable
    $hashed = password_hash($newpassword, PASSWORD_DEFAULT);
    $sql = "UPDATE participants SET password = ? WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $hashed, $email);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    $email = $_POST['email'];
    $newpassword = $_POST['newpassword'];

    if (!validatePassword($newpassword)) {
        echo "<script>alert('Password must be at least 8 characters long and include at least one uppercase letter, one lowercase letter, one number, and one special character.');</script>";
        exit();
    }

    resetpassword($email, $newpassword);
    header("Location: login.php");
    exit();
}
?>
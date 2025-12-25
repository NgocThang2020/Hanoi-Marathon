<?php
session_start();
include 'database.php';

if (!isset($_SESSION['username'])) {
    die("Not logged in");
}

$username = $_SESSION['username'];

/* ===== 1. LẤY participant_id ===== */
$sql = "SELECT participant_id FROM participants WHERE username = ? OR email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $username);
$stmt->execute();
$stmt->bind_result($participant_id);
$stmt->fetch();
$stmt->close();

if (!$participant_id) {
    die("Participant not found");
}

/* ===== 2. UPDATE PROFILE (participants) ===== */
$sql = "UPDATE participants 
        SET name=?, nationality=?, sex=?, age=?, passport_no=?, address=?, mobile=?, hotel=?
        WHERE participant_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "sssissssi",
    $_POST['playerName'],
    $_POST['nationality'],
    $_POST['sex'],
    $_POST['age'],
    $_POST['passportNo'],
    $_POST['address'],
    $_POST['mobileNumber'],
    $_POST['hotel'],
    $participant_id
);
$stmt->execute();
$stmt->close();

/* ===== 3. INSERT ĐĂNG KÝ MARATHON ===== */
$marathon_id = $_POST['marathon_id'];
$race_bib    = $_POST['raceBib'];

$sql = "INSERT INTO registrations 
        (participant_id, marathon_id, race_bib, register_date, status)
        VALUES (?, ?, ?, NOW(), 'pending')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iis", $participant_id, $marathon_id, $race_bib);
$stmt->execute();
$stmt->close();

$conn->close();

echo "success";
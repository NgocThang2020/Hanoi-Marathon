<?php
include '../database.php';
$id = $_GET['id'];
$conn->query("DELETE FROM marathons WHERE marathon_id='$id'");
header("Location: marathon_list.php");
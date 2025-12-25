<?php
include '../database.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM marathons WHERE marathon_id='$id'");
$marathon = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $race_name = $_POST['race_name'];
    $race_date = $_POST['race_date'];

    $sql = "UPDATE marathons 
            SET race_name=?, race_date=? 
            WHERE marathon_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $race_name, $race_date, $id);
    $stmt->execute();

    header("Location: marathon_list.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
  <title>Edit Marathon</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>

  <div class="container mt-5">
    <h2 class="text-center">Edit Marathon</h2>

    <form method="POST">
      <div class="form-group">
        <label>Race Name</label>
        <input type="text" class="form-control" name="race_name" value="<?= $marathon['race_name'] ?>" required>
      </div>

      <div class="form-group">
        <label>Race Date</label>
        <input type="date" class="form-control" name="race_date" value="<?= $marathon['race_date'] ?>" required>
      </div>

      <button class="btn btn-primary">Update</button>
      <a href="marathon_list.php" class="btn btn-secondary">Cancel</a>
    </form>
  </div>

</body>

</html>
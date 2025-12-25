<?php
session_start();

function makeMarathon($marathon_id, $race_name, $race_date) {
    include __DIR__ . '/../database.php';

    $sql = "INSERT INTO marathons (marathon_id, race_name, race_date)
            VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $marathon_id, $race_name, $race_date);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $marathon_id = $_POST['marathon_id'];
    $race_name   = $_POST['race_name'];
    $race_date   = $_POST['race_date']; // yyyy-mm-dd

    makeMarathon($marathon_id, $race_name, $race_date);

    echo "<script>
        alert('Create marathon successful');
        window.location.href='../admin_page.php';
    </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Marathon</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
  <div class="container mt-5">
    <h2 class="text-center">Create Marathon</h2>
    <form method="POST" action="">
      <div class="form-group">
        <label for="marathon_id">Marathon ID</label>
        <input type="text" class="form-control" id="marathon_id" name="marathon_id" required>
      </div>
      <div class="form-group">
        <label for="race_name">Race Name</label>
        <input type="text" class="form-control" id="race_name" name="race_name" required>
      </div>
      <div class="form-group">
        <label for="race_date">Race Date</label>
        <input type="date" class="form-control" id="race_date" name="race_date" required>
      </div>
      <button type="submit" class="btn btn-primary">Create Marathon</button>
      <a href="../admin_page.php" class="btn btn-secondary">Back</a>
    </form>
  </div>
</body>

</html>
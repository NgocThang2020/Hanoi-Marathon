<?php
include '../database.php';
$result = $conn->query("SELECT * FROM marathons");
?>

<!DOCTYPE html>
<html>

<head>
  <title>Marathon List</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>

  <div class="container mt-5">

    <h2 class="text-center mb-4">MARATHON LIST</h2>

    <table class="table table-bordered table-hover text-center">
      <thead class="thead-dark">
        <tr>
          <th>ID</th>
          <th>Race Name</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>

      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['marathon_id'] ?></td>
          <td><?= $row['race_name'] ?></td>
          <td><?= $row['race_date'] ?></td>
          <td>
            <a href="edit_marathon.php?id=<?= $row['marathon_id'] ?>" class="btn btn-warning btn-sm">Edit</a>

            <a href="delete_marathon.php?id=<?= $row['marathon_id'] ?>" class="btn btn-danger btn-sm"
              onclick="return confirm('Delete this marathon?')">
              Delete
            </a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <!-- BUTTONS -->
    <div class="text-center mt-4">
      <a href="create_marathon.php" class="btn btn-primary mr-2">
        Create Marathon
      </a>

      <a href="../admin_page.php" class="btn btn-secondary">
        Back
      </a>
    </div>

  </div>

</body>

</html>
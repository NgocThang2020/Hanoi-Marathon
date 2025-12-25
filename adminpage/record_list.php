<?php
include '../database.php';

$sql = "
SELECT r.result_id, p.name, m.race_name, r.time_record, r.standing
FROM results r
JOIN registrations reg ON r.registration_id = reg.registration_id
JOIN participants p ON reg.participant_id = p.participant_id
JOIN marathons m ON reg.marathon_id = m.marathon_id
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Marathon Results</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <div class="container mt-5">

    <h2 class="text-center fw-bold mb-4">MARATHON RESULTS</h2>

    <div class="table-responsive">
      <table class="table table-hover table-bordered text-center align-middle shadow-sm">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Participant</th>
            <th>Marathon</th>
            <th>Time</th>
            <th>Standing</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['result_id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['race_name'] ?></td>
            <td><?= $row['time_record'] ?></td>
            <td><?= $row['standing'] ?></td>
          </tr>
          <?php endwhile; ?>
          <?php else: ?>
          <tr>
            <td colspan="5">No results yet</td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- ACTION BUTTONS -->
    <div class="text-center mt-4">
      <a href="record.php" class="btn btn-primary me-2">Enter Results</a>
      <a href="../admin_page.php" class="btn btn-secondary">Back</a>
    </div>

  </div>

</body>

</html>
<?php
session_start();
include __DIR__ . '/../database.php';

/* ===== HANDLE SUBMIT ===== */
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $registration_id = $_POST['registration_id'];
    $time_record = $_POST['time_record'];
    $standing = $_POST['standing'];

    $stmt = $conn->prepare(
        "INSERT INTO results (registration_id, time_record, standing) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("isi", $registration_id, $time_record, $standing);
    $stmt->execute();
    $stmt->close();

    echo "<script>
        alert('Result added successfully');
        window.location.href='record_list.php';
    </script>";
    exit();
}

/* ===== LOAD REGISTRATIONS ===== */
$regs = $conn->query("
SELECT reg.registration_id, p.name, m.race_name
FROM registrations reg
JOIN participants p ON reg.participant_id = p.participant_id
JOIN marathons m ON reg.marathon_id = m.marathon_id
");
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Enter Marathon Result</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <div class="container mt-5">

    <h2 class="text-center fw-bold mb-4">ENTER MARATHON RESULT</h2>

    <div class="card shadow-sm">
      <div class="card-body">

        <form method="post">

          <!-- REGISTRATION -->
          <div class="mb-3">
            <label class="form-label">Participant & Marathon</label>
            <select name="registration_id" class="form-select" required>
              <option value="">-- Select Participant --</option>
              <?php while($r = $regs->fetch_assoc()): ?>
              <option value="<?= $r['registration_id'] ?>">
                <?= $r['name'] ?> - <?= $r['race_name'] ?>
              </option>
              <?php endwhile; ?>
            </select>
          </div>

          <!-- TIME -->
          <div class="mb-3">
            <label class="form-label">Time (HH:MM:SS)</label>
            <input type="text" name="time_record" class="form-control" placeholder="02:15:30" required>
          </div>

          <!-- STANDING -->
          <div class="mb-3">
            <label class="form-label">Standing</label>
            <input type="number" name="standing" class="form-control" required>
          </div>

          <!-- BUTTONS -->
          <div class="text-center">
            <button type="submit" class="btn btn-success">Save Result</button>
            <a href="record_list.php" class="btn btn-secondary">Back</a>
          </div>

        </form>

      </div>
    </div>

  </div>

</body>

</html>
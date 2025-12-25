<?php
session_start();
include 'database.php';

// CHECK QUYỀN ADMIN
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

// ==== XỬ LÝ POST (TẤT CẢ) ====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
    // DELETE PARTICIPANT
    if (isset($_POST['delete_participant'])) {
        $stmt = $conn->prepare("DELETE FROM participants WHERE name = ?");
        $stmt->bind_param("s", $_POST['delete_participant']);
        $stmt->execute();
        $stmt->close();
    }

    // UPDATE PARTICIPANT INFORMATION
    if (isset($_POST['update_participant'])) {

        $participant_id = $_POST['participant_id'];
        $marathon_id    = $_POST['marathon_id'];

        // Update bảng participants
        $stmt = $conn->prepare(
            "UPDATE participants 
            SET nationality=?, sex=?, age=?, race_bib=?, passport_no=?, address=?, email=?, mobile=?, hotel=?
            WHERE participant_id=?"
        );

        $stmt->bind_param(
            "ssissssssi",
            $_POST['nationality'],
            $_POST['sex'],
            $_POST['age'],
            $_POST['race_bib'],
            $_POST['passport_no'],
            $_POST['address'],
            $_POST['email'],
            $_POST['mobile'],
            $_POST['hotel'],
            $participant_id
        );
        $stmt->execute();
        $stmt->close();

        // Update marathon trong registrations
        $stmt = $conn->prepare(
            "UPDATE registrations 
            SET marathon_id = ?
            WHERE participant_id = ?"
        );
        $stmt->bind_param("ii", $marathon_id, $participant_id);
        $stmt->execute();
        $stmt->close();
    }


    // ASSIGN RANDOM ENTRY NUMBER
    if (isset($_POST['assign_entry'])) {

    $participant_id = $_POST['participant_id'];
    $marathon_id    = $_POST['marathon_id'];
    $entry_number   = $_POST['entry_number'];

    $stmt = $conn->prepare("
        INSERT INTO registrations (participant_id, marathon_id, entry_number)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE entry_number = VALUES(entry_number)
    ");
    $stmt->bind_param("iis", $participant_id, $marathon_id, $entry_number);
    $stmt->execute();
    $stmt->close();
    }
}
?>


<div class="modal fade" id="updateParticipantModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <input type="hidden" id="updateParticipantId" name="participant_id">
        <div class="modal-header">
          <h5 class="modal-title">Update Participant Information</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Marathon</label>
            <select class="form-select" name="marathon_id" id="updateMarathon" required>
              <?php
              $marathons = $conn->query("SELECT marathon_id, race_name FROM marathons");
              while ($m = $marathons->fetch_assoc()) {
                  echo "<option value='{$m['marathon_id']}'>{$m['race_name']}</option>";
              }
              ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" id="updateName" readonly>
          </div>
          <div class="mb-3">
            <label for="updateNationality" class="form-label">Nationality</label>
            <input type="text" class="form-control" id="updateNationality" name="nationality" required>
          </div>
          <div class="mb-3">
            <label for="updateSex" class="form-label">Sex</label>
            <input type="text" class="form-control" id="updateSex" name="sex" required>
          </div>
          <div class="mb-3">
            <label for="updateAge" class="form-label">Age</label>
            <input type="number" class="form-control" id="updateAge" name="age" required>
          </div>
          <div class="mb-3">
            <label for="updateRaceBib" class="form-label">Race Bib</label>
            <input type="text" class="form-control" id="updateRaceBib" name="race_bib" required>
          </div>
          <div class="mb-3">
            <label for="updatePassportNo" class="form-label">Passport No</label>
            <input type="text" class="form-control" id="updatePassportNo" name="passport_no" required>
          </div>
          <div class="mb-3">
            <label for="updateAddress" class="form-label">Address</label>
            <input type="text" class="form-control" id="updateAddress" name="address" required>
          </div>
          <div class="mb-3">
            <label for="updateEmail" class="form-label">Email</label>
            <input type="email" class="form-control" id="updateEmail" name="email" required>
          </div>
          <div class="mb-3">
            <label for="updateMobile" class="form-label">Mobile</label>
            <input type="text" class="form-control" id="updateMobile" name="mobile" required>
          </div>
          <div class="mb-3">
            <label for="updateHotel" class="form-label">Hotel</label>
            <input type="text" class="form-control" id="updateHotel" name="hotel" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary" name="update_participant">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="entryNumberModal" tabindex="-1" aria-labelledby="entryNumberModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="entryNumberModalLabel">Assign Entry Number</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="entryNumber" class="form-label">Entry Number</label>
            <input type="number" class="form-control" id="entryNumber" name="entry_number" required>
          </div>
          <input type="hidden" id="participantName" name="participant_name">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TOURNAMENT ADMINSTRATOR</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
  </script>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="css/styles.css">
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-light bg-white">
    <div class="container-fluid">
      <a class="navbar-brand text-black fw-bold fst-italic" href="#" style="font-family: 'Roboto', sans-serif;">Hanoi
        Marathon Administrator</a>
    </div>
  </nav>

  <div class="container-fluid">
    <h2 class="text-center my-4 fw-bold">Participants Management</h2>
    <div class="table-responsive">
      <table class="table table-hover table-bordered align-middle text-center shadow-sm">
        <thead>
          <tr>
            <th>Marathon</th>
            <th>Name</th>
            <th>Nationality</th>
            <th>Sex</th>
            <th>Age</th>
            <th>Passport No</th>
            <th>Address</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Hotel</th>
            <th>Entry Number</th>
            <th>Assign</th>
            <th>Fix Information</th>
          </tr>
        </thead>

        <tbody>
          <?php
                    include 'database.php';

                    $query = "SELECT p.participant_id, p.name, p.nationality, p.sex, p.age, p.passport_no, p.address, p.email, p.mobile, p.hotel, m.marathon_id, m.race_name, r.entry_number FROM participants p LEFT JOIN registrations r ON p.participant_id = r.participant_id LEFT JOIN marathons m ON r.marathon_id = m.marathon_id GROUP BY p.participant_id";
                    $result = $conn->query($query);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {

                          echo '<tr>';
                          echo '<td>' . ($row['race_name'] ?? 'Not assigned') . '</td>';
                          echo '<td>' . $row['name'] . '</td>';
                          echo '<td>' . $row['nationality'] . '</td>';
                          echo '<td>' . $row['sex'] . '</td>';
                          echo '<td>' . $row['age'] . '</td>';
                          echo '<td>' . $row['passport_no'] . '</td>';
                          echo '<td>' . $row['address'] . '</td>';
                          echo '<td>' . $row['email'] . '</td>';
                          echo '<td>' . $row['mobile'] . '</td>';
                          echo '<td>' . $row['hotel'] . '</td>';
                          echo '<td>' . ($row['entry_number'] ?? '-') . '</td>';
                          echo '<td>
                            <button class="btn btn-success btn-sm"
                              onclick="assignEntryNumber(
                                '.$row['participant_id'].',
                                '.$row['marathon_id'].'
                              )">
                              Assign
                            </button>
                          </td>';
                          echo '<td>
                            <div class="btn-group">
                              <button class="btn btn-warning btn-sm" onclick="updateParticipant(this)">Edit</button>
                              <button class="btn btn-danger btn-sm" onclick="deleteParticipant(this)">Delete</button>
                            </div>
                          </td>';

                          echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="13">No applications found.</td></tr>';
                    }

                    $conn->close();
                ?>
        </tbody>
      </table>
    </div>
  </div>

  <script>
  function assignEntryNumber(participantId, marathonId) {

    const entryNumber = Math.floor(1000 + Math.random() * 9000);

    const form = document.createElement("form");
    form.method = "POST";

    form.innerHTML = `
    <input type="hidden" name="assign_entry" value="1">
    <input type="hidden" name="participant_id" value="${participantId}">
    <input type="hidden" name="marathon_id" value="${marathonId}">
    <input type="hidden" name="entry_number" value="${entryNumber}">
  `;

    document.body.appendChild(form);
    form.submit();
  }
  </script>

  <script>
  function updateParticipant(btn) {
    const row = btn.closest("tr");
    const cells = row.querySelectorAll("td");

    // cells[0] = Marathon (KHÔNG dùng)
    document.getElementById("updateName").value = cells[1].innerText;
    document.getElementById("updateNationality").value = cells[2].innerText;
    document.getElementById("updateSex").value = cells[3].innerText;
    document.getElementById("updateAge").value = cells[4].innerText;
    document.getElementById("updatePassportNo").value = cells[5].innerText;
    document.getElementById("updateAddress").value = cells[6].innerText;
    document.getElementById("updateEmail").value = cells[7].innerText;
    document.getElementById("updateMobile").value = cells[8].innerText;
    document.getElementById("updateHotel").value = cells[9].innerText;
    new bootstrap.Modal(
      document.getElementById("updateParticipantModal")
    ).show();
  }
  </script>


  <script>
  function deleteParticipant(btn) {
    const name = btn.closest("tr").children[0].innerText;

    if (!confirm("Delete participant " + name + "?")) return;

    const form = document.createElement("form");
    form.method = "POST";

    form.innerHTML = `
            <input type="hidden" name="delete_participant" value="${name}">
        `;

    document.body.appendChild(form);
    form.submit();
  }
  </script>



  <div class="container text-center my-4">
    <button class="btn btn-primary mx-2" onclick="window.location.href='adminpage/marathon_list.php'">
      Manage Marathon
    </button>

    <button class="btn btn-success mx-2" onclick="window.location.href='adminpage/record_list.php'">
      Manage Results
    </button>

  </div>


</body>
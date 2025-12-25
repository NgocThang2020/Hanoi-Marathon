<!DOCTYPE html>
<html lang="en">
<?php
session_start();

function deletePlayer($marathon_id) {
    include 'database.php';
    $sql = "DELETE FROM marathons WHERE marathon_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $marathon_id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['marathon_id'])) {
    deletePlayer($_POST['marathon_id']);
    header("Location: index.php");
    exit();
}


?>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Marathon Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
  </script>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="styles.css">
</head>

<body>
  <div class="container">
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
      <div class="container-fluid">
        <a class="navbar-brand text-black fw-bold fst-italic" href="#" style="font-family: 'Roboto', sans-serif;">HANOI
          MARATHON</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
          aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link active text-black" aria-current="page" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-black" href="#">About</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle text-black" href="#" id="navbarDropdownMenuLink" role="button"
                data-bs-toggle="dropdown" aria-expanded="false">
                <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true): ?>
                <?php echo $_SESSION['username']; ?>
                <?php else: ?>
                User Profile
                <?php endif; ?>
              </a>

              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownMenuLink">
                <li><a class="dropdown-item" href="#">Profile</a></li>
                <li><a class="dropdown-item" href="#">Settings</a></li>
                <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true): ?>
                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                <?php else: ?>
                <li><a class="dropdown-item" href="login.php">Login</a></li>
                <?php endif; ?>
              </ul>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </div>
  <!-- Container to separate content -->
  <!-- Jumbotron -->
  <div class="p-5 mb-4 bg-body-tertiary rounded-3 position-relative overflow-hidden mx-auto"
    style="background-image: url('image/1.jpg'); background-size: cover; background-position: center; margin-top: 80px; width: 1800px;">
    <div class="mask position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0, 0, 0, 0.5);"></div>
    <div class="container-fluid py-5 position-relative text-white text-left">
      <h1 class="display-5 fw-bold">HANOI MARATHON</h1>
      <p class="col-md-8 fs-4">Hanoi Marathon: Every Stride, A New Story.</p>
      <?php if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true): ?>
      <a href="login.php" class="btn btn-primary btn-lg">Login</a>
      <?php endif; ?>
    </div>
  </div>

  <!-- Marathon Picture -->
  <div id="carouselExampleCaptions" class="carousel slide mx-auto" data-bs-ride="carousel"
    style="height: 700px; width: 1800px;">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"
        aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"
        aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"
        aria-label="Slide 3"></button>
    </div>
    <div class="carousel-inner" style="height: 100%;">
      <div class="carousel-item active position-relative" style="height: 100%;">
        <img src="image/vcb.jpg" class="d-block w-100" alt="First slide" style="height: 100%; object-fit: cover;">
        <div class="mask position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0, 0, 0, 0.5);">
        </div>
        <div class="carousel-caption d-none d-md-block">
          <h5><strong>Vietcombank Marathon 2024</strong></h5>
          <p>Hanoi, Vietnam</p>
        </div>
      </div>
      <div class="carousel-item position-relative" style="height: 100%;">
        <img src="image/2.jpg" class="d-block w-100" alt="Second slide" style="height: 100%; object-fit: cover;">
        <div class="mask position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0, 0, 0, 0.5);">
        </div>
        <div class="carousel-caption d-none d-md-block">
          <h5><strong>VIB Marathon</strong></h5>
          <p>Ho Chi Minh, Viet Nam</p>
        </div>
      </div>
      <div class="carousel-item position-relative" style="height: 100%;">
        <img src="image/3.jpg" class="d-block w-100" alt="Third slide" style="height: 100%; object-fit: cover;">
        <div class="mask position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0, 0, 0, 0.5);">
        </div>
        <div class="carousel-caption d-none d-md-block">
          <h5><strong>Run With Us Marathon</strong></h5>
          <p>Da Nang, Viet Nam</p>
        </div>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>


  <!-- Apply Now Modal -->
  <div class="modal fade" id="applyNowModal" tabindex="-1" aria-labelledby="applyNowModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="applyNowModalLabel">Apply for Marathon</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="applyForm" method="POST">
            <div class="mb-3">
              <label for="marathon_id" class="form-label">Select Marathon</label>
              <select class="form-select" id="marathon_id" name="marathon_id" required>
                <option value="" disabled selected>Choose a marathon</option>

                <?php
                  include 'database.php';
                  $sql = "SELECT marathon_id, race_name, race_date FROM marathons ORDER BY race_date ASC";
                  $result = $conn->query($sql);

                  while ($row = $result->fetch_assoc()) {
                      $date = date("d/m/Y", strtotime($row['race_date']));
                      echo "<option value='{$row['marathon_id']}'>
                              {$row['race_name']} ({$date})
                            </option>";
                  }
                  $conn->close();
                ?>
              </select>
            </div>

            <div class="mb-3">
              <label for="playerName" class="form-label">Player Name</label>
              <input type="text" class="form-control" id="playerName" name="playerName" required>
            </div>
            <div class="mb-3">
              <label for="nationality" class="form-label">Nationality</label>
              <input type="text" class="form-control" id="nationality" name="nationality" required>
            </div>
            <div class="mb-3">
              <label for="sex" class="form-label">Sex</label>
              <select class="form-select" id="sex" name="sex" required>
                <option value="" disabled selected>Select your sex</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="age" class="form-label">Age</label>
              <input type="number" class="form-control" id="age" name="age" required>
            </div>
            <div class="mb-3">
              <label for="race_bib" class="form-label">Race Bib</label>
              <input type="text" class="form-control" id="race_bib" name="race_bib" required>
            </div>
            <div class="mb-3">
              <label for="passportNo" class="form-label">Passport No</label>
              <input type="text" class="form-control" id="passportNo" name="passportNo" required>
            </div>
            <div class="mb-3">
              <label for="address" class="form-label">Address</label>
              <input type="text" class="form-control" id="address" name="address" required>
            </div>
            <div class="mb-3">
              <label for="mobileNumber" class="form-label">Mobile Number</label>
              <input type="text" class="form-control" id="mobileNumber" name="mobileNumber" pattern="\d{9,10}"
                title="Mobile number must be between 9 and 10 digits" required>
            </div>
            <div class="mb-3">
              <label for="hotel" class="form-label">Hotel</label>
              <select class="form-select" id="hotel" name="hotel" required>
                <option value="" disabled selected>Select your hotel</option>
                <option value="Hotel Vanilla">Hotel Vanilla</option>
                <option value="Hotel Merriot">Hotel Merriot</option>
                <option value="Hotel Muong Thanh">Hotel Muong Thanh</option>
              </select>
            </div>
            <button type="submit" class="btn btn-primary" formaction="sendinfo.php">Submit</button>
            <script>
            document.getElementById('applyForm').addEventListener('submit', function(event) {
              event.preventDefault();
              var form = this;
              var formData = new FormData(form);

              fetch('sendinfo.php', {
                  method: 'POST',
                  body: formData
                }).then(response => response.text())
                .then(data => {
                  alert('Successful, Please wait for Entry Number');
                  form.reset();
                  var modal = bootstrap.Modal.getInstance(document.getElementById('applyNowModal'));
                  modal.hide();
                }).catch(error => {
                  console.error('Error:', error);
                });
            });
            </script>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Apply Now Button -->
  <?php 
    if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true): ?>
  <div class="container text-center my-4">
    <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#applyNowModal">
      Apply Now
    </button>
  </div>
  <?php else: ?>
  <div class="container text-center my-4">
    <p class="alert alert-warning">Please register or log in to apply for the marathon.</p>
  </div>
  <?php endif; ?>
  <!-- Entry Number -->
  <div class="container my-5 d-flex justify-content-center">
    <div class="card entry-card shadow-lg text-center">
      <div class="card-header bg-primary text-white fw-bold">
        YOUR ENTRY NUMBER
      </div>
      <div class="card-body">
      </div>
      <div class="second-content">
        <?php
        include 'database.php';

        if (isset($_SESSION['username'])) {
            $username = $_SESSION['username'];

            $sql = "
            SELECT reg.entry_number, m.race_name
            FROM registrations reg
            JOIN participants p ON reg.participant_id = p.participant_id
            JOIN marathons m ON reg.marathon_id = m.marathon_id
            WHERE p.username = ? OR p.email = ?
            ORDER BY reg.register_date DESC
            LIMIT 1
            ";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $username, $username);
            $stmt->execute();
            $stmt->bind_result($entry_number, $race_name);
            $stmt->fetch();
            $stmt->close();
            $conn->close();

            if ($entry_number) {
                echo "<div>
                        <div class='text-muted mb-1'>$race_name</div>
                        <span class='entry-number'>$entry_number</span>
                      </div>";
            } else {
                echo "<span class='text-muted'>No entry number found</span>";
            }
        } else {
            echo "<span class='text-muted'>Please log in</span>";
        }
        ?>

      </div>
    </div>
  </div>

  <!-- Marathon List -->
  <div class="container">
    <h2 class="text-center my-4">MARATHON LIST</h2>
    <div class="table-responsive">
      <table class="table table-hover table-bordered align-middle text-center shadow-sm">
        <thead class="table-dark">
          <tr>
            <th>Marathon ID</th>
            <th>Race Name</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php
                include 'database.php';

                $sql = "SELECT marathon_id, race_name, race_date FROM marathons ORDER BY race_date ASC";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["marathon_id"] . "</td>";
                        echo "<td>" . $row["race_name"] . "</td>";
                        $date = date("d/m/Y", strtotime($row["race_date"]));
                        echo "<td>" . $date . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>No records found</td></tr>";
                }

                $conn->close();
                ?>
        </tbody>
      </table>
    </div>
  </div>


  <div class="container">
    <h2 class="text-center my-4">PARTICIPANTS POSITION</h2>
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>Runner</th>
            <th>Marathon</th>
            <th>Time</th>
            <th>Standing</th>
          </tr>
        </thead>
        <tbody>
          <?php
                    include 'database.php';
                    $sql = "SELECT r.result_id, p.name AS participant_name, m.race_name, r.time_record, r.standing
                            FROM results r
                            JOIN registrations reg ON r.registration_id = reg.registration_id
                            JOIN participants p ON reg.participant_id = p.participant_id
                            JOIN marathons m ON reg.marathon_id = m.marathon_id
                            ORDER BY r.time_record ASC";
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['participant_name'] . "</td>";
                            echo "<td>" . $row['race_name'] . "</td>";
                            echo "<td>" . $row['time_record'] . "</td>";
                            echo "<td>" . $row['standing'] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>No records found</td></tr>";
                    }

                    $conn->close();
                    ?>
        </tbody>
      </table>
    </div>
  </div>
  <!--marathon destination-->
  <div class="container my-4">
    <h2 class="text-center">Marathon Destinations</h2>
    <div class="row">
      <div class="col-md-4">
        <img src="gallery/destination1.png" class="img-fluid" alt="Destination 1" data-bs-toggle="modal"
          data-bs-target="#destination1Modal" style="height: 200px; object-fit: cover;">
        <h5 class="mt-2">Destination 1</h5>
        <p>Click to view more details.</p>
      </div>
      <div class="col-md-4">
        <img src="gallery/destination2.png" class="img-fluid" alt="Destination 2" data-bs-toggle="modal"
          data-bs-target="#destination2Modal" style="height: 200px; object-fit: cover;">
        <h5 class="mt-2">Destination 2</h5>
        <p>Click to view more details.</p>
      </div>
      <div class="col-md-4">
        <img src="gallery/destination3.png" class="img-fluid" alt="Destination 3" data-bs-toggle="modal"
          data-bs-target="#destination3Modal" style="height: 200px; object-fit: cover;">
        <h5 class="mt-2">Destination 3</h5>
        <p>Click to view more details.</p>
      </div>
    </div>
    <div class="row mt-4">
      <div class="col-md-4">
        <img src="gallery/destination4.png" class="img-fluid" alt="Destination 4" data-bs-toggle="modal"
          data-bs-target="#destination4Modal" style="height: 200px; object-fit: cover;">
        <h5 class="mt-2">Destination 4</h5>
        <p>Click to view more details.</p>
      </div>
      <div class="col-md-4">
        <img src="gallery/destination5.png" class="img-fluid" alt="Destination 5" data-bs-toggle="modal"
          data-bs-target="#destination5Modal" style="height: 200px; object-fit: cover;">
        <h5 class="mt-2">Destination 5</h5>
        <p>Click to view more details.</p>
      </div>
      <div class="col-md-4">
        <img src="gallery/destination6.png" class="img-fluid" alt="Destination 6" data-bs-toggle="modal"
          data-bs-target="#destination6Modal" style="height: 200px; object-fit: cover;">
        <h5 class="mt-2">Destination 6</h5>
        <p>Click to view more details.</p>
      </div>
    </div>
  </div>
  <!-- Destination 1 Modal -->
  <div class="modal fade" id="destination1Modal" tabindex="-1" aria-labelledby="destination1ModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="destination1ModalLabel">Destination 1 Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <img src="gallery/destination1.png" class="img-fluid mb-3" alt="Destination 1">
          <p>Details about Destination 1 marathon...</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Destination 2 Modal -->
  <div class="modal fade" id="destination2Modal" tabindex="-1" aria-labelledby="destination2ModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="destination2ModalLabel">Destination 2 Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <img src="gallery/destination2.png" class="img-fluid mb-3" alt="Destination 2">
          <p>Details about Destination 2 marathon...</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Destination 3 Modal -->
  <div class="modal fade" id="destination3Modal" tabindex="-1" aria-labelledby="destination3ModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="destination3ModalLabel">Destination 3 Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <img src="gallery/destination3.png" class="img-fluid mb-3" alt="Destination 3">
          <p>Details about Destination 3 marathon...</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Destination 4 Modal -->
  <div class="modal fade" id="destination4Modal" tabindex="-1" aria-labelledby="destination4ModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="destination4ModalLabel">Destination 4 Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <img src="gallery/destination4.png" class="img-fluid mb-3" alt="Destination 4">
          <p>Details about Destination 4 marathon...</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Destination 5 Modal -->
  <div class="modal fade" id="destination5Modal" tabindex="-1" aria-labelledby="destination5ModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="destination5ModalLabel">Destination 5 Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <img src="gallery/destination5.png" class="img-fluid mb-3" alt="Destination 5">
          <p>Details about Destination 5 marathon...</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Destination 6 Modal -->
  <div class="modal fade" id="destination6Modal" tabindex="-1" aria-labelledby="destination6ModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="destination6ModalLabel">Destination 6 Details</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <img src="gallery/destination6.png" class="img-fluid mb-3" alt="Destination 6">
          <p>Details about Destination 6 marathon...</p>
        </div>
      </div>
    </div>
  </div>


  </div>

  <!-- Footer -->
  <footer class="footer mt-auto py-3 bg-light">
    <div class="container">
      <span class="text-muted">© 2025 Marathon Registration.</span>
    </div>
  </footer>
  <style>
  body {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }

  .footer {
    margin-top: auto;
  }
  </style>
</body>

</html>
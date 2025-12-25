<?php
session_start();
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username_or_email = $_POST['username'];
  $password = $_POST['password'];

  // Validate password
  if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $password)) {
    echo '<script type="text/javascript">alert("Password must be at least 8 characters long and include at least one uppercase letter, one lowercase letter, one number, and one special character."); window.location.href="login.php";</script>';
    exit();
  }

  // Check if login is for admin
  if ($username_or_email === 'admin') {
    $sql = "SELECT * FROM admins WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username_or_email);
  } else {
    $sql = "SELECT * FROM participants WHERE username = ? OR email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username_or_email, $username_or_email);
  }
  
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
      $_SESSION['loggedin'] = true;
      $_SESSION['username'] = $user['username'];

      // Redirect based on role
      if ($username_or_email === 'admin') {
        $_SESSION['role'] = 'admin';
        header("Location: admin_page.php");
      } else {
        $_SESSION['role'] = 'user';
        $_SESSION['participant_id'] = $user['participant_id'];
        header("Location: index.php");
      }
      exit();
    }
  }

  echo '<script>alert("Invalid username or password"); window.location.href="login.php";</script>';

  $stmt->close();
  $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
  </script>
</head>

<body class="d-flex justify-content-center align-items-center vh-100">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <h2 class="text-center">Login</h2>
        <form method="POST" action="">
          <div class="form-floating mb-3">
            <input type="text" class="form-control" id="username" name="username" placeholder="Username or Email"
              required>
            <label for="username" class="text-black-50">Username or Email</label>
          </div>
          <div class="form-floating mb-3">
            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
            <label for="password" class="text-black-50">Password</label>
          </div>
          <button type="submit" class="btn btn-primary btn-block w-100">Login</button>
          <p class="text-center mt-3"><a href="index.php">Back to Home</a></p>
        </form>
        <!-- Forgot Password Modal -->
        <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel"
          aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="forgotPasswordModalLabel">Forgot Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <form id="forgotPasswordForm" method="POST" action="forgotpassword.php"
                  onsubmit="return handleForgotPassword(event)">
                  <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                    <label for="email" class="text-black-50">Email</label>
                  </div>
                  <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="newpassword" name="newpassword"
                      placeholder="New Password" required>
                    <label for="newpassword" class="text-black-50">New Password</label>
                  </div>
                  <button type="submit" class="btn btn-primary btn-block w-100">Reset Password</button>
                </form>
              </div>
            </div>
          </div>
        </div>
        </script>


        <!-- Trigger for Forgot Password Modal -->
        <p class="text-center mt-3"><a href="#" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">Forgot
            Password?</a></p>
        <p class="text-center mt-3">Don't have an account? <a href="register.php">Register here</a></p>
      </div>
    </div>
  </div>
</body>

</html>
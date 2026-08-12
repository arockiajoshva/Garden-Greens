<?php
require_once __DIR__ . '/../admin/db.php';

$message = '';

// Enable error reporting for debugging (remove or disable on production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$registeredAccount = null;

// Check DB connection before doing anything
if (!$conn) {
  $message = 'Database connection error. ' . ($db_error ?? 'Please try again later.');
}

if ($conn && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
  // Ensure students table exists with expected schema
  $tableCheck = mysqli_query($conn, "SHOW TABLES LIKE 'students'");
  if (!$tableCheck || mysqli_num_rows($tableCheck) == 0) {
    $createTable = "CREATE TABLE IF NOT EXISTS students (
      id INT AUTO_INCREMENT PRIMARY KEY,
      student_id VARCHAR(50) NOT NULL UNIQUE,
      full_name VARCHAR(100) NOT NULL,
      email VARCHAR(100),
      mobile VARCHAR(20),
      password VARCHAR(255) NOT NULL,
      status VARCHAR(20) DEFAULT 'active',
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    mysqli_query($conn, $createTable);
  }

  // Ensure required columns exist (fix older schemas on live servers)
  $col = mysqli_query($conn, "SHOW COLUMNS FROM students LIKE 'mobile'");
  if ($col && mysqli_num_rows($col) == 0) {
    $alter = mysqli_query($conn, "ALTER TABLE students ADD COLUMN mobile VARCHAR(20) DEFAULT NULL");
    if (!$alter) {
      @file_put_contents(__DIR__ . '/../admin/db_error.log', date('Y-m-d H:i:s') . " - ALTER ERROR (add mobile): " . mysqli_error($conn) . PHP_EOL, FILE_APPEND);
    }
  }

  $col = mysqli_query($conn, "SHOW COLUMNS FROM students LIKE 'status'");
  if ($col && mysqli_num_rows($col) == 0) {
    $alter = mysqli_query($conn, "ALTER TABLE students ADD COLUMN status VARCHAR(20) DEFAULT 'active'");
    if (!$alter) {
      @file_put_contents(__DIR__ . '/../admin/db_error.log', date('Y-m-d H:i:s') . " - ALTER ERROR (add status): " . mysqli_error($conn) . PHP_EOL, FILE_APPEND);
    }
  }

    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Determine which column to use for mobile data (some older DBs used `phone`)
    $mobileColumn = 'mobile';
    $colCheck = @mysqli_query($conn, "SHOW COLUMNS FROM students LIKE 'mobile'");
    if (!($colCheck && mysqli_num_rows($colCheck) > 0)) {
      $colCheck2 = @mysqli_query($conn, "SHOW COLUMNS FROM students LIKE 'phone'");
      if ($colCheck2 && mysqli_num_rows($colCheck2) > 0) {
        $mobileColumn = 'phone';
      } else {
        // Neither column exists; try to add `mobile` (may fail on restricted hosts)
        @mysqli_query($conn, "ALTER TABLE students ADD COLUMN mobile VARCHAR(20) DEFAULT NULL");
      }
    }

    if ($name === '' || $email === '' || $mobile === '' || $password === '' || $confirm_password === '') {
        $message = 'Please fill in all fields.';
    } elseif ($password !== $confirm_password) {
        $message = 'Passwords do not match.';
    } else {
        $name = mysqli_real_escape_string($conn, $name);
        $email = mysqli_real_escape_string($conn, $email);
        $mobile = mysqli_real_escape_string($conn, $mobile);

        // Check if student already exists
        $checkSql = "SELECT id FROM students WHERE email = '$email' OR {$mobileColumn} = '$mobile' LIMIT 1";
        $check = @mysqli_query($conn, $checkSql);
        if ($check === false) {
          $err = mysqli_error($conn);
          @file_put_contents(__DIR__ . '/../admin/db_error.log', date('Y-m-d H:i:s') . " - SELECT ERROR: " . $err . " -- SQL: " . $checkSql . PHP_EOL, FILE_APPEND);
          $message = 'Registration failed due to a database error.';
        } elseif (mysqli_num_rows($check) > 0) {
          $message = 'An account with this email or mobile number already exists.';
        } else {
            $student_id = 'STD' . rand(10000, 99999);
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Use correct column name for storing mobile/phone
            $insertMobileCol = $mobileColumn;
            $sql = "INSERT INTO students (student_id, full_name, email, {$insertMobileCol}, password) VALUES ('$student_id', '$name', '$email', '$mobile', '$hashed_password')";

            if (@mysqli_query($conn, $sql)) {
                $registeredAccount = [
                    'id' => $student_id,
                    'name' => $name,
                    'mobile' => $mobile,
                    'email' => $email,
                    'password' => $password,
                    'status' => 'active',
                    'failedAttempts' => 0,
                    'createdAt' => date('d/m/Y')
                ];
                $message = 'Registration successful. You can now login.';
            } else {
              $err = mysqli_error($conn);
              @file_put_contents(__DIR__ . '/../admin/db_error.log', date('Y-m-d H:i:s') . " - INSERT ERROR: " . $err . " -- SQL: " . $sql . PHP_EOL, FILE_APPEND);
              $message = 'Registration failed: database error.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Registration</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f7f2; margin: 0; padding: 24px; }
    .card { max-width: 480px; margin: 40px auto; background: #fff; padding: 28px; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
    h2 { margin-top: 0; color: #1b4332; }
    .msg { padding: 10px 12px; border-radius: 8px; margin-bottom: 14px; background: #eef7f0; color: #2d6a4f; }
    .field { margin-bottom: 12px; }
    label { display: block; margin-bottom: 6px; font-weight: 600; color: #2f3a34; }
    input { width: 100%; padding: 10px 12px; border: 1px solid #d9e2db; border-radius: 8px; }
    button { width: 100%; padding: 11px; border: none; border-radius: 8px; background: #1b4332; color: #fff; font-weight: 700; cursor: pointer; }
    .link { margin-top: 12px; text-align: center; }
    .link a { color: #2d6a4f; text-decoration: none; font-weight: 600; }
  </style>
</head>
<body>
  <div class="card">
    <h2>Create Student Account</h2>
    <p>Register a new student account for the learning portal.</p>

    <?php if ($message !== ''): ?>
      <div class="msg"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post" action="">
      <div class="field">
        <label>Full Name</label>
        <input type="text" name="full_name" required>
      </div>
      <div class="field">
        <label>Email</label>
        <input type="email" name="email" required>
      </div>
      <div class="field">
        <label>Mobile Number</label>
        <input type="text" name="mobile" required>
      </div>
      <div class="field">
        <label>Password</label>
        <input type="password" name="password" required>
      </div>
      <div class="field">
        <label>Confirm Password</label>
        <input type="password" name="confirm_password" required>
      </div>
      <button type="submit" name="register">Register</button>
    </form>

    <div class="link">
      <a href="../Acadamin.php">Back to login</a>
    </div>
  </div>

  <?php if ($registeredAccount): ?>
    <script>
      (function() {
        try {
          const newAccount = <?php echo json_encode($registeredAccount, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
          const raw = localStorage.getItem('ggs3:accounts');
          let accounts = raw ? JSON.parse(raw) : [];
          const exists = accounts.some(function(account) {
            return (account.email && account.email.toLowerCase() === newAccount.email.toLowerCase()) ||
              (account.mobile && account.mobile === newAccount.mobile);
          });
          if (!exists) {
            accounts.push(newAccount);
            localStorage.setItem('ggs3:accounts', JSON.stringify(accounts));
          }
        } catch (error) {
          console.error('Registration sync failed:', error);
        }
      })();
    </script>
  <?php endif; ?>
</body>
</html>
<?php
session_start();
include 'db.php';

$error = '';

if(isset($_POST['login'])){
  $u = $_POST['username'];
  $p = $_POST['password'];

  // Try to find the user
  $q = mysqli_query($conn,"SELECT * FROM admin WHERE username='$u'");

  // SELF-HEALING: If table doesn't exist, create it on the fly
  if(!$q && mysqli_errno($conn) == 1146){
      // 1. Create Table
      mysqli_query($conn, "CREATE TABLE IF NOT EXISTS admin (
          id INT AUTO_INCREMENT PRIMARY KEY,
          username VARCHAR(50) NOT NULL UNIQUE,
          password VARCHAR(255) NOT NULL
      )");
      
      // 2. Create Default User
      $pass = password_hash('admin123', PASSWORD_DEFAULT);
      mysqli_query($conn, "INSERT INTO admin (username, password) VALUES ('admin', '$pass')");
      
      // 3. Retry the query
      $q = mysqli_query($conn,"SELECT * FROM admin WHERE username='$u'");
      $error = "System initialized! Table created. Please click Login again.";
  }

  if($q){
            $row = mysqli_fetch_assoc($q);
            if ($row) {
                    $stored = $row['password'] ?? '';

                    // 1) Standard bcrypt hash
                    if (password_verify($p, $stored)) {
                            $_SESSION['admin'] = $u;
                            header("Location: index.php");
                            exit();
                    }

                    // 2) Plaintext stored password (legacy) — migrate to bcrypt
                    if ($p === $stored) {
                            $newHash = password_hash($p, PASSWORD_DEFAULT);
                            $id = intval($row['id'] ?? 0);
                            if ($id) mysqli_query($conn, "UPDATE admin SET password='" . mysqli_real_escape_string($conn, $newHash) . "' WHERE id={$id}");
                            $_SESSION['admin'] = $u;
                            header("Location: index.php");
                            exit();
                    }

                    // 3) MD5 legacy hash — migrate to bcrypt on successful match
                    if (md5($p) === $stored) {
                            $newHash = password_hash($p, PASSWORD_DEFAULT);
                            $id = intval($row['id'] ?? 0);
                            if ($id) mysqli_query($conn, "UPDATE admin SET password='" . mysqli_real_escape_string($conn, $newHash) . "' WHERE id={$id}");
                            $_SESSION['admin'] = $u;
                            header("Location: index.php");
                            exit();
                    }

                    if (empty($error)) $error = "Invalid username or password";
            } else {
                if (empty($error)) $error = "Invalid username or password";
            }
  } else {
      $error = "Database Error: " . mysqli_error($conn);
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Garden Greens</title>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .login-card {
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .login-header h2 {
            color: #2e7d32;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .login-header i {
            font-size: 50px;
            color: #2e7d32;
            margin-bottom: 10px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-size: 14px;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #2e7d32;
            outline: none;
        }

        .btn {
            background-color: #2e7d32;
            color: white;
            border: none;
            width: 100%;
            padding: 12px;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: #1b5e20;
        }

        .error-msg {
            background-color: #ffebee;
            color: #c62828;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <i class="fas fa-leaf"></i>
        <h2>Garden Greens Admin</h2>
    </div>

    <?php if($error != ''){ ?>
        <div class="error-msg"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Enter your username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
        </div>
        <button type="submit" name="login" class="btn">Login</button>
    </form>
</div>

</body>
</html>

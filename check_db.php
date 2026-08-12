<?php
// DIAGNOSTIC FILE - DELETE AFTER USE
// Upload this to your live server and open it in browser

echo "<h2>🔍 Database Connection Test</h2>";
echo "<style>body{font-family:Arial;padding:20px;} .ok{color:green;} .fail{color:red;} .info{background:#f0f0f0;padding:10px;border-radius:6px;margin:10px 0;}</style>";

echo "<div class='info'>";
echo "<b>PHP Version:</b> " . phpversion() . "<br>";
echo "<b>Server Software:</b> " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . "<br>";
echo "<b>Document Root:</b> " . ($_SERVER['DOCUMENT_ROOT'] ?? 'Unknown') . "<br>";
echo "</div>";

// Check if db.php exists
$db_path = __DIR__ . '/admin/db.php';
if (file_exists($db_path)) {
    echo "<p class='ok'>✅ admin/db.php found</p>";
    echo "<div class='info'><b>db.php content:</b><br><pre>" . htmlspecialchars(file_get_contents($db_path)) . "</pre></div>";
} else {
    echo "<p class='fail'>❌ admin/db.php NOT found at: $db_path</p>";
}

// Try to include db.php and test connection
echo "<h3>Testing DB Connection from db.php:</h3>";
try {
    ob_start();
    @include $db_path;
    $output = ob_get_clean();
    
    if (isset($conn) && $conn) {
        echo "<p class='ok'>✅ Database connected successfully!</p>";
        echo "<div class='info'>";
        echo "<b>DB Host:</b> " . mysqli_get_host_info($conn) . "<br>";
        $result = mysqli_query($conn, "SHOW TABLES");
        if ($result) {
            echo "<b>Tables found:</b><br>";
            while ($row = mysqli_fetch_array($result)) {
                echo "&nbsp;&nbsp;- " . $row[0] . "<br>";
            }
        }
        echo "</div>";
    } else {
        echo "<p class='fail'>❌ Connection failed. Error: " . mysqli_connect_error() . " (Code: " . mysqli_connect_errno() . ")</p>";
        if ($output) echo "<p>Output: " . htmlspecialchars($output) . "</p>";
    }
} catch (Exception $e) {
    echo "<p class='fail'>❌ Exception: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// Check file paths
echo "<h3>File Path Check:</h3>";
$files = [
    'admin/db.php',
    'Acadamin/registration.php',
    'Acadamin/slogin.php',
    'Acadamin/get_students.php',
];
foreach ($files as $f) {
    $full = __DIR__ . '/' . $f;
    if (file_exists($full)) {
        echo "<p class='ok'>✅ $f</p>";
    } else {
        echo "<p class='fail'>❌ MISSING: $f</p>";
    }
}

echo "<br><p style='color:orange;font-weight:bold;'>⚠️ DELETE this file (check_db.php) from your server after you're done!</p>";
?>

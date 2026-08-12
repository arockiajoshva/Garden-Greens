<?php
include 'db.php';

function fix_auto_increment($conn, $table) {
    echo "<h3>Checking table: $table</h3>";
    
    // 1. Check if table exists
    $check = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if(mysqli_num_rows($check) == 0){
        echo "Table '$table' does not exist. Skipping.<br>";
        return;
    }

    // 2. Add AUTO_INCREMENT to ID
    // We first modify the column to ensure it's INT
    // Then we add the primary key attribute if missing (though usually it is there, just not AI)
    // Then we modify it to be AUTO_INCREMENT
    
    // Attempt to make ID the primary key if it isn't (ignore error if it is)
    // mysqli_query($conn, "ALTER TABLE $table ADD PRIMARY KEY (id)");

    // Modify ID to be AUTO_INCREMENT
    $sql = "ALTER TABLE $table MODIFY id INT(11) NOT NULL AUTO_INCREMENT";
    
    if(mysqli_query($conn, $sql)){
        echo "<span style='color:green'>Success! Fixed AUTO_INCREMENT for $table.</span><br>";
    } else {
        echo "<span style='color:red'>Error fixing $table: " . mysqli_error($conn) . "</span><br>";
        
        // Detailed debugging
        if(mysqli_errno($conn) == 1068){ // Multiple primary keys detected
            echo "Attempting to drop primary key and recreate...<br>";
            mysqli_query($conn, "ALTER TABLE $table DROP PRIMARY KEY");
            mysqli_query($conn, "ALTER TABLE $table ADD PRIMARY KEY (id)");
            mysqli_query($conn, "ALTER TABLE $table MODIFY id INT(11) NOT NULL AUTO_INCREMENT");
            echo "Retried fix.<br>";
        }
    }
}

fix_auto_increment($conn, 'products');
fix_auto_increment($conn, 'banner');
fix_auto_increment($conn, 'new_arrivals');
fix_auto_increment($conn, 'offers');
fix_auto_increment($conn, 'admin'); // Just in case

echo "<br><hr><br>";
echo "<b>Database repair finished.</b> <a href='index.php'>Go back to Dashboard</a>";
?>

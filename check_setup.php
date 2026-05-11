<!DOCTYPE html>
<html>
<head>
    <title>System Diagnostics</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .success { color: green; }
        .error { color: red; font-weight: bold; }
        .warning { color: orange; }
    </style>
</head>
<body>
    <h1>Coffee Shop Diagnostic Tool</h1>
    
    <h2>1. PHP Environment</h2>
    <p>PHP Version: <?php echo phpversion(); ?></p>
    <p>PDO Driver: <?php echo class_exists('PDO') ? '<span class="success">Installed</span>' : '<span class="error">Missing</span>'; ?></p>
    <p>MySQL Driver: <?php echo in_array('mysql', PDO::getAvailableDrivers()) ? '<span class="success">Installed</span>' : '<span class="error">Missing</span>'; ?></p>

    <h2>2. Database Connection</h2>
    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "coffee_shop";
    $conn = null;

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "<p class='success'>✅ Connected to database '$dbname' successfully.</p>";
    } catch(PDOException $e) {
        echo "<p class='error'>❌ Connection failed: " . $e->getMessage() . "</p>";
        $conn = null;
    }
    ?>

    <h2>3. Table Check</h2>
    <?php if ($conn): ?>
        <ul>
        <?php
        $tables = ['users', 'products', 'orders', 'order_items', 'feedback'];
        foreach ($tables as $table) {
            try {
                $result = $conn->query("SELECT COUNT(*) FROM $table");
                if ($result) {
                    $count = $result->fetchColumn();
                    echo "<li>Table <strong>$table</strong>: <span class='success'>Exists</span> ($count rows)</li>";
                }
            } catch (Exception $e) {
                echo "<li>Table <strong>$table</strong>: <span class='error'>Missing or Error</span> (" . $e->getMessage() . ")</li>";
            }
        }
        ?>
        </ul>
        
        <h2>4. Admin User Check</h2>
        <?php
        try {
            // Check for admin user (assuming you might have one)
            // If you don't have a specific admin table, maybe check users table for admin role? 
            // Based on previous context, admin login is separate or hardcoded in API?
            // Actually admin_api.php had hardcoded login. 
            echo "<p>Admin logic uses separate API/Hardcoded credentials currently.</p>";
        } catch (Exception $e) {
            echo "<p class='error'>Error checking admin: " . $e->getMessage() . "</p>";
        }
        ?>

    <?php else: ?>
        <p class='warning'>Skipped table check due to connection failure.</p>
    <?php endif; ?>

    <h2>5. Session Test</h2>
    <?php
    if (session_start()) {
        echo "<p class='success'>✅ Session started successfully.</p>";
        $_SESSION['test'] = 'working';
    } else {
        echo "<p class='error'>❌ Session failed to start.</p>";
    }
    ?>
</body>
</html>


<?php

$host = "127.0.0.1";
$dbname = "student_db";
$username = "root";
$password = "";

try {

    $conn = new PDO(
        "mysql:host=$host;port=3306;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $conn->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    echo "Database connected successfully!";

} catch (PDOException $e) {

    die("Database connection failed: " . $e->getMessage());

}

?>

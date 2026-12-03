
<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        exit("Please enter a valid name and email.");
    }

    $sql = "INSERT INTO students (name, email, phone, course)
            VALUES (:name, :email, :phone, :course)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':phone' => $phone,
        ':course' => $course
    ]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">

<h2>Add New Student</h2>

<form method="POST">

    <input type="text" name="name"
           placeholder="Student Name" required>

    <input type="email" name="email"
           placeholder="Email Address" required>

    <input type="text" name="phone"
           placeholder="Phone Number">

    <input type="text" name="course"
           placeholder="Course">

    <button type="submit">Save Student</button>

</form>

<a href="index.php">Back to Home</a>

</div>

</body>
</html>

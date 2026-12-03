
<?php
require_once 'db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit("Invalid student ID.");
}

$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    exit("Student not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        exit("Please enter a valid name and email.");
    }

    $stmt = $conn->prepare(
        "UPDATE students
         SET name=?, email=?, phone=?, course=?
         WHERE id=?"
    );

    $stmt->execute([
        $name, $email, $phone, $course, $id
    ]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">

<h2>Edit Student</h2>

<form method="POST">

    <input type="text" name="name"
    value="<?= htmlspecialchars($student['name']) ?>" required>

    <input type="email" name="email"
    value="<?= htmlspecialchars($student['email']) ?>" required>

    <input type="text" name="phone"
    value="<?= htmlspecialchars($student['phone'] ?? '') ?>">

    <input type="text" name="course"
    value="<?= htmlspecialchars($student['course'] ?? '') ?>">

    <button type="submit">Update Student</button>

</form>

<a href="index.php">Back to Home</a>

</div>

</body>
</html>

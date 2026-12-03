
<?php
require_once 'db.php';

$stmt = $conn->query("SELECT * FROM students ORDER BY id DESC");
$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <link rel="stylesheet"
    href="assets/style.css">
</head>

<body>

<div class="container">

    <h1>Student Management System</h1>
    <p>AWS Three-Tier Web Application</p>

    <a class="btn" href="add_student.php">
        + Add New Student
    </a>

    <h2>Registered Students</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Course</th>
            <th>Action</th>
        </tr>

        <?php foreach ($students as $student): ?>
        <tr>
            <td><?= htmlspecialchars($student['id']) ?></td>
            <td><?= htmlspecialchars($student['name']) ?></td>
            <td><?= htmlspecialchars($student['email']) ?></td>
            <td><?= htmlspecialchars($student['phone'] ?? '') ?></td>
            <td><?= htmlspecialchars($student['course'] ?? '') ?></td>

            <td>
                <a href="edit_student.php?id=<?= $student['id'] ?>">
                    Edit
                </a>

                |

                <a href="delete_student.php?id=<?= $student['id'] ?>"
                   onclick="return confirm('Delete this student?')">
                    Delete
                </a>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>

</div>

</body>
</html>

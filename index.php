<?php
// index.php — list students
require 'db.php';

// Fetch all students
$stmt = $conn->query("SELECT id, name, email, course FROM students");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Student List</title>
</head>
<body>
    <h1>Student List</h1>

    <p><a href="add.php">Add New Student</a></p>

    <?php if (!empty($_SESSION['flash'])): ?>
        <p style="color:green;"><?= htmlspecialchars($_SESSION['flash']); ?></p>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Actions</th>
        </tr>
        <?php if (count($students) === 0): ?>
            <tr><td colspan="5">No students found.</td></tr>
        <?php else: ?>
            <?php foreach ($students as $s): ?>
                <tr>
                    <td><?= htmlspecialchars($s['id']) ?></td>
                    <td><?= htmlspecialchars($s['name']) ?></td>
                    <td><?= htmlspecialchars($s['email']) ?></td>
                    <td><?= htmlspecialchars($s['course']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= urlencode($s['id']) ?>">Edit</a> |
                        <form method="POST" action="delete.php" style="display:inline" onsubmit="return confirm('Delete this student?');">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($s['id']) ?>">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</body>
</html>

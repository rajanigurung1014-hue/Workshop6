<?php
// edit.php — update student
require 'db.php';

$id = $_GET['id'] ?? null;
if ($id === null || !ctype_digit($id)) {
    echo "Invalid student ID.";
    exit;
}

// Fetch existing student via prepared statement
$stmt = $conn->prepare("SELECT id, name, email, course FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    echo "Student not found.";
    exit;
}

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $course = trim($_POST['course'] ?? "");

    if ($name === "" || $email === "" || $course === "") {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email.";
    } else {
        // Prepared statement per security requirement
        $update = $conn->prepare("UPDATE students SET name = ?, email = ?, course = ? WHERE id = ?");
        $update->execute([$name, $email, $course, $id]);
        $success = "Student updated successfully.";

        // Refresh data
        $stmt = $conn->prepare("SELECT id, name, email, course FROM students WHERE id = ?");
        $stmt->execute([$id]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Student</title>
</head>
<body>
    <h1>Edit Student</h1>
    <p><a href="index.php">Back to List</a></p>

    <?php if ($error): ?><p style="color:red;"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <?php if ($success): ?><p style="color:green;"><?= htmlspecialchars($success) ?></p><?php endif; ?>

    <form method="POST" action="edit.php?id=<?= urlencode($student['id']) ?>">
        <p>
            <label>Name:</label><br>
            <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>
        </p>
        <p>
            <label>Email:</label><br>
            <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>
        </p>
        <p>
            <label>Course:</label><br>
            <input type="text" name="course" value="<?= htmlspecialchars($student['course']) ?>" required>
        </p>
        <button type="submit">Update Student</button>
    </form>
</body>
</html>


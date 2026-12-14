<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['staff_id']) || strtolower($_SESSION['position']) !== 'admin') {
    header("Location: dashboard.php");
    exit();}

    $message = "";
$editStudent = null;

// delete id
if (isset($_GET['delete_id'])) {
    $deleteId = (int)$_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM students WHERE student_id = ?");
    $stmt->execute([$deleteId]);
    $message = "Student deleted successfully.";
}

// add or update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['fullName']);
    $section_id = (int)$_POST['section_id'];
    $student_id = $_POST['student_id'] ?? '';

    if (!empty($fullName) && !empty($section_id)) {
        if (!empty($student_id)) {
            // update student
            $stmt = $pdo->prepare("UPDATE students SET fullName = ?, section_id = ? WHERE student_id = ?");
            $stmt->execute([$fullName, $section_id, (int)$student_id]);
            $message = "Student updated successfully!";
        } else {
            // add new student
            $stmt = $pdo->prepare("INSERT INTO students (fullName, section_id) VALUES (?, ?)");
            $stmt->execute([$fullName, $section_id]);
            $message = "New student added successfully!";
        }
    }
}

// load student data
if (isset($_GET['edit_id'])) {
    $stmt = $pdo->prepare("SELECT student_id, fullName, section_id FROM students WHERE student_id = ?");
    $stmt->execute([(int)$_GET['edit_id']]);
    $editStudent = $stmt->fetch();
}

// get all sections
$sections = $pdo->query("SELECT section_id, year_section, course_name FROM sections ORDER BY year_section, course_name")->fetchAll();

// get all students with their name and section
$studentsList = $pdo->query("
    SELECT s.student_id, s.fullName, sec.year_section, sec.course_name
    FROM students s
    JOIN sections sec ON s.section_id = sec.section_id
    ORDER BY sec.year_section, sec.course_name, s.fullName ASC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Students - Attendance Monitoring System</title>
    <link rel="stylesheet" href="students.css?v=2">
</head>
<body>

    <p><a href="dashboard.php">&larr; Back to Dashboard</a></p>
    <h2><?= $editStudent ? "Edit Student" : "Add New Student" ?></h2>

    <?php if (!empty($message)): ?>
        <p style="color: green; font-weight: bold;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <!-- add / edit section -->
    <form method="POST" action="students.php">
        <input type="hidden" name="student_id" value="<?= $editStudent['student_id'] ?? '' ?>">

        <label>Student Full Name:</label><br>
        <input type="text" name="fullName" value="<?= htmlspecialchars($editStudent['fullName'] ?? '') ?>" placeholder="e.g., Juan Dela Cruz" required><br><br>

        <label>Year & Section:</label><br>
        <select name="section_id" required>
            <option value="">-- Select Section --</option>
            <?php foreach ($sections as $sec): ?>
                <option value="<?= $sec['section_id'] ?>" <?= (($editStudent['section_id'] ?? '') == $sec['section_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($sec['year_section'] . ' - ' . $sec['course_name']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <button type="submit"><?= $editStudent ? "Update Student" : "Add Student" ?></button>
        <?php if ($editStudent): ?>
            <a href="students.php" style="margin-left: 10px;">Cancel Edit</a>
        <?php endif; ?>
    </form>

    <hr>

    <!-- student table -->
    <h3>Enrolled Students</h3>
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Student ID</th>
                <th>Full Name</th>
                <th>Year & Section</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($studentsList) > 0): ?>
                <?php foreach ($studentsList as $stu): ?>
                    <tr>
                        <td><?= htmlspecialchars($stu['student_id']) ?></td>
                        <td><?= htmlspecialchars($stu['fullName']) ?></td>
                        <td><?= htmlspecialchars($stu['year_section'] . ' - ' . $stu['course_name']) ?></td>
                        <td>
                            <a href="students.php?edit_id=<?= $stu['student_id'] ?>">Edit</a> | 
                            <a href="students.php?delete_id=<?= $stu['student_id'] ?>" 
                               onclick="return confirm('Delete this student?');" 
                               style="color: red;">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">No students registered yet. Make sure you add a section first!</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
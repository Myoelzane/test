<?php
session_start();
require_once 'db.php';

// only admin
if (!isset($_SESSION['staff_id']) || strtolower($_SESSION['position']) !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

$message = "";
$editSection = null;

//  delete
if (isset($_GET['delete_id'])) {
    $deleteId = (int)$_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM sections WHERE section_id = ?");
    $stmt->execute([$deleteId]);
    $message = "Section deleted successfully.";
}

// add or update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $year_section = trim($_POST['year_section']);
    $course_name = trim($_POST['course_name']);
    $section_id = $_POST['section_id'] ?? '';

    if (!empty($year_section) && !empty($course_name)) {
        if (!empty($section_id)) {
            // update
            $stmt = $pdo->prepare("UPDATE sections SET year_section = ?, course_name = ? WHERE section_id = ?");
            $stmt->execute([$year_section, $course_name, (int)$section_id]);
            $message = "Section updated successfully!";
        } else {
            // add
            $stmt = $pdo->prepare("INSERT INTO sections (year_section, course_name) VALUES (?, ?)");
            $stmt->execute([$year_section, $course_name]);
            $message = "New section added successfully!";
        }
    }
}

// load section data
if (isset($_GET['edit_id'])) {
    $stmt = $pdo->prepare("SELECT section_id, year_section, course_name FROM sections WHERE section_id = ?");
    $stmt->execute([(int)$_GET['edit_id']]);
    $editSection = $stmt->fetch();
}

// get all sections
$sectionsList = $pdo->query("SELECT section_id, year_section, course_name FROM sections ORDER BY year_section, course_name ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Sections - Attendance Monitoring System</title>
    <link rel="stylesheet" href="sections.css?v=3">
</head>
<body>

    <p><a href="dashboard.php">&larr; Back to Dashboard</a></p>
    <h2><?= $editSection ? "Edit Section" : "Add Section" ?></h2>

    <?php if (!empty($message)): ?>
        <p style="color: white; font-weight: bold;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <!-- add / edit section -->
    <form method="POST" action="sections.php">
        <input type="hidden" name="section_id" value="<?= $editSection['section_id'] ?? '' ?>">

        <label>Year & Section:</label><br>
        <input type="text" name="year_section" value="<?= htmlspecialchars($editSection['year_section'] ?? '') ?>" placeholder="e.g., 101A" required><br><br>

        <label>Course Name:</label><br>
        <input type="text" name="course_name" value="<?= htmlspecialchars($editSection['course_name'] ?? '') ?>" placeholder="e.g., BSCS" required><br><br>

        <button type="submit"><?= $editSection ? "Update" : "Add" ?></button>
        <?php if ($editSection): ?>
            <a href="sections.php" style="margin-left: 10px;">Cancel Edit</a>
        <?php endif; ?>
    </form>

    <hr>

    <!-- sections table-->
    <h3>Sections</h3>
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Section ID</th>
                <th>Year & Section</th>
                <th>Course Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($sectionsList) > 0): ?>
                <?php foreach ($sectionsList as $sec): ?>
                    <tr>
                        <td><?= htmlspecialchars($sec['section_id']) ?></td>
                        <td><?= htmlspecialchars($sec['year_section']) ?></td>
                        <td><?= htmlspecialchars($sec['course_name']) ?></td>
                        <td>
                            <a href="sections.php?edit_id=<?= $sec['section_id'] ?>">Edit</a> | 
                            <a href="sections.php?delete_id=<?= $sec['section_id'] ?>" 
                               onclick="return confirm('Delete this section?');" 
                               style="color: red;">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">No sections added yet.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>

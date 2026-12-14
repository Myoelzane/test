<?php
session_start();
require_once 'db.php';

//only admins
if (!isset($_SESSION['staff_id']) || strtolower($_SESSION['position']) !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

$message = "";
$editSchedule = null;

// delete
if (isset($_GET['delete_id'])) {
    $deleteId = (int)$_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM schedules WHERE schedule_id = ?");
    $stmt->execute([$deleteId]);
    $message = "Schedule deleted successfully.";
}

// add or update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $section_id = (int)$_POST['section_id'];
    $staff_id = (int)$_POST['staff_id'];
    $subject_name = trim($_POST['subject_name']);
    $day_of_week = $_POST['day_of_week'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $schedule_id = $_POST['schedule_id'] ?? '';

    if (!empty($section_id) && !empty($staff_id) && !empty($subject_name) && !empty($day_of_week)) {
        if (!empty($schedule_id)) {
            // update
            $stmt = $pdo->prepare("
                UPDATE schedules 
                SET section_id = ?, staff_id = ?, subject_name = ?, day_of_week = ?, start_time = ?, end_time = ? 
                WHERE schedule_id = ?
            ");
            $stmt->execute([$section_id, $staff_id, $subject_name, $day_of_week, $start_time, $end_time, (int)$schedule_id]);
            $message = "Schedule updated successfully!";
        } else {
            // add
            $stmt = $pdo->prepare("
                INSERT INTO schedules (section_id, staff_id, subject_name, day_of_week, start_time, end_time) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$section_id, $staff_id, $subject_name, $day_of_week, $start_time, $end_time]);
            $message = "New class schedule added successfully!";
        }
    }
}

// load data
if (isset($_GET['edit_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM schedules WHERE schedule_id = ?");
    $stmt->execute([(int)$_GET['edit_id']]);
    $editSchedule = $stmt->fetch();
}

$sections = $pdo->query("SELECT section_id, year_section, course_name FROM sections ORDER BY year_section, course_name ASC")->fetchAll();
$teachers = $pdo->query("SELECT staff_id, fullName, position FROM staff WHERE LOWER(position) = 'teacher' ORDER BY fullName ASC")->fetchAll();

$schedulesList = $pdo->query("
    SELECT sc.schedule_id, sc.subject_name, sc.day_of_week, sc.start_time, sc.end_time,
           sec.year_section, sec.course_name, st.fullName AS teacher_name
    FROM schedules sc
    JOIN sections sec ON sc.section_id = sec.section_id
    JOIN staff st ON sc.staff_id = st.staff_id
    ORDER BY FIELD(sc.day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), sc.start_time ASC
")->fetchAll();

$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Schedules - Attendance Monitoring System</title>
    <link rel="stylesheet" href="schedules.css?v=2">
</head>
<body>

    <p><a href="dashboard.php">&larr; Back to Dashboard</a></p>
    <h2><?= $editSchedule ? "Edit Class Schedule" : "Add New Class Schedule" ?></h2>

    <?php if (!empty($message)): ?>
        <p style="color: green; font-weight: bold;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <!-- add or edit -->
    <form method="POST" action="schedules.php">
        <input type="hidden" name="schedule_id" value="<?= $editSchedule['schedule_id'] ?? '' ?>">

        <label>Year & Section:</label><br>
        <select name="section_id" required>
            <option value="">-- Select Section --</option>
            <?php foreach ($sections as $sec): ?>
                <option value="<?= $sec['section_id'] ?>" <?= (($editSchedule['section_id'] ?? '') == $sec['section_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($sec['year_section'] . ' - ' . $sec['course_name']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Assigned Teacher:</label><br>
        <select name="staff_id" required>
            <option value="">-- Select Teacher --</option>
            <?php foreach ($teachers as $t): ?>
                <option value="<?= $t['staff_id'] ?>" <?= (($editSchedule['staff_id'] ?? '') == $t['staff_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($t['fullName']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Subject Name:</label><br>
        <input type="text" name="subject_name" value="<?= htmlspecialchars($editSchedule['subject_name'] ?? '') ?>" placeholder="e.g., Mathematics 10" required><br><br>

        <label>Day of Week:</label><br>
        <select name="day_of_week" required>
            <option value="">-- Select Day --</option>
            <?php foreach ($days as $day): ?>
                <option value="<?= $day ?>" <?= (($editSchedule['day_of_week'] ?? '') === $day) ? 'selected' : '' ?>>
                    <?= $day ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Start Time:</label><br>
        <input type="time" name="start_time" value="<?= htmlspecialchars($editSchedule['start_time'] ?? '') ?>" required><br><br>

        <label>End Time:</label><br>
        <input type="time" name="end_time" value="<?= htmlspecialchars($editSchedule['end_time'] ?? '') ?>" required><br><br>

        <button type="submit"><?= $editSchedule ? "Update Schedule" : "Add Schedule" ?></button>
        <?php if ($editSchedule): ?>
            <a href="schedules.php" style="margin-left: 10px;">Cancel Edit</a>
        <?php endif; ?>
    </form>

    <hr>

    <!-- schedules table -->
    <h3>All Class Schedules</h3>
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Day</th>
                <th>Time</th>
                <th>Subject</th>
                <th>Year & Section</th>
                <th>Teacher</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($schedulesList) > 0): ?>
                <?php foreach ($schedulesList as $sc): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($sc['day_of_week']) ?></strong></td>
                        <td><?= htmlspecialchars(date('h:i A', strtotime($sc['start_time'])) . ' - ' . date('h:i A', strtotime($sc['end_time']))) ?></td>
                        <td><?= htmlspecialchars($sc['subject_name']) ?></td>
                        <td><?= htmlspecialchars($sc['year_section'] . ' - ' . $sc['course_name']) ?></td>
                        <td><?= htmlspecialchars($sc['teacher_name']) ?></td>
                        <td>
                            <a href="schedules.php?edit_id=<?= $sc['schedule_id'] ?>">Edit</a> | 
                            <a href="schedules.php?delete_id=<?= $sc['schedule_id'] ?>" 
                               onclick="return confirm('Delete this schedule?');" 
                               style="color: red;">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">No class schedules added yet. Add sections and teachers first!</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>

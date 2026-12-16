<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['staff_id'])) {
    header("Location: login.php");
    exit();
}

$staff_id = $_SESSION['staff_id'];
$position = $_SESSION['position'];
$message = "";

$selected_schedule = $_GET['schedule_id'] ?? ($_POST['schedule_id'] ?? '');
$selected_date = $_GET['date'] ?? ($_POST['date'] ?? date('Y-m-d'));

// checks the position if they're an admin or staff then gathers specific values for their postion
if ($position === 'Admin' || $position === 'Staff') {
    $stmt = $pdo->query("
        SELECT sc.schedule_id, sc.subject_name, sc.day_of_week, sc.start_time, sec.year_section, sec.course_name
        FROM schedules sc
        JOIN sections sec ON sc.section_id = sec.section_id
        ORDER BY sc.day_of_week, sc.start_time
    ");
    $schedules = $stmt->fetchAll();
} else {                      //for teachers
    $stmt = $pdo->prepare("
        SELECT sc.schedule_id, sc.subject_name, sc.day_of_week, sc.start_time, sec.year_section, sec.course_name
        FROM schedules sc
        JOIN sections sec ON sc.section_id = sec.section_id
        WHERE sc.staff_id = ?
        ORDER BY sc.day_of_week, sc.start_time
    ");
    $stmt->execute([$staff_id]);
    $schedules = $stmt->fetchAll();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($selected_schedule) && isset($_POST['status'])) {
    $currentTime = date('H:i:s');

     $sql = "INSERT INTO attendance_log (student_id, schedule_id, date, time_in, status)
            VALUES (?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE 
                status = VALUES(status), 
                time_in = IF(VALUES(status) IN ('Present', 'Late'), COALESCE(time_in, VALUES(time_in)), NULL)";
    $stmt = $pdo->prepare($sql);

    foreach ($_POST['status'] as $student_id => $status) {
        $timeIn = ($status === 'Present' || $status === 'Late') ? $currentTime : null;
        $stmt->execute([(int)$student_id, (int)$selected_schedule, $selected_date, $timeIn, $status]);
    }
    $message = "Attendance saved successfully for " . htmlspecialchars($selected_date) . "!";
}

$students = [];
if (!empty($selected_schedule)) {
    // verify teacher owns this schedule (unless admin or staff)
    $checkSql = ($position === 'Admin' || $position === 'Staff')
        ? "SELECT section_id FROM schedules WHERE schedule_id = ?"
        : "SELECT section_id FROM schedules WHERE schedule_id = ? AND staff_id = ?";
    $checkStmt = $pdo->prepare($checkSql);
    ($position === 'Admin' || $position === 'Staff')
        ? $checkStmt->execute([$selected_schedule])
        : $checkStmt->execute([$selected_schedule, $staff_id]);
    $schedRow = $checkStmt->fetch();

    if ($schedRow) {
        $stuStmt = $pdo->prepare("
            SELECT s.student_id, s.fullName, al.status, al.time_in
            FROM students s
            LEFT JOIN attendance_log al 
                ON s.student_id = al.student_id 
                AND al.schedule_id = ? 
                AND al.date = ?
            WHERE s.section_id = ?
            ORDER BY s.fullName ASC
        ");
        $stuStmt->execute([$selected_schedule, $selected_date, $schedRow['section_id']]);
        $students = $stuStmt->fetchAll();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="attendance.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Attendance - Attendance Monitoring System</title>
</head>
<body>
    <p><a href="dashboard.php">&larr; Back to Dashboard</a></p>
    <h2>Subject Attendance Sheet</h2>

    <?php if (!empty($message)): ?>
        <p style="color: White; font-weight: bold;"><?= $message ?></p>
    <?php endif; ?>

    <form method="GET" action="attendance.php">
        <label><strong>Class / Subject:</strong></label>
        <select name="schedule_id" required>
            <option value="">-- Choose Subject --</option>
            <?php foreach ($schedules as $sc): ?>
                <option value="<?= $sc['schedule_id'] ?>" <?= ($selected_schedule == $sc['schedule_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($sc['year_section'] . ' - ' . $sc['course_name'] . ' | ' . $sc['subject_name'] . ' (' . $sc['day_of_week'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label style="margin-left: 15px;"><strong>Date:</strong></label>
        <input type="date" name="date" value="<?= htmlspecialchars($selected_date) ?>" required>

        <button type="submit" style="margin-left: 10px;">Load Students</button>
    </form>

    <!-- mark student sttendance -->
    <?php if (!empty($selected_schedule)): ?>
        <?php if (count($students) > 0): ?>
            <form method="POST" action="attendance.php?schedule_id=<?= urlencode($selected_schedule) ?>&date=<?= urlencode($selected_date) ?>">
                <input type="hidden" name="schedule_id" value="<?= htmlspecialchars($selected_schedule) ?>">
                <input type="hidden" name="date" value="<?= htmlspecialchars($selected_date) ?>">

                <table border="1" cellpadding="8">
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Time In</th>
                            <th>Attendance Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $stu): ?>
                            <?php $currentStatus = $stu['status'] ?? 'Present'; ?>
                            <tr>
                                <td><?= htmlspecialchars($stu['fullName']) ?></td>
                                <td><?= $stu['time_in'] ? htmlspecialchars(date('h:i A', strtotime($stu['time_in']))) : '-' ?></td>
                                <td>
                                    <?php foreach (['Present', 'Late', 'Absent', 'Excused'] as $opt): ?>
                                        <label style="margin-right: 14px;">
                                            <input type="radio" name="status[<?= $stu['student_id'] ?>]" value="<?= $opt ?>" <?= ($currentStatus === $opt) ? 'checked' : '' ?>>
                                            <?= $opt ?>
                                        </label>
                                    <?php endforeach; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <button type="submit" style="margin-top: 15px; padding: 10px 20px;">Save Attendance</button>
            </form>
        <?php else: ?>
            <p>No students are enrolled in this section yet.</p>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>
<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['staff_id'])) {
    header("Location: login.php");
    exit();
}

$staff_id = $_SESSION['staff_id'];
$fullName = $_SESSION['fullName'];
$position = $_SESSION['position'];
$today = date('l'); // gets current date

//quick summary
$totalStudents = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalSections = $pdo->query("SELECT COUNT(*) FROM sections")->fetchColumn();

//for teachers
if ($position == 'Teacher') {
    $stuCountStmt = $pdo->prepare("SELECT COUNT(DISTINCT s.student_id) 
                    FROM students s
                    JOIN schedules sc ON s.section_id = sc.section_id 
                    WHERE sc.staff_id = ?");

                    $stuCountStmt->execute([$staff_id]);
                    $totalStudent = $stuCountStmt->fetchColumn();

                    $secStmt = $pdo->prepare("SELECT COUNT(DISTINCT section_id) FROM schedules WHERE staff_id = ?");
                    $secStmt->execute([$staff_id]);
                    $totalSections = $secStmt->fetchColumn();

} else {
    $totalStudents = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
    $totalSections = $pdo->query("SELECT COUNT(*) FROM sections")->fetchColumn();
}

// get today's schedules
if ($position === 'Admin' || $position === 'Staff') {
    $stmt = $pdo->prepare("
        SELECT sc.schedule_id, sc.subject_name, sc.start_time, sc.end_time, 
        sec.year_section, sec.course_name, st.fullName AS teacher_name
        FROM schedules sc
        JOIN sections sec ON sc.section_id = sec.section_id
        JOIN staff st ON sc.staff_id = st.staff_id
        WHERE sc.day_of_week = ?
        ORDER BY sc.start_time ASC
    ");
    $stmt->execute([$today]);
} else {
    $stmt = $pdo->prepare("
        SELECT sc.schedule_id, sc.subject_name, sc.start_time, sc.end_time, 
        sec.year_section, sec.course_name, st.fullName AS teacher_name
        FROM schedules sc
        JOIN sections sec ON sc.section_id = sec.section_id
        JOIN staff st ON sc.staff_id = st.staff_id
        WHERE sc.day_of_week = ? AND sc.staff_id = ?
        ORDER BY sc.start_time ASC
    ");
    $stmt->execute([$today, $staff_id]);
}

$todaySchedules = $stmt->fetchAll();

// teachers schedule
$weeklySchedules = [];
if ($position === 'Teacher') {
    $weekStmt = $pdo->prepare("
        SELECT sc.schedule_id, sc.day_of_week, sc.subject_name, sc.start_time, sc.end_time, 
        sec.year_section, sec.course_name
        FROM schedules sc
        JOIN sections sec ON sc.section_id = sec.section_id
        WHERE sc.staff_id = ?
        ORDER BY FIELD(sc.day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'), sc.start_time ASC
    ");
    $weekStmt->execute([$staff_id]);
    $weeklySchedules = $weekStmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Attendance Monitoring System</title>
    <link rel="stylesheet" href="dashboard.css?v=3">
</head>
<body>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h2>Welcome, <?= htmlspecialchars($fullName) ?>!</h2>
            <p>Role: <strong><?= htmlspecialchars(ucfirst($position)) ?></strong> | Today is <strong><?= htmlspecialchars($today . ', ' . date('F j, Y')) ?></strong></p>
        </div>
        <div>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <nav>
        <?php if ($position === 'Admin'): ?>
            <a href="staff.php" style="margin-right: 15px;">Manage Staff</a>
            <a href="sections.php" style="margin-right: 15px;">Manage Sections</a>
            <a href="students.php" style="margin-right: 15px;">Manage Students</a>
            <a href="schedules.php" style="margin-right: 15px;">Manage Schedules</a>
        <?php endif; ?>
        <a href="attendance.php">Take Attendance</a>
    </nav>

    <!--summary part -->
    <div style="display: flex; gap: 20px; margin-bottom: 25px;">
        <div style="background: #fff; padding: 20px; border-radius: 6px; flex: 1;">
            <h3><?= ($position === 'teacher') ? 'My Students' : 'Total Students' ?></h3>
           <p class="stat-number" style="font-size: 24px; font-weight: bold;">
  <?= $totalStudents ?>
</p>
        </div>
        <div style="background: #fff; padding: 20px; border-radius: 6px; flex: 1;">
            <h3><?= ($position === 'teacher') ? 'My Sections' : 'Total Sections' ?></h3>
            <p style="font-size: 24px; font-weight: bold;"><?= $totalSections ?></p>
        </div>
        <div style="background: #fff; padding: 20px; border-radius: 6px; flex: 1;">
            <h3>Classes Today (<?= $today ?>)</h3>
            <p style="font-size: 24px; font-weight: bold;"><?= count($todaySchedules) ?></p>
        </div>
    </div>

    <!-- today's classe schedule -->
     <h3 class="schedule-title"><?= ($position === 'Teacher') ? 'My Classes Today (' . htmlspecialchars($today) . ')' : 'Today\'s School Schedules (' . htmlspecialchars($today) . ')' ?></h3>
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Time</th>
                <th>Subject</th>
                <th>Year & Course</th>
                <?php if ($position !== 'Teacher'): ?>
                    <th>Teacher</th>
                <?php endif; ?>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($todaySchedules) > 0): ?>
                <?php foreach ($todaySchedules as $sched): ?>
                    <tr>
                        <td><?= htmlspecialchars(date('h:i A', strtotime($sched['start_time'])) . ' - ' . date('h:i A', strtotime($sched['end_time']))) ?></td>
                        <td><?= htmlspecialchars($sched['subject_name']) ?></td>
                        <td><?= htmlspecialchars($sched['year_section'] . ' - ' . $sched['course_name']) ?></td>
                        <?php if ($position !== 'Teacher'): ?>
                            <td><?= htmlspecialchars($sched['teacher_name']) ?></td>
                        <?php endif; ?>
                        <td>
                            <a href="attendance.php?schedule_id=<?= $sched['schedule_id'] ?>">Open Attendance</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="<?= ($position !== 'Teacher') ? 5 : 4 ?>">No classes scheduled for <?= htmlspecialchars($today) ?>.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- teacher's weekly schedule (Only for teachers) -->
    <?php if ($position === 'Teacher'): ?>
        <br>
        <h3 class="weekly-schedule-title">My Full Weekly Schedule</h3>
        <table border="1" cellpadding="8">
            <thead>
                <tr>
                    <th>Day</th>
                    <th>Time</th>
                    <th>Subject</th>
                    <th>Year & Course</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($weeklySchedules) > 0): ?>
                    <?php foreach ($weeklySchedules as $w): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($w['day_of_week']) ?></strong></td>
                            <td><?= htmlspecialchars(date('h:i A', strtotime($w['start_time'])) . ' - ' . date('h:i A', strtotime($w['end_time']))) ?></td>
                            <td><?= htmlspecialchars($w['subject_name']) ?></td>
                            <td><?= htmlspecialchars($w['year_section'] . ' - ' . $w['course_name']) ?></td>
                            <td>
                                <a href="attendance.php?schedule_id=<?= $w['schedule_id'] ?>">Open Attendance</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">You have not been assigned any class schedules yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>

</body>
</html>


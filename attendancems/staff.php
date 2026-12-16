<?php
session_start();
require_once 'db.php';

//admin
if (!isset($_SESSION['staff_id']) || strtolower($_SESSION['position']) !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

$message = "";
$editUser = null;

//delete
if (isset($_GET['delete_id'])) {
    $deleteId = (int)$_GET['delete_id'];
    if ($deleteId !== (int)$_SESSION['staff_id']) { // Prevent admin from deleting their own account
        $stmt = $pdo->prepare("DELETE FROM staff WHERE staff_id = ?");
        $stmt->execute([$deleteId]);
        $message = "Staff member deleted successfully.";
    } else {
        $message = "You cannot delete your own active account.";
    }
}

//app or update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['fullName']);
    $position = $_POST['position'];
    $password = $_POST['password'];
    $staff_id = $_POST['staff_id'] ?? '';

    if (!empty($fullName) && !empty($position)) {
        if (!empty($staff_id)) {
            //update
            if (!empty($password)) {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE staff SET fullName = ?, position = ?, password = ? WHERE staff_id = ?");
                $stmt->execute([$fullName, $position, $hashed, (int)$staff_id]);
            } else {
                $stmt = $pdo->prepare("UPDATE staff SET fullName = ?, position = ? WHERE staff_id = ?");
                $stmt->execute([$fullName, $position, (int)$staff_id]);
            }
            $message = "Staff updated successfully!";
        } else {
            // add
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO staff (fullName, password, position) VALUES (?, ?, ?)");
            $stmt->execute([$fullName, $hashed, $position]);
            $message = "New staff member added successfully!";
        }
    }
}

// load data
if (isset($_GET['edit_id'])) {
    $stmt = $pdo->prepare("SELECT staff_id, fullName, position FROM staff WHERE staff_id = ?");
    $stmt->execute([(int)$_GET['edit_id']]);
    $editUser = $stmt->fetch();
}

// get all staff
$staffList = $pdo->query("SELECT staff_id, fullName, position FROM staff ORDER BY fullName ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Staff & Teachers - Attendance Monitoring System</title>
    <link rel="stylesheet" href="staff.css">
</head>
<body>

    <p><a href="dashboard.php"  class="back-button">&larr; Back to Dashboard</a></p>
    <h2><?= $editUser ? "Edit Staff / Teacher" : "Add New Staff / Teacher" ?></h2>

    <?php if (!empty($message)): ?>
        <p style="color: white; font-weight: bold;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <!-- add or edit -->
    <form method="POST" action="staff.php">
        <input type="hidden" name="staff_id" value="<?= $editUser['staff_id'] ?? '' ?>">

        <label>Full Name:</label><br>
        <input type="text" name="fullName" value="<?= htmlspecialchars($editUser['fullName'] ?? '') ?>" placeholder="e.g., Maria Santos" required><br><br>

        <label>Position / Role:</label><br>
        <select name="position" required>
            <option value="Teacher" <?= (strtolower($editUser['position'] ?? '') === 'teacher') ? 'selected' : '' ?>>Teacher</option>
            <option value="Staff" <?= (strtolower($editUser['position'] ?? '') === 'staff') ? 'selected' : '' ?>>Staff</option>
            <option value="Admin" <?= (strtolower($editUser['position'] ?? '') === 'admin') ? 'selected' : '' ?>>Admin</option>
        </select><br><br>

        <label>Password <?= $editUser ? "(Leave blank to keep current password)" : "" ?>:</label><br>
        <input type="password" name="password" <?= $editUser ? "" : "required" ?>><br><br>

        <button type="submit"><?= $editUser ? "Update Account" : "Add Account" ?></button>
        <?php if ($editUser): ?>
            <a href="staff.php" style="margin-left: 10px;">Cancel Edit</a>
        <?php endif; ?>
    </form>

    <hr>

    <!-- staff table-->
    <h3>All Registered Staff & Teachers</h3>
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Staff ID</th>
                <th>Full Name</th>
                <th>Position</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($staffList) > 0): ?>
                <?php foreach ($staffList as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['staff_id']) ?></td>
                        <td><?= htmlspecialchars($row['fullName']) ?></td>
                        <td><?= htmlspecialchars(ucfirst($row['position'])) ?></td>
                        <td>
                            <a href="staff.php?edit_id=<?= $row['staff_id'] ?>">Edit</a> | 
                            <a href="staff.php?delete_id=<?= $row['staff_id'] ?>" 
                               onclick="return confirm('Delete this account?');" 
                               style="color: red;">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">No staff accounts found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
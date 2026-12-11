<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $name        = trim($_POST['name']);
    $role        = trim($_POST['role']);
    $phone       = trim($_POST['phone']);
    $hourly_rate = (float)$_POST['hourly_rate'];

    if ($_POST['action'] == 'add') {
        $stmt = mysqli_prepare($conn, "INSERT INTO staff (name, role, phone, hourly_rate, status) VALUES (?, ?, ?, ?, 'Active')");
        mysqli_stmt_bind_param($stmt, "sssd", $name, $role, $phone, $hourly_rate);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header("Location: staff.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM staff WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: staff.php");
    exit();
}

include 'header.php';
?>

<div class="page-header">
    <h1 class="page-title">Staff</h1>
</div>

<div class="card">
    <h2>Add Staff</h2>
    <form action="staff.php" method="POST">
        <input type="hidden" name="action" value="add">
        <div class="form-row">
            <div class="form-group">
                <label>Name </label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Role </label>
                <input type="text" name="role" required placeholder="Carpenter, Joiner...">
            </div>
            <div class="form-group">
                <label>Phone </label>
                <input type="text" name="phone" required>
            </div>
            <div class="form-group">
                <label>Hourly Rate (GH₵)</label>
                <input type="number" step="0.50" name="hourly_rate" required>
            </div>
        </div>
        <button type="submit" class="btn">Save</button>
    </form>
</div>

<div class="card">
    <h2>Staff Roster</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Role</th>
                <th>Phone</th>
                <th>Rate</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = mysqli_prepare($conn, "SELECT * FROM staff ORDER BY id DESC");
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            if (mysqli_num_rows($result) > 0) {
                while ($s = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><?php echo $s['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($s['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($s['role']); ?></td>
                        <td><?php echo htmlspecialchars($s['phone']); ?></td>
                        <td>GH₵ <?php echo number_format($s['hourly_rate'], 2); ?>/hr</td>
                        <td>
                            <a href="staff.php?delete=<?php echo $s['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='6'>No staff found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>

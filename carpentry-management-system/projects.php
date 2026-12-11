<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $customer_id       = (int)$_POST['customer_id'];
    $job_title         = trim($_POST['job_title']);
    $description       = trim($_POST['description']);
    $assigned_staff_id = !empty($_POST['assigned_staff_id']) ? (int)$_POST['assigned_staff_id'] : null;
    $status            = trim($_POST['status']);
    $estimated_cost    = (float)$_POST['estimated_cost'];
    $start_date        = !empty($_POST['start_date']) ? $_POST['start_date'] : null;

    if ($_POST['action'] == 'add') {
        $stmt = mysqli_prepare($conn, "INSERT INTO projects (customer_id, job_title, description, assigned_staff_id, status, estimated_cost, start_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "issdsds", $customer_id, $job_title, $description, $assigned_staff_id, $status, $estimated_cost, $start_date);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header("Location: projects.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM projects WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: projects.php");
    exit();
}

include 'header.php';
?>

<div class="page-header">
    <h1 class="page-title">Projects</h1>
</div>

<div class="card">
    <h2>Add Project</h2>
    <form action="projects.php" method="POST">
        <input type="hidden" name="action" value="add">
        <div class="form-row">
            <div class="form-group">
                <label>Job Title </label>
                <input type="text" name="job_title" required>
            </div>
            <div class="form-group">
                <label>Customer </label>
                <select name="customer_id" required>
                    <option value="">Select Customer</option>
                    <?php
                    $c_stmt = mysqli_prepare($conn, "SELECT id, full_name FROM customers ORDER BY full_name ASC");
                    mysqli_stmt_execute($c_stmt);
                    $c_res = mysqli_stmt_get_result($c_stmt);
                    while ($c = mysqli_fetch_assoc($c_res)) {
                        echo "<option value='{$c['id']}'>" . htmlspecialchars($c['full_name']) . "</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label>Staff</label>
                <select name="assigned_staff_id">
                    <option value="">Unassigned</option>
                    <?php
                    $s_stmt = mysqli_prepare($conn, "SELECT id, name FROM staff ORDER BY name ASC");
                    mysqli_stmt_execute($s_stmt);
                    $s_res = mysqli_stmt_get_result($s_stmt);
                    while ($s = mysqli_fetch_assoc($s_res)) {
                        echo "<option value='{$s['id']}'>" . htmlspecialchars($s['name']) . "</option>";
                    }
                    ?>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Status </label>
                <select name="status" required>
                    <option value="Pending">Pending</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>
            <div class="form-group">
                <label>Estimated Cost (GH₵) </label>
                <input type="number" step="0.01" name="estimated_cost" required>
            </div>
            <div class="form-group">
                <label>Start Date</label>
                <input type="date" name="start_date">
            </div>
        </div>
        <div class="form-group">
            <label>Description</label>
            <input type="text" name="description">
        </div>
        <button type="submit" class="btn">Save Project</button>
    </form>
</div>

<div class="card">
    <h2>Project List</h2>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Client</th>
                <th>Staff</th>
                <th>Status</th>
                <th>Cost</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT p.*, c.full_name AS customer_name, s.name AS staff_name 
                      FROM projects p 
                      LEFT JOIN customers c ON p.customer_id = c.id 
                      LEFT JOIN staff s ON p.assigned_staff_id = s.id 
                      ORDER BY p.id DESC";
            $p_stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_execute($p_stmt);
            $projects = mysqli_stmt_get_result($p_stmt);

            if (mysqli_num_rows($projects) > 0) {
                while ($p = mysqli_fetch_assoc($projects)) {
                    $badge = 'badge-pending';
                    if ($p['status'] == 'In Progress') $badge = 'badge-progress';
                    if ($p['status'] == 'Completed') $badge = 'badge-completed';
                    ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($p['job_title']); ?></strong></td>
                        <td><?php echo htmlspecialchars($p['customer_name']); ?></td>
                        <td><?php echo htmlspecialchars($p['staff_name'] ? $p['staff_name'] : 'Unassigned'); ?></td>
                        <td><span class="badge <?php echo $badge; ?>"><?php echo $p['status']; ?></span></td>
                        <td>GH₵ <?php echo number_format($p['estimated_cost'], 2); ?></td>
                        <td>
                            <a href="projects.php?delete=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='6'>No projects found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>

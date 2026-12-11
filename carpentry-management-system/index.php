<?php
require_once 'db_connect.php';
include 'header.php';

$stmt1 = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM customers");
mysqli_stmt_execute($stmt1);
$cust_res = mysqli_stmt_get_result($stmt1);
$total_customers = mysqli_fetch_assoc($cust_res)['total'];

$stmt2 = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM projects WHERE status = ?");
$status_in_progress = 'In Progress';
mysqli_stmt_bind_param($stmt2, "s", $status_in_progress);
mysqli_stmt_execute($stmt2);
$proj_res = mysqli_stmt_get_result($stmt2);
$active_projects = mysqli_fetch_assoc($proj_res)['total'];

$stmt3 = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM staff WHERE status = ?");
$status_active = 'Active';
mysqli_stmt_bind_param($stmt3, "s", $status_active);
mysqli_stmt_execute($stmt3);
$staff_res = mysqli_stmt_get_result($stmt3);
$active_staff = mysqli_fetch_assoc($staff_res)['total'];

$stmt4 = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM materials WHERE quantity <= reorder_level");
mysqli_stmt_execute($stmt4);
$mat_res = mysqli_stmt_get_result($stmt4);
$low_stock = mysqli_fetch_assoc($mat_res)['total'];

$stmt5 = mysqli_prepare($conn, "SELECT SUM(total_amount - paid_amount) AS pending FROM invoices WHERE status != ?");
$status_paid = 'Paid';
mysqli_stmt_bind_param($stmt5, "s", $status_paid);
mysqli_stmt_execute($stmt5);
$inv_res = mysqli_stmt_get_result($stmt5);
$pending_row = mysqli_fetch_assoc($inv_res);
$pending_rev = $pending_row['pending'] ? $pending_row['pending'] : 0.00;
?>

<div class="page-header">
    <h1 class="page-title">Dashboard</h1>
    <a href="projects.php" class="btn">+ New Job</a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Clients</h3>
        <p><?php echo $total_customers; ?></p>
    </div>
    <div class="stat-card">
        <h3>Active Jobs</h3>
        <p><?php echo $active_projects; ?></p>
    </div>
    <div class="stat-card">
        <h3>Staff</h3>
        <p><?php echo $active_staff; ?></p>
    </div>
    <div class="stat-card">
        <h3>Low Stock</h3>
        <p><?php echo $low_stock; ?></p>
    </div>
    <div class="stat-card">
        <h3>Unpaid Balance</h3>
        <p>GH₵ <?php echo number_format($pending_rev, 2); ?></p>
    </div>
</div>

<div class="card">
    <h2>Recent Jobs</h2>
    <table>
        <thead>
            <tr>
                <th>Job Title</th>
                <th>Client</th>
                <th>Staff</th>
                <th>Status</th>
                <th>Cost</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT p.*, c.full_name AS customer_name, s.name AS staff_name 
                      FROM projects p 
                      LEFT JOIN customers c ON p.customer_id = c.id 
                      LEFT JOIN staff s ON p.assigned_staff_id = s.id 
                      ORDER BY p.id DESC LIMIT 5";
            $recent_stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_execute($recent_stmt);
            $recent_jobs = mysqli_stmt_get_result($recent_stmt);

            if (mysqli_num_rows($recent_jobs) > 0) {
                while ($row = mysqli_fetch_assoc($recent_jobs)) {
                    $badge = 'badge-pending';
                    if ($row['status'] == 'In Progress') $badge = 'badge-progress';
                    if ($row['status'] == 'Completed') $badge = 'badge-completed';
                    ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($row['job_title']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['staff_name'] ? $row['staff_name'] : 'Unassigned'); ?></td>
                        <td><span class="badge <?php echo $badge; ?>"><?php echo $row['status']; ?></span></td>
                        <td>GH₵ <?php echo number_format($row['estimated_cost'], 2); ?></td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='5'>No jobs found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>

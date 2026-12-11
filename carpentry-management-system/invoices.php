<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add_invoice') {
        $invoice_number = trim($_POST['invoice_number']);
        $project_id     = (int)$_POST['project_id'];
        
        $p_stmt = mysqli_prepare($conn, "SELECT customer_id FROM projects WHERE id = ?");
        mysqli_stmt_bind_param($p_stmt, "i", $project_id);
        mysqli_stmt_execute($p_stmt);
        $p_res = mysqli_stmt_get_result($p_stmt);
        $p_data = mysqli_fetch_assoc($p_res);
        $customer_id = (int)($p_data['customer_id'] ?? 0);
        mysqli_stmt_close($p_stmt);
        
        $total_amount = (float)$_POST['total_amount'];
        $paid_amount  = (float)$_POST['paid_amount'];
        $issue_date   = trim($_POST['issue_date']);
        $due_date     = trim($_POST['due_date']);
        
        $status = 'Unpaid';
        if ($paid_amount >= $total_amount && $total_amount > 0) $status = 'Paid';
        elseif ($paid_amount > 0) $status = 'Partially Paid';

        $stmt = mysqli_prepare($conn, "INSERT INTO invoices (invoice_number, project_id, customer_id, total_amount, paid_amount, status, issue_date, due_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "siiddsss", $invoice_number, $project_id, $customer_id, $total_amount, $paid_amount, $status, $issue_date, $due_date);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    } elseif ($_POST['action'] == 'record_payment') {
        $invoice_id  = (int)$_POST['invoice_id'];
        $payment     = (float)$_POST['payment_amount'];

        $stmt = mysqli_prepare($conn, "SELECT total_amount, paid_amount FROM invoices WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $invoice_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $data = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);

        $new_paid = $data['paid_amount'] + $payment;
        
        $status = 'Unpaid';
        if ($new_paid >= $data['total_amount']) $status = 'Paid';
        elseif ($new_paid > 0) $status = 'Partially Paid';

        $u_stmt = mysqli_prepare($conn, "UPDATE invoices SET paid_amount = ?, status = ? WHERE id = ?");
        mysqli_stmt_bind_param($u_stmt, "dsi", $new_paid, $status, $invoice_id);
        mysqli_stmt_execute($u_stmt);
        mysqli_stmt_close($u_stmt);
    }
    header("Location: invoices.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM invoices WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: invoices.php");
    exit();
}

include 'header.php';
?>

<div class="page-header">
    <h1 class="page-title">Invoices</h1>
</div>

<div class="card">
    <h2>Generate Invoice</h2>
    <form action="invoices.php" method="POST">
        <input type="hidden" name="action" value="add_invoice">
        <div class="form-row">
            <div class="form-group">
                <label>Invoice </label>
                <input type="text" name="invoice_number" value="INV-<?php echo date('Y'); ?>-<?php echo rand(100,999); ?>" required>
            </div>
            <div class="form-group">
                <label>Project </label>
                <select name="project_id" required>
                    <option value="">Select Project</option>
                    <?php
                    $p_stmt = mysqli_prepare($conn, "SELECT p.id, p.job_title, c.full_name FROM projects p JOIN customers c ON p.customer_id = c.id ORDER BY p.id DESC");
                    mysqli_stmt_execute($p_stmt);
                    $p_res = mysqli_stmt_get_result($p_stmt);
                    while ($p = mysqli_fetch_assoc($p_res)) {
                        echo "<option value='{$p['id']}'>{$p['id']} - " . htmlspecialchars($p['job_title']) . " (" . htmlspecialchars($p['full_name']) . ")</option>";
                    }
                    ?>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Total Amount (GH₵) </label>
                <input type="number" step="0.01" name="total_amount" required>
            </div>
            <div class="form-group">
                <label>Paid Deposit (GH₵)</label>
                <input type="number" step="0.01" name="paid_amount" value="0.00">
            </div>
            <div class="form-group">
                <label>Due Date </label>
                <input type="date" name="due_date" value="<?php echo date('Y-m-d', strtotime('+30 days')); ?>" required>
            </div>
        </div>
        <input type="hidden" name="issue_date" value="<?php echo date('Y-m-d'); ?>">
        <button type="submit" class="btn">Create Invoice</button>
    </form>
</div>

<div class="card">
    <h2>All Invoices</h2>
    <table>
        <thead>
            <tr>
                <th>Invoice </th>
                <th>Project</th>
                <th>Client</th>
                <th>Total</th>
                <th>Paid</th>
                <th>Balance</th>
                <th>Status</th>
                <th>Payment</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT i.*, p.job_title, c.full_name AS customer_name 
                      FROM invoices i 
                      LEFT JOIN projects p ON i.project_id = p.id 
                      LEFT JOIN customers c ON i.customer_id = c.id 
                      ORDER BY i.id DESC";
            $inv_stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_execute($inv_stmt);
            $invoices = mysqli_stmt_get_result($inv_stmt);

            if (mysqli_num_rows($invoices) > 0) {
                while ($inv = mysqli_fetch_assoc($invoices)) {
                    $balance = $inv['total_amount'] - $inv['paid_amount'];
                    $badge = 'badge-danger';
                    if ($inv['status'] == 'Partially Paid') $badge = 'badge-pending';
                    if ($inv['status'] == 'Paid') $badge = 'badge-completed';
                    ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($inv['invoice_number']); ?></strong></td>
                        <td><?php echo htmlspecialchars($inv['job_title']); ?></td>
                        <td><?php echo htmlspecialchars($inv['customer_name']); ?></td>
                        <td>GH₵ <?php echo number_format($inv['total_amount'], 2); ?></td>
                        <td>GH₵ <?php echo number_format($inv['paid_amount'], 2); ?></td>
                        <td>GH₵ <?php echo number_format($balance, 2); ?></td>
                        <td><span class="badge <?php echo $badge; ?>"><?php echo $inv['status']; ?></span></td>
                        <td>
                            <?php if ($balance > 0): ?>
                                <form action="invoices.php" method="POST" style="display:flex; gap:4px;">
                                    <input type="hidden" name="action" value="record_payment">
                                    <input type="hidden" name="invoice_id" value="<?php echo $inv['id']; ?>">
                                    <input type="number" step="0.01" name="payment_amount" placeholder="GH₵" style="width:75px;" max="<?php echo $balance; ?>" required>
                                    <button type="submit" class="btn btn-sm">Pay</button>
                                </form>
                            <?php else: ?>
                                <span style="color:#065f46; font-size:0.8rem;">Paid</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="invoices.php?delete=<?php echo $inv['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='9'>No invoices found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>

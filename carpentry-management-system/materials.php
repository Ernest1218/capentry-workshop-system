<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $name          = trim($_POST['name']);
    $category      = trim($_POST['category']);
    $quantity      = (int)$_POST['quantity'];
    $unit          = trim($_POST['unit']);
    $unit_price    = (float)$_POST['unit_price'];
    $reorder_level = (int)$_POST['reorder_level'];

    if ($_POST['action'] == 'add') {
        $stmt = mysqli_prepare($conn, "INSERT INTO materials (name, category, quantity, unit, unit_price, reorder_level) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssisdi", $name, $category, $quantity, $unit, $unit_price, $reorder_level);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header("Location: materials.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM materials WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: materials.php");
    exit();
}

include 'header.php';
?>

<div class="page-header">
    <h1 class="page-title">Materials</h1>
</div>

<div class="card">
    <h2>Add Material</h2>
    <form action="materials.php" method="POST">
        <input type="hidden" name="action" value="add">
        <div class="form-row">
            <div class="form-group">
                <label>Item Name </label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Category </label>
                <select name="category" required>
                    <option value="Lumber">Lumber</option>
                    <option value="Fasteners">Fasteners</option>
                    <option value="Hardware">Hardware</option>
                    <option value="Finishes">Finishes</option>
                </select>
            </div>
            <div class="form-group">
                <label>Quantity </label>
                <input type="number" name="quantity" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Unit (e.g. boards, pcs)</label>
                <input type="text" name="unit" required>
            </div>
            <div class="form-group">
                <label>Unit Price (GH₵) </label>
                <input type="number" step="0.01" name="unit_price" required>
            </div>
            <div class="form-group">
                <label>Reorder Threshold</label>
                <input type="number" name="reorder_level" value="10">
            </div>
        </div>
        <button type="submit" class="btn">Save Material</button>
    </form>
</div>

<div class="card">
    <h2>Inventory</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Item</th>
                <th>Category</th>
                <th>Stock</th>
                <th>Price</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = mysqli_prepare($conn, "SELECT * FROM materials ORDER BY id DESC");
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            if (mysqli_num_rows($result) > 0) {
                while ($m = mysqli_fetch_assoc($result)) {
                    $is_low = $m['quantity'] <= $m['reorder_level'];
                    ?>
                    <tr>
                        <td><?php echo $m['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($m['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($m['category']); ?></td>
                        <td><?php echo $m['quantity']; ?> <?php echo htmlspecialchars($m['unit']); ?></td>
                        <td>GH₵ <?php echo number_format($m['unit_price'], 2); ?></td>
                        <td>
                            <?php if ($is_low): ?>
                                <span class="badge badge-danger">Low Stock</span>
                            <?php else: ?>
                                <span class="badge badge-completed">In Stock</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="materials.php?delete=<?php echo $m['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='7'>No materials found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>

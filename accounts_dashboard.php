<?php
// accounts_dashboard.php
include 'db_connect.php'; 

// Fetch Pending Installations
$query_pending = "SELECT * FROM rental_lifecycle WHERE status = 'Installed_Awaiting_Payment'";
$stmt_pending = $pdo->query($query_pending);
$pending_list = $stmt_pending->fetchAll();

// Fetch Pending Refunds
$query_refund = "SELECT * FROM rental_lifecycle WHERE status = 'Returned_Awaiting_Refund'";
$stmt_refund = $pdo->query($query_refund);
$refund_list = $stmt_refund->fetchAll();
?>

<h2>Accounts: Payment Verification Queue</h2>
<table border="1">
    <tr>
        <th>Rental ID</th>
        <th>Model</th>
        <th>Serial #</th>
        <th>Rent</th>
        <th>Deposit</th>
        <th>Action</th>
    </tr>
    <?php foreach ($pending_list as $row): ?>
    <tr>
        <td><?= htmlspecialchars($row['rental_id']) ?></td>
        <td><?= htmlspecialchars($row['model']) ?></td>
        <td><?= htmlspecialchars($row['serial_number']) ?></td>
        <td><?= htmlspecialchars($row['rent_amount']) ?></td>
        <td><?= htmlspecialchars($row['deposit_amount']) ?></td>
        <td>
            <form action="verify_payment.php" method="POST">
                <input type="hidden" name="rental_id" value="<?= $row['rental_id'] ?>">
                <button type="submit">Verify & Lock</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<hr>

<h3>Refund Processing Queue</h3>
<table border="1">
    <tr>
        <th>Rental ID</th>
        <th>Deposit to Refund</th>
        <th>Action</th>
    </tr>
    <?php foreach ($refund_list as $row): ?>
    <tr>
        <td><?= htmlspecialchars($row['rental_id']) ?></td>
        <td>₹<?= htmlspecialchars($row['deposit_amount']) ?></td>
        <td>
            <form action="process_refund.php" method="POST">
                <input type="hidden" name="rental_id" value="<?= $row['rental_id'] ?>">
                <button type="submit">Confirm Refund & Close</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
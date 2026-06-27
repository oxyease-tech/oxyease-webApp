<?php
// verify_payment.php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rental_id = $_POST['rental_id'];

    // Update status to verified
    $sql = "UPDATE rental_lifecycle SET status = 'Verified_Active' WHERE rental_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$rental_id]);

    echo "<h3>Rental ID $rental_id has been verified.</h3>";
    echo "<a href='accounts_dashboard.php'>Back to Dashboard</a>";
}
?>
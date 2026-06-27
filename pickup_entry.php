<?php
// pickup_entry.php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rental_id = $_POST['rental_id'];
    
    // Update status to 'Returned_Awaiting_Refund'
    $sql = "UPDATE rental_lifecycle SET status = 'Returned_Awaiting_Refund' WHERE rental_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$rental_id]);
    
    // Notify Accounts team via email
    $to = "sandhya@oxyease.com";
    $subject = "Pickup Completed: Refund Required for Rental ID: $rental_id";
    $message = "Equipment returned for Rental ID: $rental_id. Please verify condition and process the deposit refund.";
    mail($to, $subject, $message);
    
    echo "Pickup recorded. Accounts team has been notified for refund.";
}
?>
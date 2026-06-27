<?php
session_start();
if ($_SESSION['role'] !== 'technician') {
    die("Access Denied. Please log in as a technician.");
}
?>
<?php
// Include your database connection and SMTP mailer function
include 'db_connect.php'; 
include 'mail_helper.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rental_id = $_POST['rental_id'];
    $model = $_POST['model'];
    $serial = $_POST['serial_number'];
    $rent = $_POST['rent'];
    $deposit = $_POST['deposit'];
    $consumables = $_POST['consumables'];
    $transport = $_POST['transport'];

    // 1. Update the record
    $sql = "INSERT INTO rental_lifecycle (rental_id, model, serial_number, rent_amount, deposit_amount, consumable_amount, transport_amount, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 'Installed_Awaiting_Payment')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$rental_id, $model, $serial, $rent, $deposit, $consumables, $transport]);

    // 2. Trigger Email to Accounts
    $to = "accounts@oxyease.co.in"; // Update with your actual accounts email
    $subject = "Payment Verification Needed - Rental ID: $rental_id";
    $message = "A new installation has been completed.\n\nRental ID: $rental_id\nModel: $model\nSerial: $serial\nTotal Rent: $rent\nDeposit: $deposit";
    
    send_email($to, $subject, $message); // Assuming your mail_helper has this function

    echo "Installation recorded and Accounts team notified.";
}
?>
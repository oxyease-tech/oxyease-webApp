<?php
include 'db_connect.php';
$rental_id = $_POST['rental_id'];
$pdo->prepare("UPDATE rental_lifecycle SET status = 'Closed' WHERE rental_id = ?")->execute([$rental_id]);
echo "Refund processed. Rental cycle closed.";
?>
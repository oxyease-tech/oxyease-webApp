<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security Check
if (!isset($_SESSION['logged_in'])) {
    header("HTTP/1.1 401 Unauthorized");
    exit('Unauthorized access.');
}

try {
    // 1. Pull the exact MySQL credentials from your db.php file
    require_once(__DIR__ . '/db.php');
    
    // Establish MySQL connection using the built-in function from db.php
    if (function_exists('getDB')) {
        $conn = getDB();
    } else {
        // Fallback safety connection in case getDB() scope behaves oddly
        $conn = new mysqli('localhost', 'oxyease', 'Claretcup@143', 'oxyease');
        if ($conn->connect_error) {
            throw new Exception("Database connection failed: " . $conn->connect_error);
        }
        $conn->set_charset('utf8mb4');
    }

    // 2. Set response headers to trigger file download stream
    $csvFileName = "OxyEase_Field_Report_" . date('Y-m-d') . ".csv";
    
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $csvFileName . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    // Open direct output stream to user's browser
    $output = fopen('php://output', 'w');

    // Add UTF-8 BOM flag for perfect Excel reading compatibility
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

    // 3. WRITE VISITS REPORT SECTION
    fputcsv($output, ['--- OXYEASE FIELD VISITS REPORT ---']);
    fputcsv($output, ['Date', 'Hospital Name', 'Area', 'Doctor Name', 'Specialty', 'Purpose', 'Pitched Products', 'Status', 'Notes']);

    $visitQuery = "SELECT v.visit_date, h.name as hosp_name, h.area, d.name as doc_name, d.specialty, 
                          v.purpose, v.products, v.status, v.notes 
                   FROM visits v
                   LEFT JOIN hospitals h ON v.hospital_id = h.id
                   LEFT JOIN doctors d ON v.doctor_id = d.id
                   ORDER BY v.visit_date DESC";

    $visitResults = $conn->query($visitQuery);
    
    if ($visitResults) {
        while ($row = $visitResults->fetch_assoc()) {
            $productsList = '';
            if (!empty($row['products'])) {
                $decoded = json_decode($row['products'], true);
                if (is_array($decoded)) {
                    $productsList = implode(', ', $decoded);
                } else {
                    $productsList = $row['products'];
                }
            }

            fputcsv($output, [
                $row['visit_date'],
                $row['hosp_name'],
                $row['area'],
                $row['doc_name'],
                $row['specialty'],
                $row['purpose'],
                $productsList,
                $row['status'],
                $row['notes']
            ]);
        }
    }

    // Spacer block
    fputcsv($output, []);
    fputcsv($output, []);

    // 4. WRITE REFERRALS REPORT SECTION
    fputcsv($output, ['--- PATIENT REFERRALS REPORT ---']);
    fputcsv($output, ['Referral Date', 'Referring Doctor', 'Specialty', 'Patient Name / ID', 'Product Advised', 'Status', 'Notes']);

    $refQuery = "SELECT r.referral_date, d.name as doc_name, d.specialty, r.patient_name, r.product, r.status, r.notes 
                 FROM referrals r
                 LEFT JOIN doctors d ON r.doctor_id = d.id
                 ORDER BY r.referral_date DESC";

    $refResults = $conn->query($refQuery);
    
    if ($refResults) {
        while ($row = $refResults->fetch_assoc()) {
            fputcsv($output, [
                $row['referral_date'],
                $row['doc_name'],
                $row['specialty'],
                $row['patient_name'],
                $row['product'],
                $row['status'],
                $row['notes']
            ]);
        }
    }

    fclose($output);
    $conn->close();
    exit;

} catch (Exception $e) {
    header("HTTP/1.1 500 Internal Server Error");
    exit("Export failed due to database read configuration error: " . $e->getMessage());
}
?>
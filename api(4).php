<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['logged_in'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

header('Content-Type: application/json');
$action = $_GET['action'] ?? '';
$db = getDB();

function respond($data) { echo json_encode($data); exit; }
$input = json_decode(file_get_contents('php://input'), true);

switch($action) {
    // --- FETCHING DATA ---
    case 'get_stats':
        $today = date('Y-m-d');
        $week_start = date('Y-m-d', strtotime('-7 days'));
        
        $t = $db->query("SELECT COUNT(*) as c FROM visits WHERE visit_date = '$today'")->fetch_assoc()['c'] ?? 0;
        $w = $db->query("SELECT COUNT(*) as c FROM visits WHERE visit_date >= '$week_start'")->fetch_assoc()['c'] ?? 0;
        $r = $db->query("SELECT COUNT(*) as c FROM referrals")->fetch_assoc()['c'] ?? 0;
        
        respond(['today' => $t, 'week' => $w, 'followups' => 0, 'referrals' => $r]);
        break;

    case 'get_hospitals':
        $r = $db->query("SELECT * FROM hospitals ORDER BY name ASC");
        respond($r ? $r->fetch_all(MYSQLI_ASSOC) : []);
        break;

    case 'get_doctors':
        $q = "SELECT d.*, h.name as hospital_name, 
              (SELECT COUNT(*) FROM referrals WHERE doctor_id = d.id) as referral_score 
              FROM doctors d 
              LEFT JOIN hospitals h ON d.hospital_id = h.id 
              ORDER BY d.name ASC";
        $r = $db->query($q);
        respond($r ? $r->fetch_all(MYSQLI_ASSOC) : []);
        break;

    case 'get_visits':
        $q = "SELECT v.*, d.name as doctor_name, h.name as hospital_name 
              FROM visits v 
              LEFT JOIN doctors d ON v.doctor_id = d.id 
              LEFT JOIN hospitals h ON v.hospital_id = h.id 
              ORDER BY v.visit_date DESC";
        $r = $db->query($q);
        respond($r ? $r->fetch_all(MYSQLI_ASSOC) : []);
        break;

    case 'get_referrals':
        if ($_SESSION['role'] === 'admin') {
            $query = "SELECT r.*, d.name as doctor_name FROM referrals r LEFT JOIN doctors d ON r.doctor_id = d.id ORDER BY r.referral_date DESC";
        } elseif ($_SESSION['role'] === 'doctor') {
            $query = "SELECT r.*, d.name as doctor_name FROM referrals r LEFT JOIN doctors d ON r.doctor_id = d.id WHERE r.doctor_id = " . (int)$_SESSION['doctor_id'] . " ORDER BY r.referral_date DESC";
        } else {
            // Technician (Albert) view
            $query = "SELECT r.*, d.name as doctor_name FROM referrals r LEFT JOIN doctors d ON r.doctor_id = d.id WHERE r.status = 'Pending' ORDER BY r.referral_date DESC";
        }
        $r = $db->query($query);
        respond($r ? $r->fetch_all(MYSQLI_ASSOC) : []);
        break;

    // --- SAVING DATA ---
    case 'save_hospital':
        $id = $input['id'] ?? null;
        $name = $db->real_escape_string($input['name']);
        $area = $db->real_escape_string($input['area']);
        $city = $db->real_escape_string($input['city']);
        $type = $db->real_escape_string($input['type']);
        $contact = $db->real_escape_string($input['contact']);
        
        if ($id) {
            $q = "UPDATE hospitals SET name='$name', area='$area', city='$city', type='$type', contact='$contact' WHERE id=".(int)$id;
        } else {
            $q = "INSERT INTO hospitals (name, area, city, type, contact) VALUES ('$name', '$area', '$city', '$type', '$contact')";
        }
        if ($db->query($q)) respond(['success' => true]);
        else respond(['success' => false, 'error' => $db->error]);
        break;

    case 'save_doctor':
        $id = $input['id'] ?? null;
        $name = $db->real_escape_string($input['name']);
        $spec = $db->real_escape_string($input['specialty']);
        $h_id = (int)$input['hospital_id'];
        $phone = $db->real_escape_string($input['phone']);
        $email = $db->real_escape_string($input['email']);
        $notes = $db->real_escape_string($input['notes']);
        
        if ($id) {
            $q = "UPDATE doctors SET name='$name', specialty='$spec', hospital_id=$h_id, phone='$phone', email='$email', notes='$notes' WHERE id=".(int)$id;
        } else {
            $q = "INSERT INTO doctors (name, specialty, hospital_id, phone, email, notes) VALUES ('$name', '$spec', $h_id, '$phone', '$email', '$notes')";
        }
        if ($db->query($q)) respond(['success' => true]);
        else respond(['success' => false, 'error' => $db->error]);
        break;

    case 'save_visit':
        $id = $input['id'] ?? null;
        $date = $db->real_escape_string($input['visit_date']);
        $d_id = (int)$input['doctor_id'];
        $h_id = (int)$input['hospital_id'];
        $purp = $db->real_escape_string($input['purpose']);
        $prod = $db->real_escape_string(json_encode($input['products']));
        $stat = $db->real_escape_string($input['status']);
        $notes = $db->real_escape_string($input['notes']);
        
        if ($id) {
            $q = "UPDATE visits SET visit_date='$date', doctor_id=$d_id, hospital_id=$h_id, purpose='$purp', products='$prod', status='$stat', notes='$notes' WHERE id=".(int)$id;
        } else {
            $q = "INSERT INTO visits (visit_date, doctor_id, hospital_id, purpose, products, status, notes) VALUES ('$date', $d_id, $h_id, '$purp', '$prod', '$stat', '$notes')";
        }
        if ($db->query($q)) respond(['success' => true]);
        else respond(['success' => false, 'error' => $db->error]);
        break;

    case 'save_referral':
        $id = $input['id'] ?? null;
        $date = $db->real_escape_string($input['referral_date']);
        $d_id = (int)$input['doctor_id'];
        $pat = $db->real_escape_string($input['patient_name']);
        $phone = $db->real_escape_string($input['patient_phone']);
        $prod = $db->real_escape_string($input['product']);
        $stat = $db->real_escape_string($input['status']);
        $notes = $db->real_escape_string($input['notes']);
        
        if ($id) {
            $q = "UPDATE referrals SET referral_date='$date', doctor_id=$d_id, patient_name='$pat', patient_phone='$phone', product='$prod', status='$stat', notes='$notes' WHERE id=".(int)$id;
        } else {
            $q = "INSERT INTO referrals (referral_date, doctor_id, patient_name, patient_phone, product, status, notes) VALUES ('$date', $d_id, '$pat', '$phone', '$prod', '$stat', '$notes')";
        }
        if ($db->query($q)) respond(['success' => true]);
        else respond(['success' => false, 'error' => $db->error]);
        break;

    // --- TECHNICIAN INSTALLATION ---
    case 'finalize_installation':
        $id = $_POST['id'] ?? 0;
        $serial = $_POST['serial'] ?? '';
        $equipMake = $_POST['equipMake'] ?? '';
        $equipModel = $_POST['equipModel'] ?? '';
        $payStatus = $_POST['payStatus'] ?? 'Pending';
        
        $advRent = $_POST['advRent'] ?? 0;
        $secDep = $_POST['secDep'] ?? 0;
        $consumables = $_POST['consumables'] ?? 0;
        $transport = $_POST['transport'] ?? 0;
        
        $lat = $_POST['lat'] ?? '';
        $lng = $_POST['lng'] ?? '';
        $signature = $_POST['signature'] ?? '';

        $photoPath = '';
        if(isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            if (!is_dir('uploads')) mkdir('uploads', 0755);
            $photoPath = 'uploads/' . time() . '_' . basename($_FILES['photo']['name']);
            move_uploaded_file($_FILES['photo']['tmp_name'], $photoPath);
        }

        $stmt = $db->prepare("UPDATE referrals SET status='Delivered', serial_number=?, equip_make=?, equip_model=?, payment_status=?, advance_rent=?, security_deposit=?, consumables_cost=?, transport_cost=?, lat=?, lng=?, signature_data=?, photo_path=? WHERE id=?");
        
        // s=string, d=double(decimal), i=integer
        $stmt->bind_param('ssssddddsssssi', $serial, $equipMake, $equipModel, $payStatus, $advRent, $secDep, $consumables, $transport, $lat, $lng, $signature, $photoPath, $id);
        
        if ($stmt->execute()) respond(['success' => true]);
        else respond(['success' => false, 'error' => $db->error]);
        break;
        // --- RENEWAL LOGIC ---
    case 'save_renewal':
        $ref_id = (int)$input['referral_id'];
        $date = $db->real_escape_string($input['renewal_date']);
        $amount = (float)$input['amount_paid'];
        $notes = $db->real_escape_string($input['notes'] ?? '');

        $q = "INSERT INTO renewals (referral_id, renewal_date, amount_paid, notes) 
              VALUES ($ref_id, '$date', $amount, '$notes')";
        
        if ($db->query($q)) respond(['success' => true]);
        else respond(['success' => false, 'error' => $db->error]);
        break;

    case 'get_renewals':
        $ref_id = (int)$_GET['referral_id'];
        $r = $db->query("SELECT * FROM renewals WHERE referral_id = $ref_id ORDER BY renewal_date DESC");
        respond($r ? $r->fetch_all(MYSQLI_ASSOC) : []);
        break;
    default: 
        respond(['error' => 'Unknown action: ' . $action]);
}
$db->close();
?>
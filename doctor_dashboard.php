<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'doctor') {
    header('Location: index.php');
    exit;
}
$loggedInDocId = $_SESSION['doctor_id'];
$loggedInDocName = $_SESSION['doctor_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<title>OxyEase - Doctor Portal</title>
<style>
  *{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent;}
  body{font-family:'Segoe UI',system-ui,sans-serif;background:#f4f9f6;min-height:100vh;max-width:430px;margin:0 auto;overflow-x:hidden;}
  :root{
    --green:#1a6b3c;--dk:#145530;--lt:#2d9e5f;
    --bg:#f4f9f6;--card:#fff;--gray:#e8f0ec;--muted:#6b8c7a;--text:#1a2e24;
    --amber:#f59e0b;
  }
  .header{background:linear-gradient(135deg,var(--dk),var(--green));color:#fff;padding:20px 16px;border-bottom-left-radius:24px;border-bottom-right-radius:24px;box-shadow:0 4px 12px rgba(20,85,48,0.15);position:sticky;top:0;z-index:100;}
  .header-top{display:flex;justify-content:space-between;align-items:center;}
  .logo-text{font-size:20px;font-weight:800;}
  .logout-btn{background:rgba(255,255,255,0.15);color:#fff;border:none;padding:6px 12px;border-radius:12px;font-size:12px;font-weight:600;cursor:pointer;text-decoration:none;}
  .welcome-banner{font-size:13px;color:rgba(255,255,255,0.85);margin-top:6px;font-weight:500;}
  .content{padding:16px 16px 100px 16px;}
  .section-title{font-size:16px;font-weight:700;color:var(--text);margin:16px 0 12px 4px;display:flex;justify-content:space-between;align-items:center;}
  .card{background:var(--card);border-radius:20px;padding:16px;margin-bottom:12px;box-shadow:0 2px 8px rgba(0,0,0,0.03);border:1px solid rgba(0,0,0,0.02);position:relative;}
  .card-title{font-size:15px;font-weight:700;color:var(--text);margin-bottom:4px; padding-right: 30px;}
  .card-sub{font-size:12px;color:var(--muted);margin-bottom:4px;}
  .card-phone{font-size:12px;color:var(--text);margin-bottom:8px;font-weight:500;}
  .card-meta{font-size:11px;color:var(--muted);display:flex;gap:12px;margin-top:8px;padding-top:8px;border-top:1px dashed #f0f5f2;}
  .tag{padding:3px 8px;border-radius:8px;font-size:10px;font-weight:700;text-transform:uppercase;display:inline-block;}
  .tag-green{background:#e8f7ee;color:#1e7e43;}
  .tag-amber{background:#fff4e5;color:#b26a06;}
  .action-btn{position:absolute;top:16px;right:16px;background:#f0f4f2;color:var(--green);border:none;padding:6px;border-radius:8px;cursor:pointer;transition:0.2s;}
  .action-btn:active{transform:scale(0.9);}
  .modal{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(20,85,48,0.4);backdrop-filter:blur(4px);display:none;justify-content:center;align-items:flex-end;z-index:1000;}
  .modal.active{display:flex;}
  .modal-content{background:#fff;width:100%;max-width:430px;border-top-left-radius:24px;border-top-right-radius:24px;padding:20px 16px;max-height:85vh;overflow-y:auto;}
  .modal-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;}
  .modal-title{font-size:17px;font-weight:700;color:var(--text);}
  .close-btn{background:none;border:none;font-size:20px;color:var(--muted);cursor:pointer;}
  .form-group{margin-bottom:14px;}
  .form-label{display:block;font-size:12px;font-weight:700;color:var(--text);margin-bottom:6px;}
  .form-control{width:100%;padding:11px 14px;border:1.5px solid #d8e5de;border-radius:12px;font-size:14px;}
  .btn-group{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:20px;}
  .btn{padding:12px;border-radius:12px;font-size:14px;font-weight:700;border:none;cursor:pointer;text-align:center;}
  .btn-prime{background:var(--green);color:#fff;}
  .btn-sub{background:var(--gray);color:var(--dk);}
  .empty-state{text-align:center;padding:40px 20px;color:var(--muted);font-size:13px;}
  .toast{position:fixed;bottom:30px;left:50%;transform:translateX(-50%);background:var(--text);color:#fff;padding:10px 20px;border-radius:30px;font-size:12px;display:none;z-index:2000;}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="header">
  <div class="header-top">
    <div class="logo-text">OxyEase <span style="color:#4dc3e8; font-size:14px;">Portal</span></div>
    <a href="logout.php" class="logout-btn">Logout</a>
  </div>
  <div class="welcome-banner"><i class="fa-solid fa-user-md"></i> Welcome, Dr. <?php echo htmlspecialchars($loggedInDocName); ?></div>
</div>

<div class="content">
  <div class="section-title">
    My Patient Referrals 
    <button class="logout-btn" style="background:var(--green);" onclick="openRefModal()">+ New Referral</button>
  </div>
  <div id="list-refs">Loading your dashboard...</div>
</div>

<div class="toast" id="toast">Saved!</div>

<!-- MODAL: REFERRAL -->
<div class="modal" id="modal-ref">
  <div class="modal-content">
    <div class="modal-header"><div class="modal-title" id="refModalTitle">New Patient Referral</div><button class="close-btn" onclick="closeModal()">&times;</button></div>
    <form onsubmit="handleSubmit(event)">
      <input type="hidden" id="refId">
      <div class="form-group"><label class="form-label">Patient Name / Case ID</label><input type="text" id="refPatient" class="form-control" required></div>
      <div class="form-group"><label class="form-label">Patient Contact Number</label><input type="tel" id="refPhone" class="form-control" placeholder="Enter mobile number" required></div>
      <div class="form-group">
        <label class="form-label">Equipment Advised</label>
        <input type="text" id="refProduct" class="form-control" list="product-suggestions" placeholder="e.g. AirSep VisionAire 5" required>
        <datalist id="product-suggestions">
          <option value="AirSep VisionAire 5"></option>
          <option value="AirSep Eclipse 5"></option>
          <option value="AirSep FreeStyle Comfort"></option>
          <option value="Philips EverFlo 5 LPM"></option>
          <option value="Resmed Lumis 100 VPAP ST"></option>
        </datalist>
      </div>
      <div class="form-group"><label class="form-label">Notes / Clinical Requirements</label><textarea id="refNotes" class="form-control" rows="2"></textarea></div>
      <div class="btn-group"><button type="button" class="btn btn-sub" onclick="closeModal()">Cancel</button><button type="submit" class="btn btn-prime">Submit</button></div>
    </form>
  </div>
</div>

<script>
const currentDoctorId = "<?php echo $loggedInDocId; ?>";
let referrals = [];

document.addEventListener('DOMContentLoaded', () => {
  loadReferrals();
});

function openRefModal() { 
  document.getElementById('refId').value = '';
  document.getElementById('refPatient').value = '';
  document.getElementById('refPhone').value = '';
  document.getElementById('refProduct').value = '';
  document.getElementById('refNotes').value = '';
  document.getElementById('refModalTitle').textContent = 'New Patient Referral';
  document.getElementById('modal-ref').classList.add('active'); 
}

function editReferral(id) {
  const r = referrals.find(x => String(x.id) === String(id));
  if(!r) return;
  document.getElementById('refId').value = r.id;
  document.getElementById('refPatient').value = r.patient_name;
  document.getElementById('refPhone').value = r.patient_phone || '';
  document.getElementById('refProduct').value = r.product;
  document.getElementById('refNotes').value = r.notes || '';
  document.getElementById('refModalTitle').textContent = 'Edit Referral Info';
  document.getElementById('modal-ref').classList.add('active');
}

function closeModal() { document.getElementById('modal-ref').classList.remove('active'); }

function toast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg; t.style.display = 'block';
  setTimeout(() => t.style.display = 'none', 2500);
}

function loadReferrals() {
  fetch('api.php?action=get_referrals').then(r=>r.json()).then(d=>{
    referrals = d.filter(r => String(r.doctor_id) === String(currentDoctorId));
    renderReferrals();
  });
}

function renderReferrals() {
  const container = document.getElementById('list-refs');
  if(referrals.length === 0) { container.innerHTML = '<div class="empty-state">No referrals submitted under your profile yet.</div>'; return; }
  
  container.innerHTML = referrals.map(r => `
    <div class="card">
      <div class="card-title">Patient: ${r.patient_name}</div>
      <button class="action-btn" onclick="editReferral(${r.id})"><i class="fa-solid fa-pen"></i></button>
      <div class="card-phone"><i class="fa-solid fa-phone" style="font-size:11px; color:var(--lt);"></i> ${r.patient_phone || 'N/A'}</div>
      <div class="card-sub">Advised: ${r.product}</div>
      <div class="card-meta">
        <span class="tag ${r.status==='Delivered'?'tag-green':'tag-amber'}">${r.status || 'Pending Setup'}</span>
        <span><i class="fa-solid fa-calendar"></i> ${r.referral_date}</span>
      </div>
      ${r.notes ? `<div style="font-size:11px; background:#f9faf9; padding:6px; border-radius:6px; margin-top:6px; color:#555;">${r.notes}</div>` : ''}
    </div>
  `).join('');
}

function handleSubmit(e) {
  e.preventDefault();
  
  // existing status or 'Pending' for new ones
  let existingStatus = 'Pending';
  const existingId = document.getElementById('refId').value;
  if(existingId) {
      const r = referrals.find(x => String(x.id) === String(existingId));
      if(r) existingStatus = r.status;
  }

  const payload = {
    id: existingId || null,
    referral_date: new Date().toISOString().split('T')[0],
    doctor_id: parseInt(currentDoctorId),
    patient_name: document.getElementById('refPatient').value,
    patient_phone: document.getElementById('refPhone').value,
    product: document.getElementById('refProduct').value,
    status: existingStatus, 
    notes: document.getElementById('refNotes').value
  };

  fetch('api.php?action=save_referral', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  })
  .then(res => res.json())
  .then(data => {
    if(data.success) {
      toast('Referral Saved Successfully!');
      closeModal();
      loadReferrals();
    } else {
      alert('Error submitting: ' + data.error);
    }
  });
}
</script>
</body>
</html>
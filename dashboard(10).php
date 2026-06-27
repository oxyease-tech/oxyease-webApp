<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<title>OxyEase Sales Tracker</title>
<style>
  *{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent;}
  body{font-family:'Segoe UI',system-ui,sans-serif;background:#f4f9f6;min-height:100vh;max-width:430px;margin:0 auto;overflow-x:hidden;}
  :root{--green:#1a6b3c;--dk:#145530;--lt:#2d9e5f;--blue:#2196c4;--lb:#4dc3e8;--bg:#f4f9f6;--card:#fff;--gray:#e8f0ec;--muted:#6b8c7a;--text:#1a2e24;--red:#e53935;--amber:#f59e0b;}
  .header{background:linear-gradient(135deg,var(--dk),var(--green));color:#fff;padding:20px 16px;border-bottom-left-radius:24px;border-bottom-right-radius:24px;box-shadow:0 4px 12px rgba(20,85,48,0.15);position:sticky;top:0;z-index:100;}
  .header-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;}
  .logo-text{font-size:22px;font-weight:800;letter-spacing:-0.5px;display:flex;align-items:center;gap:6px;}
  .logo-text span{color:var(--lb);}
  .logout-btn{background:rgba(255,255,255,0.15);color:#fff;border:none;padding:6px 12px;border-radius:12px;font-size:12px;font-weight:600;cursor:pointer;text-decoration:none;}
  .header-date{font-size:13px;color:rgba(255,255,255,0.75);font-weight:500;}
  .nav-tabs{display:flex;background:#fff;margin:12px 16px;padding:4px;border-radius:16px;box-shadow:0 2px 8px rgba(0,0,0,0.04);position:sticky;top:78px;z-index:90;}
  .tab-btn{flex:1;background:none;border:none;padding:10px 4px;font-size:12px;font-weight:700;color:var(--muted);border-radius:12px;cursor:pointer;transition:all 0.2s;display:flex;flex-direction:column;align-items:center;gap:4px;}
  .tab-btn.active{background:var(--gray);color:var(--dk);}
  .tab-btn i{font-size:16px;}
  .content-section{display:none;padding:0 16px 100px 16px;animation:fadeIn 0.2s ease-out;}
  .content-section.active{display:block;}
  @keyframes fadeIn{from{opacity:0;transform:translateY(8px);}to{opacity:1;transform:translateY(0);}}
  .stats-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;}
  .stat-card{background:var(--card);padding:14px;border-radius:20px;box-shadow:0 2px 8px rgba(0,0,0,0.03);display:flex;flex-direction:column;gap:4px;border:1px solid rgba(26,107,60,0.05);}
  .stat-card .val{font-size:24px;font-weight:800;color:var(--text);}
  .stat-card .lbl{font-size:11px;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:0.5px;}
  .stat-card.prime{background:linear-gradient(135deg,#eef9f3,rgba(33,150,196,0.05));}
  .stat-card.prime .val{color:var(--green);}
  .section-title{font-size:16px;font-weight:700;color:var(--text);margin:16px 0 12px 4px;display:flex;justify-content:space-between;align-items:center;}
  .card{background:var(--card);border-radius:20px;padding:16px;margin-bottom:12px;box-shadow:0 2px 8px rgba(0,0,0,0.03);border:1px solid rgba(0,0,0,0.02);position:relative;overflow:hidden;}
  .card.clickable-dr{cursor:pointer;transition:background 0.2s, transform 0.1s;}
  .card.clickable-dr:active{background:#fafdfb;transform:scale(0.99);}
  .card-title{font-size:15px;font-weight:700;color:var(--text);margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis; padding-right:35px;}
  .card.clickable-dr .card-title{color:var(--green);text-decoration:underline;text-underline-offset:3px;}
  .card-sub{font-size:12px;color:var(--muted);margin-bottom:8px;display:flex;align-items:center;gap:4px;}
  .card-meta{font-size:11px;color:var(--muted);display:flex;gap:12px;margin-top:8px;padding-top:8px;border-top:1px dashed #f0f5f2;}
  .tag{padding:3px 8px;border-radius:8px;font-size:10px;font-weight:700;text-transform:uppercase;display:inline-block;}
  .tag-green{background:#e8f7ee;color:#1e7e43;}
  .tag-blue{background:#e2f3fa;color:#1d7ba2;}
  .tag-amber{background:#fff4e5;color:#b26a06;}
  .tag-gray{background:#f0f4f2;color:#557261;}
  .score-badge{position:absolute;top:16px;right:16px;background:var(--gray);color:var(--dk);font-size:11px;font-weight:800;padding:4px 8px;border-radius:10px;}
  .action-btn{position:absolute;top:16px;right:16px;background:#f0f4f2;color:var(--green);border:none;padding:6px;border-radius:8px;cursor:pointer;transition:0.2s;z-index:10;}
  .action-btn:active{transform:scale(0.9);}
  .fab{position:fixed;bottom:24px;right:24px;width:56px;height:56px;background:var(--green);color:#fff;border-radius:28px;display:flex;align-items:center;justify-content:center;font-size:24px;box-shadow:0 4px 16px rgba(26,107,60,0.4);border:none;cursor:pointer;z-index:999;transition:transform 0.2s;}
  .fab:active{transform:scale(0.9);}
  .modal{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(20,85,48,0.4);backdrop-filter:blur(4px);display:none;justify-content:center;align-items:flex-end;z-index:1000;}
  .modal.active{display:flex;}
  .modal-content{background:#fff;width:100%;max-width:430px;border-top-left-radius:24px;border-top-right-radius:24px;padding:20px 16px;max-height:88vh;overflow-y:auto;box-shadow:0 -4px 24px rgba(0,0,0,0.1);animation:slideUp 0.25s ease-out;}
  @keyframes slideUp{from{transform:translateY(100%);}to{transform:translateY(0);}}
  .modal-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid #e8f0ec;}
  .modal-title{font-size:17px;font-weight:700;color:var(--text);}
  .close-btn{background:none;border:none;font-size:20px;color:var(--muted);cursor:pointer;}
  .form-group{margin-bottom:14px;}
  .form-label{display:block;font-size:12px;font-weight:700;color:var(--text);margin-bottom:6px;text-transform:uppercase;letter-spacing:0.3px;}
  .form-control{width:100%;padding:11px 14px;border:1.5px solid #d8e5de;border-radius:12px;font-size:14px;color:var(--text);background:#fafdfb;transition:border-color 0.2s;}
  .form-control:focus{outline:none;border-color:var(--green);background:#fff;}
  .btn-group{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:20px;}
  .btn{padding:12px;border-radius:12px;font-size:14px;font-weight:700;border:none;cursor:pointer;text-align:center;text-decoration:none;}
  .btn-prime{background:var(--green);color:#fff;}
  .btn-prime:active{background:var(--dk);}
  .btn-sub{background:var(--gray);color:var(--dk);}
  .empty-state{text-align:center;padding:40px 20px;color:var(--muted);font-size:13px;font-weight:500;}
  .toast{position:fixed;bottom:90px;left:50%;transform:translateX(-50%);background:var(--text);color:#fff;padding:10px 20px;border-radius:30px;font-size:12px;font-weight:600;box-shadow:0 4px 12px rgba(0,0,0,0.15);z-index:2000;display:none;}
  .product-chips{display:flex;flex-wrap:wrap;gap:8px;margin-top:6px;max-height:160px;overflow-y:auto;padding:4px 0;}
  .chip{padding:6px 12px;border-radius:10px;background:#f0f4f2;font-size:12px;font-weight:600;color:var(--muted);cursor:pointer;border:1px solid transparent;}
  .chip.active{background:#e8f7ee;color:#1e7e43;border-color:#1e7e43;}
  .cat-header{font-size:11px;font-weight:800;color:var(--green);width:100%;margin-top:8px;margin-bottom:2px;text-transform:uppercase;letter-spacing:0.5px;}
  .mini-ref-card{background:#fafdfb; border:1px solid #e8f0ec; padding:12px; border-radius:14px; margin-bottom:10px; position:relative;}
  .mini-ref-title{font-size:14px; font-weight:700; color:var(--text); padding-right:25px;}
  .mini-ref-detail{font-size:12px; color:var(--muted); margin-top:2px;}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="header">
  <div class="header-top">
    <div class="logo-text">OxyEase <span>Tracker</span></div>
    <a href="logout.php" class="logout-btn">Logout</a>
  </div>
  <div class="header-date" id="headerDate">Loading...</div>
</div>

<div class="nav-tabs">
  <button class="tab-btn active" onclick="switchTab('dash')"><i class="fa-solid fa-chart-pie"></i>Home</button>
  <?php if ($_SESSION['role'] === 'admin'): ?>
    <button class="tab-btn" onclick="switchTab('hosp')"><i class="fa-solid fa-hospital"></i>Hospitals</button>
    <button class="tab-btn" onclick="switchTab('docs')"><i class="fa-solid fa-user-md"></i>Doctors</button>
    <button class="tab-btn" onclick="switchTab('visits')"><i class="fa-solid fa-route"></i>Visits</button>
  <?php endif; ?>
  <button class="tab-btn" onclick="switchTab('refs')"><i class="fa-solid fa-handshake"></i>Referrals</button>
</div>

<div id="sec-dash" class="content-section active">
  <div class="stats-grid">
    <div class="stat-card prime"><div class="val" id="stat-today">0</div><div class="lbl">Visits Today</div></div>
    <div class="stat-card"><div class="val" id="stat-week">0</div><div class="lbl">This Week</div></div>
    <div class="stat-card"><div class="val" id="stat-follow">0</div><div class="lbl">Follow Ups</div></div>
    <div class="stat-card"><div class="val" id="stat-ref">0</div><div class="lbl">Total Referrals</div></div>
  </div>
  
  <div class="section-title">
    Recent Field Activity 
    <?php if ($_SESSION['role'] === 'admin'): ?>
    <a href="export.php" class="logout-btn" style="background:var(--blue); display:inline-flex; align-items:center; gap:6px; text-decoration:none;">
        <i class="fa-solid fa-file-excel"></i> Export Report
    </a>
    <?php endif; ?>
  </div>
  <div id="dash-recent"></div>
</div>

<?php if ($_SESSION['role'] === 'admin'): ?>
    <div id="sec-hosp" class="content-section">
      <div class="section-title">Hospitals Registered <button class="logout-btn" style="background:var(--green)" onclick="openHospModal()">+ Add</button></div>
      <div id="list-hosp"></div>
    </div>

    <div id="sec-docs" class="content-section">
      <div class="section-title">Doctor Database <button class="logout-btn" style="background:var(--green)" onclick="openDocModal()">+ Add</button></div>
      <div id="list-docs"></div>
    </div>

    <div id="sec-visits" class="content-section">
      <div class="section-title">Field Logs <button class="logout-btn" style="background:var(--green)" onclick="openVisitModal()">+ New Log</button></div>
      <div id="list-visits"></div>
    </div>
<?php endif; ?>

<div id="sec-refs" class="content-section">
  <div class="section-title">Patient Referrals <button class="logout-btn" style="background:var(--green)" onclick="openRefModal()">+ New Ref</button></div>
  <div id="list-refs"></div>
</div>

<button class="fab" id="globalFab" onclick="handleFabAction()"><i class="fa-solid fa-plus"></i></button>
<div class="toast" id="toast">Saved!</div>

<div class="modal" id="modal-hosp"><div class="modal-content"><div class="modal-header"><div class="modal-title" id="hospModalTitle">Add Hospital</div><button class="close-btn" onclick="closeModal('modal-hosp')">&times;</button></div><form onsubmit="handleSubmit(event, 'save_hospital')"><input type="hidden" id="hospId"><div class="form-group"><label class="form-label">Hospital Name</label><input type="text" id="hospName" class="form-control" required></div><div class="form-group"><label class="form-label">Area</label><input type="text" id="hospArea" class="form-control" required></div><div class="form-group"><label class="form-label">City</label><input type="text" id="hospCity" class="form-control" value="Bengaluru" required></div><div class="form-group"><label class="form-label">Type</label><select id="hospType" class="form-control"><option value="Corporate">Corporate</option><option value="Trust">Trust</option><option value="Govt">Government</option><option value="Clinic">Private Clinic</option></select></div><div class="form-group"><label class="form-label">Contact Info</label><input type="text" id="hospContact" class="form-control"></div><div class="btn-group"><button type="button" class="btn btn-sub" onclick="closeModal('modal-hosp')">Cancel</button><button type="submit" class="btn btn-prime">Save Hospital</button></div></form></div></div>
<div class="modal" id="modal-doc"><div class="modal-content"><div class="modal-header"><div class="modal-title" id="docModalTitle">Add Doctor</div><button class="close-btn" onclick="closeModal('modal-doc')">&times;</button></div><form onsubmit="handleSubmit(event, 'save_doctor')"><input type="hidden" id="docId"><div class="form-group"><label class="form-label">Doctor Name</label><input type="text" id="docName" class="form-control" required></div><div class="form-group"><label class="form-label">Specialty</label><input type="text" id="docSpecialty" class="form-control" placeholder="e.g. Pulmonologist" required></div><div class="form-group"><label class="form-label">Hospital Mapping</label><select id="docHosp" class="form-control" required></select></div><div class="form-group"><label class="form-label">Phone</label><input type="tel" id="docPhone" class="form-control"></div><div class="form-group"><label class="form-label">Email</label><input type="email" id="docEmail" class="form-control"></div><div class="form-group"><label class="form-label">Notes</label><textarea id="docNotes" class="form-control" rows="2"></textarea></div><div class="btn-group"><button type="button" class="btn btn-sub" onclick="closeModal('modal-doc')">Cancel</button><button type="submit" class="btn btn-prime">Save Doctor</button></div></form></div></div>
<div class="modal" id="modal-visit"><div class="modal-content"><div class="modal-header"><div class="modal-title" id="visitModalTitle">Log Field Visit</div><button class="close-btn" onclick="closeModal('modal-visit')">&times;</button></div><form onsubmit="handleSubmit(event, 'save_visit')"><input type="hidden" id="visitId"><div class="form-group"><label class="form-label">Date</label><input type="date" id="visitDate" class="form-control" required></div><div class="form-group"><label class="form-label">Hospital</label><select id="visitHosp" class="form-control" onchange="filterDoctorsByHosp()" required></select></div><div class="form-group"><label class="form-label">Doctor Meet</label><select id="visitDoc" class="form-control" required></select></div><div class="form-group"><label class="form-label">Purpose</label><input type="text" id="visitPurpose" class="form-control" placeholder="Routine, Demo, Followup" required></div><div class="form-group"><label class="form-label">Pitched Product</label><div class="product-chips" id="visitCustomChips"><div class="cat-header">Oxygen Concentrators</div><div class="chip" onclick="toggleProductChip(this, 'AirSep VisionAire 5')">AirSep VisionAire 5</div><div class="chip" onclick="toggleProductChip(this, 'Philips EverFlo 5 LPM')">Philips EverFlo 5 LPM</div><div class="chip" onclick="toggleProductChip(this, 'Oxypure 5 Litre')">Oxypure 5 Litre</div><div class="chip" onclick="toggleProductChip(this, 'OxyFlow 5 Litre')">OxyFlow 5 Litre</div><div class="chip" onclick="toggleProductChip(this, 'DeVilbiss 5 Litre')">DeVilbiss 5 Litre</div><div class="chip" onclick="toggleProductChip(this, 'DeVilbiss 10 Liter')">DeVilbiss 10 Liter</div><div class="chip" onclick="toggleProductChip(this, 'AirSep NewLife Intensity 10')">AirSep NewLife 10L</div><div class="cat-header">Portable POCs</div><div class="chip" onclick="toggleProductChip(this, 'AirSep Eclipse 5')">AirSep Eclipse 5</div><div class="chip" onclick="toggleProductChip(this, 'AirSep FreeStyle Comfort')">AirSep FreeStyle Comfort</div><div class="chip" onclick="toggleProductChip(this, 'DeVilbiss iGo2 POC')">DeVilbiss iGo2 POC</div><div class="chip" onclick="toggleProductChip(this, 'Inogen One G5')">Inogen One G5</div><div class="chip" onclick="toggleProductChip(this, 'Oxlife Independence Travel')">Oxlife Independence</div><div class="cat-header">PAP / CPAP Equipment</div><div class="chip" onclick="toggleProductChip(this, 'Reve Auto CPAP')">Reve Auto CPAP</div><div class="chip" onclick="toggleProductChip(this, 'Auto CPAP Philips DreamStation')">Philips DreamStation CPAP</div><div class="cat-header">BiPAP & NIV Systems</div><div class="chip" onclick="toggleProductChip(this, 'Resmed Lumis 100 VPAP ST')">Resmed Lumis 100 ST</div><div class="chip" onclick="toggleProductChip(this, 'Philips DreamStation BiPAP Pro')">DreamStation BiPAP Pro</div><div class="chip" onclick="toggleProductChip(this, 'Auto Bipap Philips DreamStation')">DreamStation Auto BiPAP</div><div class="chip" onclick="toggleProductChip(this, 'Philips DreamStation AVAPS')">DreamStation AVAPS</div><div class="chip" onclick="toggleProductChip(this, 'VT 60 ST Deckmount Respirare')">VT 60 ST Respirare</div><div class="cat-header">Home Ventilation</div><div class="chip" onclick="toggleProductChip(this, 'Philips Trilogy Evo Ventilator')">Philips Trilogy Evo</div><div class="chip" onclick="toggleProductChip(this, 'Philips BIPAP A40 NIV Ventilator')">Philips BiPAP A40</div><div class="cat-header">Consumables & Diagnostics</div><div class="chip" onclick="toggleProductChip(this, 'HuRes Vented Full Face Mask')">HuRes Full Face Mask</div><div class="chip" onclick="toggleProductChip(this, 'HuRes Nasal Vented CPAP Mask')">HuRes Nasal Mask</div><div class="chip" onclick="toggleProductChip(this, 'Zacurate 500DL Pulse Oximeter')">Zacurate Pulse Oximeter</div><div class="chip" onclick="toggleProductChip(this, 'Medical Oxygen Cylinder Setup')">Oxygen Cylinder</div></div><div style="display:flex; gap:8px; margin-top:8px;"><input type="text" id="customVisitProd" class="form-control" style="padding:6px 12px;" placeholder="Type other equipment name..."><button type="button" class="btn btn-prime" style="padding:6px 16px; font-size:12px; border-radius:12px;" onclick="addCustomVisitChip()">Add</button></div></div><div class="form-group"><label class="form-label">Status</label><select id="visitStatus" class="form-control"><option value="Interested">Interested</option><option value="Demo Requested">Demo Requested</option><option value="Stock Ordered">Stock Ordered</option><option value="Not Interested">Not Interested</option></select></div><div class="form-group"><label class="form-label">Notes / Remarks</label><textarea id="visitNotes" class="form-control" rows="2"></textarea></div><div class="btn-group"><button type="button" class="btn btn-sub" onclick="closeModal('modal-visit')">Cancel</button><button type="submit" class="btn btn-prime">Save Visit</button></div></form></div></div>
<div class="modal" id="modal-ref"><div class="modal-content"><div class="modal-header"><div class="modal-title" id="refModalTitle">New Patient Referral</div><button class="close-btn" onclick="closeModal('modal-ref')">&times;</button></div><form onsubmit="handleSubmit(event, 'save_referral')"><input type="hidden" id="refId"><div class="form-group"><label class="form-label">Referral Date</label><input type="date" id="refDate" class="form-control" required></div><div class="form-group"><label class="form-label">Referring Doctor</label><select id="refDoc" class="form-control" required></select></div><div class="form-group"><label class="form-label">Patient Name / Case ID</label><input type="text" id="refPatient" class="form-control" required></div><div class="form-group"><label class="form-label">Patient Contact Number</label><input type="tel" id="refPhone" class="form-control" placeholder="Enter mobile number"></div><div class="form-group"><label class="form-label">Product Advised</label><input type="text" id="refProduct" class="form-control" list="product-suggestions" placeholder="Type or select a product..." required><datalist id="product-suggestions"><option value="AirSep VisionAire 5"></option><option value="AirSep Eclipse 5"></option><option value="AirSep FreeStyle Comfort"></option><option value="AirSep NewLife Intensity 10"></option><option value="Philips EverFlo 5 LPM"></option><option value="Oxypure 5 Litre"></option><option value="OxyFlow 5 Litre"></option><option value="DeVilbiss 5 Litre"></option><option value="DeVilbiss 10 Liter"></option><option value="DeVilbiss iGo2 POC"></option><option value="Inogen One G5"></option><option value="Oxlife Independence Travel"></option><option value="Reve Auto CPAP"></option><option value="Auto CPAP Philips DreamStation"></option><option value="Resmed Lumis 100 VPAP ST"></option><option value="Philips DreamStation BiPAP Pro"></option><option value="Auto Bipap Philips DreamStation"></option><option value="Philips DreamStation AVAPS"></option><option value="VT 60 ST Deckmount Respirare"></option><option value="Philips Trilogy Evo Ventilator"></option><option value="Philips BIPAP A40 NIV Ventilator"></option><option value="HuRes Vented Full Face Mask"></option><option value="HuRes Nasal Vented CPAP Mask"></option><option value="Zacurate 500DL Pulse Oximeter"></option><option value="Medical Oxygen Cylinder Setup"></option></datalist></div><div class="form-group"><label class="form-label">Status</label><select id="refStatus" class="form-control"><option value="Pending">Pending Setup</option><option value="Delivered">Delivered & Active</option><option value="Cancelled">Cancelled</option></select></div><div class="form-group"><label class="form-label">Notes</label><textarea id="refNotes" class="form-control" rows="2"></textarea></div><div class="btn-group"><button type="button" class="btn btn-sub" onclick="closeModal('modal-ref')">Cancel</button><button type="submit" class="btn btn-prime">Save Referral</button></div></form></div></div>
<div class="modal" id="modal-view-dr-refs"><div class="modal-content"><div class="modal-header"><div class="modal-title" id="viewDrRefsTitle">Doctor's Referrals</div><button class="close-btn" onclick="closeModal('modal-view-dr-refs')">&times;</button></div><div id="dr-refs-container" style="max-height: 50vh; overflow-y: auto; padding-bottom:10px;"></div><button type="button" class="btn btn-sub" style="width:100%; margin-top:10px;" onclick="closeModal('modal-view-dr-refs')">Close Window</button></div></div>

<div class="modal" id="modal-install">
    <div class="modal-content">
        <div class="modal-header">
            <div class="modal-title">Finalize Installation</div>
            <button class="close-btn" onclick="closeModal('modal-install')">×</button>
        </div>
        <form onsubmit="confirmInstallation(event)">
            <input type="hidden" id="installRefId">
            
            <div class="form-group"><label class="form-label">Equipment Details</label>
                <div style="display:flex; gap:8px; margin-bottom:8px;">
                    <input type="text" id="equipMake" class="form-control" placeholder="Make (e.g. Philips)" required>
                    <input type="text" id="equipModel" class="form-control" placeholder="Model (e.g. EverFlo)" required>
                </div>
                <input type="text" id="serialNum" class="form-control" placeholder="Serial Number" required>
            </div>

            <div class="form-group"><label class="form-label">Financial Breakdown (₹)</label>
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:8px; margin-bottom:8px;">
                    <input type="number" id="advRent" class="form-control" placeholder="Advance Rent" required>
                    <input type="number" id="secDep" class="form-control" placeholder="Security Deposit" required>
                    <input type="number" id="consumables" class="form-control" placeholder="Consumables" required>
                    <input type="number" id="transport" class="form-control" placeholder="Transport" required>
                </div>
                <select id="payStatus" class="form-control">
                    <option value="Pending">Payment Pending</option>
                    <option value="Paid">Payment Collected</option>
                </select>
            </div>

            <div class="form-group"><label class="form-label">Proof Photo</label>
                <input type="file" id="installPhoto" class="form-control" accept="image/*" capture="environment">
            </div>
            <div class="form-group"><label class="form-label">Customer Signature</label>
                <canvas id="sigCanvas" style="border:1px solid #ccc; width:100%; height:120px; background:#fafdfb; border-radius:8px;"></canvas>
                <button type="button" class="btn btn-sub" style="width:100%; padding:8px; margin-top:5px; font-size:12px;" onclick="clearSignature()">Clear Signature</button>
            </div>
            <button type="submit" class="btn btn-prime" style="width:100%">Finalize Installation</button>
        </form>
    </div>
</div>

<div class="modal" id="modal-view-ref-details">
    <div class="modal-content" style="max-height: 90vh;">
        <div class="modal-header">
            <div class="modal-title">Installation Details</div>
            <button class="close-btn" onclick="closeModal('modal-view-ref-details')">×</button>
        </div>
        <div id="ref-details-body" style="font-size: 14px; color: var(--text); line-height: 1.6;">
            </div>
        <button type="button" class="btn btn-sub" style="width:100%; margin-top:15px;" onclick="closeModal('modal-view-ref-details')">Close Window</button>
    </div>
    <!-- Renewal Modal -->
<div class="modal" id="modal-renewal">
    <div class="modal-content">
        <div class="modal-header">
            <div class="modal-title">Record Renewal</div>
            <button class="close-btn" onclick="closeModal('modal-renewal')">&times;</button>
        </div>
        <form onsubmit="saveRenewal(event)">
            <input type="hidden" id="renewRefId">
            <div class="form-group"><label class="form-label">Renewal Date</label><input type="date" id="renewDate" class="form-control" required></div>
            <div class="form-group"><label class="form-label">Amount Paid</label><input type="number" id="renewAmount" class="form-control" required></div>
            <button type="submit" class="btn btn-prime">Save Renewal</button>
        </form>
    </div>
</div>
</div>

<script>
let currentTab = 'dash';
let hospitals = [], doctors = [], visits = [], referrals = [];
let selectedProducts = [];

document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('headerDate').textContent = 'Tracking Portal , ' + new Date().toLocaleDateString('en-IN', {weekday:'short', day:'numeric', month:'short'});
  loadData();
});

function switchTab(t) {
  currentTab = t;
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.querySelectorAll('.content-section').forEach(s => s.classList.remove('active'));
  
  const targetBtn = document.querySelector(`button[onclick="switchTab('${t}')"]`);
  if(targetBtn) targetBtn.classList.add('active');
  
  const targetSec = document.getElementById(`sec-${t}`);
  if(targetSec) targetSec.classList.add('active');
}

function handleFabAction() {
  if(currentTab === 'hosp') openHospModal();
  else if(currentTab === 'docs') openDocModal();
  else if(currentTab === 'refs') openRefModal();
  else openVisitModal();
}

function toast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg; t.style.display = 'block';
  setTimeout(() => t.style.display = 'none', 2500);
}

function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }

function toggleProductChip(el, pName) {
  el.classList.toggle('active');
  if(el.classList.contains('active')) {
    if(!selectedProducts.includes(pName)) selectedProducts.push(pName);
  } else {
    selectedProducts = selectedProducts.filter(x => x !== pName);
  }
}

function addCustomVisitChip() {
  const input = document.getElementById('customVisitProd');
  const val = input.value.trim();
  if(!val) return;
  
  const container = document.getElementById('visitCustomChips');
  const newChip = document.createElement('div');
  newChip.className = 'chip active';
  newChip.textContent = val;
  newChip.onclick = function() { toggleProductChip(this, val); };
  
  container.appendChild(newChip);
  if(!selectedProducts.includes(val)) selectedProducts.push(val);
  input.value = '';
}

function loadData() {
  const fetchOpt = {credentials: 'include'};

  fetch('api.php?action=get_stats', fetchOpt).then(r=>r.json()).then(d=>{
    document.getElementById('stat-today').textContent = d.today||0;
    document.getElementById('stat-week').textContent = d.week||0;
    document.getElementById('stat-follow').textContent = d.followups||0;
    document.getElementById('stat-ref').textContent = d.referrals||0;
  }).catch(err => console.error(err));
  
  fetch('api.php?action=get_hospitals', fetchOpt).then(r=>r.json()).then(d=>{ 
      hospitals = Array.isArray(d) ? d : []; 
      renderHospitals(); 
      populateDropdowns(); 
  }).catch(err => console.error(err));
  
  fetch('api.php?action=get_doctors', fetchOpt).then(r=>r.json()).then(d=>{ 
      doctors = Array.isArray(d) ? d : []; 
      renderDoctors(); 
      populateDropdowns(); 
  }).catch(err => console.error(err));
  
  fetch('api.php?action=get_visits', fetchOpt).then(r=>r.json()).then(d=>{ 
      visits = Array.isArray(d) ? d : []; 
      renderVisits(); 
      renderRecent(); 
  }).catch(err => console.error(err));
  
  fetch('api.php?action=get_referrals', fetchOpt).then(r=>r.json()).then(d=>{ 
      referrals = Array.isArray(d) ? d : []; 
      renderReferrals(); 
  }).catch(err => console.error(err));
}

function populateDropdowns() {
  const hDrop = document.getElementById('docHosp');
  if(hDrop) {
    hDrop.innerHTML = '<option value="">-- Choose Hospital --</option>';
    hospitals.forEach(h => hDrop.innerHTML += `<option value="${h.id}">${h.name}</option>`);
  }
  const vHosp = document.getElementById('visitHosp');
  if(vHosp) {
    vHosp.innerHTML = '<option value="">-- Choose Hospital --</option>';
    hospitals.forEach(h => vHosp.innerHTML += `<option value="${h.id}">${h.name}</option>`);
  }
  const rDoc = document.getElementById('refDoc');
  if(rDoc) {
    rDoc.innerHTML = '<option value="">-- Choose Doctor --</option>';
    doctors.forEach(d => rDoc.innerHTML += `<option value="${d.id}">${d.name} (${d.specialty})</option>`);
  }
}

function filterDoctorsByHosp() {
  const hId = document.getElementById('visitHosp').value;
  const vDoc = document.getElementById('visitDoc');
  vDoc.innerHTML = '<option value="">-- Choose Doctor --</option>';
  doctors.filter(d => String(d.hospital_id) === String(hId)).forEach(d => {
    vDoc.innerHTML += `<option value="${d.id}">${d.name}</option>`;
  });
}

function renderHospitals() {
  const container = document.getElementById('list-hosp');
  if(!container) return;
  if(hospitals.length === 0) { container.innerHTML = '<div class="empty-state">No hospitals registered yet.</div>'; return; }
  container.innerHTML = hospitals.map(h => `
    <div class="card">
      <div class="card-title">${h.name}</div>
      <button class="action-btn" onclick="editHospital(${h.id}, event)"><i class="fa-solid fa-pen"></i></button>
      <div class="card-sub"><i class="fa-solid fa-location-dot"></i> ${h.area}, ${h.city}</div>
      <div class="card-meta">
        <span class="tag tag-blue">${h.type}</span>
        <span><i class="fa-solid fa-phone"></i> ${h.contact || 'N/A'}</span>
      </div>
    </div>
  `).join('');
}

function showDoctorReferrals(drId, drName) {
  document.getElementById('viewDrRefsTitle').textContent = `${drName}'s Referrals`;
  const container = document.getElementById('dr-refs-container');
  const filtered = referrals.filter(r => String(r.doctor_id) === String(drId));
  
  if(filtered.length === 0) {
    container.innerHTML = '<div class="empty-state" style="padding:20px 0;">No patient referrals recorded for this doctor yet.</div>';
  } else {
    container.innerHTML = filtered.map(r => `
      <div class="mini-ref-card">
        <div class="mini-ref-title">Patient: ${r.patient_name}</div>
        <button class="action-btn" style="top:10px; right:10px; padding:4px;" onclick="editReferral(${r.id}, event)"><i class="fa-solid fa-pen" style="font-size:10px;"></i></button>
        <div class="mini-ref-detail" style="color: var(--green); font-weight: 600;"><i class="fa-solid fa-phone" style="font-size:11px;"></i> ${r.patient_phone || 'N/A'}</div>
        <div class="mini-ref-detail"><strong>Device:</strong> ${r.product}</div>
        <div class="mini-ref-detail"><strong>Date:</strong> ${r.referral_date}</div>
        <div style="margin-top:6px;"><span class="tag ${r.status==='Delivered'?'tag-green':'tag-amber'}">${r.status}</span></div>
      </div>
    `).join('');
  }
  openModal('modal-view-dr-refs');
}

function renderDoctors() {
  const container = document.getElementById('list-docs');
  if(!container) return;
  if(doctors.length === 0) { container.innerHTML = '<div class="empty-state">No doctors added yet.</div>'; return; }
  container.innerHTML = doctors.map(d => `
    <div class="card clickable-dr" onclick="showDoctorReferrals('${d.id}', '${d.name.replace(/'/g, "\\'")}')">
      <div class="score-badge">Refs: ${d.referral_score||0}</div>
      <button class="action-btn" style="right:75px;" onclick="editDoctor(${d.id}, event)"><i class="fa-solid fa-pen"></i></button>
      <div class="card-title">${d.name} <i class="fa-solid fa-chevron-right" style="font-size:10px; margin-left:2px; opacity:0.6;"></i></div>
      <div class="card-sub"><i class="fa-solid fa-stethoscope"></i> ${d.specialty}</div>
      <div class="card-meta">
        <span><i class="fa-solid fa-building"></i> ${d.hospital_name || 'Unmapped'}</span>
      </div>
    </div>
  `).join('');
}

function renderVisits() {
  const container = document.getElementById('list-visits');
  if(!container) return;
  if(visits.length === 0) { container.innerHTML = '<div class="empty-state">No field logs found.</div>'; return; }
  
  container.innerHTML = visits.map(v => {
    let pitched = 'None';
    if (v.products) {
      if (Array.isArray(v.products)) { pitched = v.products.join(', '); } 
      else {
        try { 
            let parsed = JSON.parse(v.products); 
            pitched = Array.isArray(parsed) ? parsed.join(', ') : parsed;
        } catch(e) { pitched = v.products; }
      }
    }
    return `
    <div class="card">
      <div class="card-title">Dr. ${v.doctor_name || 'Unknown'}</div>
      <div class="card-sub"><i class="fa-solid fa-building"></i> ${v.hospital_name || 'N/A'}</div>
      <div style="font-size:12px; margin:4px 0; color:var(--text)"><strong>Purpose:</strong> ${v.purpose || 'N/A'}</div>
      <div style="font-size:12px; color:var(--muted)"><strong>Pitched:</strong> ${pitched}</div>
      <div class="card-meta">
        <span class="tag ${v.status === 'Interested' ? 'tag-green' : 'tag-amber'}">${v.status || 'Logged'}</span>
        <span><i class="fa-solid fa-calendar"></i> ${v.visit_date || 'N/A'}</span>
      </div>
      ${v.notes ? `<div style="font-size:11px; background:#f9faf9; padding:6px; border-radius:6px; margin-top:8px; color:#444;">${v.notes}</div>` : ''}
    </div>
    `;
  }).join('');
}

function renderRecent() {
  const container = document.getElementById('dash-recent');
  if(!container) return;
  if(visits.length === 0) { container.innerHTML = '<div class="empty-state">No recent activity.</div>'; return; }
  const recent = visits.slice(0, 3);
  container.innerHTML = recent.map(v => `
    <div class="card">
      <div class="card-title">Dr. ${v.doctor_name}</div>
      <div class="card-sub">${v.hospital_name}</div>
      <div class="card-meta"><span class="tag tag-green">${v.status}</span><span>${v.visit_date}</span></div>
    </div>
  `).join('');
}

function renderReferrals() {
  const container = document.getElementById('list-refs');
  if(!container) return;
  if(referrals.length === 0) { container.innerHTML = '<div class="empty-state">No patient referrals tracked yet.</div>'; return; }
  
  const userRole = '<?php echo $_SESSION["role"]; ?>';

  container.innerHTML = referrals.map(r => {
    let editBtn = (userRole === 'admin') ? 
        `<button class="action-btn" onclick="editReferral(${r.id}, event)"><i class="fa-solid fa-pen"></i></button>` : '';

    let installBtn = (userRole !== 'admin' && r.status === 'Pending') ? 
        `<button class="btn btn-prime" style="padding:4px 8px; font-size:10px; margin-left:10px;" onclick="markInstalled(${r.id})">Mark Installed</button>` : '';

    // THE MISSING VIEW DETAILS BUTTON
    let viewDetailsBtn = (userRole === 'admin' && r.status === 'Delivered') ?
        `<button class="btn btn-sub" style="padding:4px 8px; font-size:10px; margin-left:10px; width:auto; display:inline-block;" onclick="showRefDetails(${r.id})"><i class="fa-solid fa-eye"></i> View Details</button>` : '';

    return `
    <div class="card">
      <div class="card-title">Patient: ${r.patient_name}</div>
      ${editBtn}
      
      <div class="card-sub" style="color: var(--green); font-size:12px; margin-bottom:6px; font-weight:600;"><i class="fa-solid fa-phone" style="font-size:11px;"></i> ${r.patient_phone || 'N/A'}</div>
      <div class="card-sub">Referred By: Dr. ${r.doctor_name || 'Unknown'}</div>
      <div style="font-size:12px; color:var(--text)"><strong>Advised Device:</strong> ${r.product}</div>
      
      <div class="card-meta">
        <span class="tag ${r.status==='Delivered'?'tag-green':'tag-amber'}">${r.status}</span>
        ${installBtn}
        ${viewDetailsBtn}
        <span><i class="fa-solid fa-calendar"></i> ${r.referral_date}</span>
      </div>
    </div>
    `;
  }).join('');
}

function editHospital(id, e) {
  if(e) e.stopPropagation();
  const h = hospitals.find(x => String(x.id) === String(id));
  if(!h) return;
  document.getElementById('hospId').value = h.id;
  document.getElementById('hospName').value = h.name;
  document.getElementById('hospArea').value = h.area;
  document.getElementById('hospCity').value = h.city;
  document.getElementById('hospType').value = h.type;
  document.getElementById('hospContact').value = h.contact || '';
  document.getElementById('hospModalTitle').textContent = 'Edit Hospital';
  openModal('modal-hosp');
}

function editDoctor(id, e) {
  if(e) e.stopPropagation();
  const d = doctors.find(x => String(x.id) === String(id));
  if(!d) return;
  document.getElementById('docId').value = d.id;
  document.getElementById('docName').value = d.name;
  document.getElementById('docSpecialty').value = d.specialty;
  document.getElementById('docHosp').value = d.hospital_id;
  document.getElementById('docPhone').value = d.phone || '';
  document.getElementById('docEmail').value = d.email || '';
  document.getElementById('docNotes').value = d.notes || '';
  document.getElementById('docModalTitle').textContent = 'Edit Doctor';
  openModal('modal-doc');
}

function editReferral(id, e) {
  if(e) e.stopPropagation();
  const r = referrals.find(x => String(x.id) === String(id));
  if(!r) return;
  document.getElementById('refId').value = r.id;
  document.getElementById('refDate').value = r.referral_date;
  document.getElementById('refDoc').value = r.doctor_id;
  document.getElementById('refPatient').value = r.patient_name;
  document.getElementById('refPhone').value = r.patient_phone || '';
  document.getElementById('refProduct').value = r.product;
  document.getElementById('refStatus').value = r.status;
  document.getElementById('refNotes').value = r.notes || '';
  document.getElementById('refModalTitle').textContent = 'Edit Referral';
  openModal('modal-ref');
}

function openHospModal() {
  document.getElementById('hospId').value = '';
  document.getElementById('hospName').value = '';
  document.getElementById('hospArea').value = '';
  document.getElementById('hospContact').value = '';
  document.getElementById('hospModalTitle').textContent = 'Add Hospital';
  openModal('modal-hosp');
}

function openDocModal() {
  document.getElementById('docId').value = '';
  document.getElementById('docName').value = '';
  document.getElementById('docSpecialty').value = '';
  document.getElementById('docPhone').value = '';
  document.getElementById('docEmail').value = '';
  document.getElementById('docNotes').value = '';
  document.getElementById('docModalTitle').textContent = 'Add Doctor';
  openModal('modal-doc');
}

function openVisitModal() {
  document.getElementById('visitId').value = '';
  document.getElementById('visitDate').value = new Date().toISOString().split('T')[0];
  document.getElementById('visitPurpose').value = '';
  document.getElementById('visitNotes').value = '';
  document.getElementById('visitModalTitle').textContent = 'Log Field Visit';
  selectedProducts = [];
  document.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
  openModal('modal-visit');
}

function openRefModal() {
  document.getElementById('refId').value = '';
  document.getElementById('refDate').value = new Date().toISOString().split('T')[0];
  document.getElementById('refPatient').value = '';
  document.getElementById('refPhone').value = '';
  document.getElementById('refNotes').value = '';
  document.getElementById('refModalTitle').textContent = 'New Patient Referral';
  openModal('modal-ref');
}

function handleSubmit(e, action) {
  e.preventDefault();
  let payload = {};

  if(action === 'save_hospital') {
    payload = {
      id: document.getElementById('hospId').value || null,
      name: document.getElementById('hospName').value,
      area: document.getElementById('hospArea').value,
      city: document.getElementById('hospCity').value,
      type: document.getElementById('hospType').value,
      contact: document.getElementById('hospContact').value
    };
  }
  else if(action === 'save_doctor') {
    payload = {
      id: document.getElementById('docId').value || null,
      name: document.getElementById('docName').value,
      specialty: document.getElementById('docSpecialty').value,
      hospital_id: parseInt(document.getElementById('docHosp').value),
      phone: document.getElementById('docPhone').value,
      email: document.getElementById('docEmail').value,
      notes: document.getElementById('docNotes').value
    };
  }
  else if(action === 'save_visit') {
    payload = {
      id: document.getElementById('visitId').value || null,
      visit_date: document.getElementById('visitDate').value,
      doctor_id: parseInt(document.getElementById('visitDoc').value),
      hospital_id: parseInt(document.getElementById('visitHosp').value),
      purpose: document.getElementById('visitPurpose').value,
      products: selectedProducts || [], 
      status: document.getElementById('visitStatus').value,
      outcome: "",      
      follow_up: null, 
      notes: document.getElementById('visitNotes').value
    };
  }
  else if(action === 'save_referral') {
    payload = {
      id: document.getElementById('refId').value || null,
      referral_date: document.getElementById('refDate').value,
      doctor_id: parseInt(document.getElementById('refDoc').value),
      patient_name: document.getElementById('refPatient').value,
      patient_phone: document.getElementById('refPhone').value,
      product: document.getElementById('refProduct').value,
      status: document.getElementById('refStatus').value,
      notes: document.getElementById('refNotes').value
    };
  }

  fetch(`api.php?action=${action}`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    credentials: 'include',
    body: JSON.stringify(payload)
  })
  .then(res => res.json())
  .then(data => {
    if(data.success) {
      toast('Saved successfully!');
      if(action === 'save_hospital') closeModal('modal-hosp');
      if(action === 'save_doctor') closeModal('modal-doc');
      if(action === 'save_visit') closeModal('modal-visit');
      if(action === 'save_referral') closeModal('modal-ref');
      loadData();
    } else {
      alert('Error saving data: ' + (data.error || 'Check database structure'));
    }
  })
  .catch(err => {
    console.error(err);
    alert('Network connectivity loss with api.php backend');
  });
}

// THE MISSING SHOW REF DETAILS FUNCTION
function showRefDetails(id) {
    const r = referrals.find(x => String(x.id) === String(id));
    if(!r) return;

    const body = document.getElementById('ref-details-body');
    let geoLink = r.lat ? `<a href="https://www.google.com/maps?q=${r.lat},${r.lng}" target="_blank" style="color:var(--blue); font-weight:600;"><i class="fa-solid fa-location-crosshairs"></i> Maps</a>` : 'N/A';
    let photoHtml = r.photo_path ? `<img src="${r.photo_path}" style="width:100%; max-height:150px; object-fit:contain; border-radius:8px; margin-top:5px;">` : 'No photo';
    let sigHtml = r.signature_data ? `<img src="${r.signature_data}" style="width:100%; height:80px; object-fit:contain; border:1px solid #ccc; border-radius:8px; margin-top:5px;">` : 'No signature';

    const initialCollected = Number(r.advance_rent||0) + Number(r.security_deposit||0) + Number(r.consumables_cost||0) + Number(r.transport_cost||0);

    body.innerHTML = `
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px; margin-bottom:12px;">
            <div><strong>Patient:</strong><br>${r.patient_name}</div>
            <div><strong>Contact:</strong><br>${r.patient_phone || 'N/A'}</div>
            <div><strong>Doctor:</strong><br>Dr. ${r.doctor_name || 'Unknown'}</div>
            <div><strong>Device:</strong><br>${r.product}</div>
        </div>
        <div style="background:#f0f4f2; padding:12px; border-radius:12px; margin-bottom:12px;">
            <div style="font-size:11px; color:var(--green); font-weight:800; text-transform:uppercase;">Hardware</div>
            <strong>${r.equip_make || 'N/A'} ${r.equip_model || ''}</strong><br>
            Serial: <span style="font-family:monospace; color:var(--dk); font-weight:bold;">${r.serial_number || 'N/A'}</span>
        </div>
        <div style="background:#fff4e5; padding:12px; border-radius:12px; margin-bottom:12px;">
            <div style="font-size:11px; color:#b26a06; font-weight:800; text-transform:uppercase; margin-bottom:4px;">Financial Breakdown</div>
            <div style="display:flex; justify-content:space-between; font-size:13px;"><span>Initial:</span> <strong>₹${initialCollected}</strong></div>
            <div style="display:flex; justify-content:space-between; font-size:13px;"><span>Renewals:</span> <strong id="renewals-total-display">₹0</strong></div>
            <hr style="border:0; border-top:1px dashed #dcb888; margin:6px 0;">
            <div style="display:flex; justify-content:space-between; font-size:15px; font-weight:bold; color:#b26a06;">
                <span>Total Received:</span> <span id="total-received-display">₹${initialCollected}</span>
            </div>
        </div>
        <button type="button" class="btn btn-prime" style="width:100%; margin-bottom:15px;" onclick="openRenewalModal(${r.id})">+ Add Renewal Month</button>
        <div style="display:flex; gap:10px; margin-top:10px;">
            <div style="flex:1;"><strong>Photo:</strong><br>${photoHtml}</div>
            <div style="flex:1;"><strong>Signature:</strong><br>${sigHtml}</div>
        </div>
        <div style="margin-top:10px;"><strong>GPS Verification:</strong> ${geoLink}</div>
    `;
    
    fetch('api.php?action=get_renewals&referral_id=' + id)
    .then(r => r.json())
    .then(data => {
        if(data.length > 0) {
            const sumRenewals = data.reduce((acc, curr) => acc + Number(curr.amount_paid), 0);
            document.getElementById('renewals-total-display').textContent = '₹' + sumRenewals;
            document.getElementById('total-received-display').textContent = '₹' + (initialCollected + sumRenewals);
        }
    });

    openModal('modal-view-ref-details');
}
// --- SIGNATURE & INSTALLATION LOGIC ---
const canvas = document.getElementById('sigCanvas');
const ctx = canvas ? canvas.getContext('2d') : null;
let drawing = false;

function getPos(e) {
    const rect = canvas.getBoundingClientRect();
    const clientX = e.touches ? e.touches[0].clientX : e.clientX;
    const clientY = e.touches ? e.touches[0].clientY : e.clientY;
    return { x: clientX - rect.left, y: clientY - rect.top };
}

if(canvas) {
    canvas.onmousedown = (e) => { drawing = true; ctx.beginPath(); ctx.moveTo(getPos(e).x, getPos(e).y); };
    canvas.onmouseup = () => drawing = false;
    canvas.onmousemove = (e) => {
        if(!drawing) return;
        const pos = getPos(e);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
    };

    canvas.ontouchstart = (e) => { e.preventDefault(); drawing = true; ctx.beginPath(); ctx.moveTo(getPos(e).x, getPos(e).y); };
    canvas.ontouchend = () => drawing = false;
    canvas.ontouchmove = (e) => {
        if(!drawing) return;
        e.preventDefault();
        const pos = getPos(e);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
    };
}

function clearSignature() { if(ctx) { ctx.clearRect(0, 0, canvas.width, canvas.height); ctx.beginPath(); } }

function markInstalled(id) { 
    document.getElementById('installRefId').value = id; 
    openModal('modal-install'); 
}

function confirmInstallation(e) {
    e.preventDefault();
    const id = document.getElementById('installRefId').value;
    const fileInput = document.getElementById('installPhoto');
    
    if (!navigator.geolocation) return alert('Geolocation not supported');

    navigator.geolocation.getCurrentPosition(pos => {
        const formData = new FormData();
        formData.append('id', id);
        formData.append('serial', document.getElementById('serialNum').value);
        formData.append('equipMake', document.getElementById('equipMake').value);
        formData.append('equipModel', document.getElementById('equipModel').value);
        formData.append('payStatus', document.getElementById('payStatus').value);
        formData.append('advRent', document.getElementById('advRent').value);
        formData.append('secDep', document.getElementById('secDep').value);
        formData.append('consumables', document.getElementById('consumables').value);
        formData.append('transport', document.getElementById('transport').value);
        formData.append('lat', pos.coords.latitude);
        formData.append('lng', pos.coords.longitude);
        formData.append('signature', canvas.toDataURL());
        
        if (fileInput.files.length > 0) {
            formData.append('photo', fileInput.files[0]);
        }

        fetch('api.php?action=finalize_installation', {
            method: 'POST',
            credentials: 'include',
            body: formData
        })
        .then(r => r.json())
        .then(d => {
            if(d.success) {
                toast('Installation Finalized!');
                closeModal('modal-install');
                loadData();
            } else {
                alert('Error: ' + d.error);
            }
        }).catch(err => {
            console.error(err);
            alert('Error communicating with server.');
        });
    }, err => {
        alert("Location access is required to finalize installation.");
    });
    }
// Function outside of all others
function openRenewalModal(refId) {
    document.getElementById('renewRefId').value = refId;
    document.getElementById('renewDate').value = new Date().toISOString().split('T')[0];
    openModal('modal-renewal');
}

function saveRenewal(e) {
    e.preventDefault();
    const payload = {
        referral_id: document.getElementById('renewRefId').value,
        renewal_date: document.getElementById('renewDate').value,
        amount_paid: document.getElementById('renewAmount').value
    };

    fetch('api.php?action=save_renewal', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'include',
        body: JSON.stringify(payload)
    })
    .then(r => r.json())
    .then(d => {
        if(d.success) {
            toast('Renewal Saved!');
            closeModal('modal-renewal');
            showRefDetails(payload.referral_id); 
        } else {
            alert('Error: ' + d.error);
        }
    });
}
</script>
</body>
</html>
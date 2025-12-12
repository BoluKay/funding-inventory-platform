<?php
require_once __DIR__ . '/includes/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) die("Invalid ID.");

$stmt = $conn->prepare("SELECT * FROM funding_opportunities WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$op = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$op) die("Record not found.");
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($op['name']); ?></title>
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Arial,sans-serif;margin:30px;background:#f7f7fb;}
    .top a{color:#0b5ed7;text-decoration:none;}
    .top a:hover{text-decoration:underline;}
    .card{background:#fff;border:1px solid #e0e0e5;border-radius:8px;padding:20px;max-width:1100px;}
    .label{font-weight:700;margin-top:14px;font-size:13px;color:#333;}
    .text{white-space:pre-wrap;font-size:13px;color:#222;}
    .pill{display:inline-block;padding:2px 8px;border-radius:999px;font-size:11px;background:#e7e7ff;color:#2c2c80;margin-right:6px;}
  </style>
</head>
<body>

<div class="top" style="margin-bottom:14px;">
  <a href="index.php">← Back</a> |
  <a href="admin/edit.php?id=<?php echo (int)$op['id']; ?>">Edit</a>
</div>

<div class="card">
  <h1 style="margin:0 0 6px 0;"><?php echo htmlspecialchars($op['name']); ?></h1>
  <div style="color:#666;font-size:13px;">
    Unit: <?php echo htmlspecialchars($op['unit_affiliation'] ?? ''); ?>
  </div>

  <div class="label">Status / Funding Setup</div>
  <div class="text">
    <?php echo htmlspecialchars($op['ready_stage'] ?? ''); ?>

    <?php if (!empty($op['has_fund'])): ?>
      <span class="pill">Fund exists</span>
    <?php endif; ?>

    <?php if (!empty($op['has_received_funding'])): ?>
      <span class="pill">Previously funded</span>
    <?php endif; ?>
  </div>

  <div class="label">IA Notes</div>
  <div class="text"><?php echo htmlspecialchars($op['ia_notes'] ?? ''); ?></div>

  <div class="label">General Program Information</div>
  <div class="text"><?php echo htmlspecialchars($op['general_info'] ?? ''); ?></div>

  <div class="label">Campaign Priority Areas</div>
  <div class="text"><?php echo htmlspecialchars($op['campaign_priority_areas'] ?? ''); ?></div>

  <div class="label">Impact Areas</div>
  <div class="text"><?php echo htmlspecialchars($op['impact_areas'] ?? ''); ?></div>

  <div class="label">UM-Dearborn Campaign Priority Areas</div>
  <div class="text"><?php echo htmlspecialchars($op['umd_campaign_priority_areas'] ?? ''); ?></div>

  <div class="label">Additional Descriptors</div>
  <div class="text"><?php echo htmlspecialchars($op['additional_descriptors'] ?? ''); ?></div>

  <div class="label">Identified Funding Needs</div>
  <div class="text"><?php echo htmlspecialchars($op['identified_funding_needs'] ?? ''); ?></div>

  <div class="label">Case for Support</div>
  <div class="text"><?php echo htmlspecialchars($op['case_for_support'] ?? ''); ?></div>

  <div class="label">Case for Support (2)</div>
  <div class="text"><?php echo htmlspecialchars($op['case_for_support_2'] ?? ''); ?></div>

  <div class="label">Who is served</div>
  <div class="text"><?php echo htmlspecialchars($op['who_is_served'] ?? ''); ?></div>

  <div class="label">Constituencies</div>
  <div class="text"><?php echo htmlspecialchars($op['constituencies'] ?? ''); ?></div>

  <div class="label">Faculty/Staff Contacts</div>
  <div class="text"><?php echo htmlspecialchars($op['faculty_staff_contacts'] ?? ''); ?></div>

  <div class="label">Links</div>
  <div class="text"><?php echo htmlspecialchars($op['links_1'] ?? ''); ?></div>
  <div class="text"><?php echo htmlspecialchars($op['links_2'] ?? ''); ?></div>
  <div class="text"><?php echo htmlspecialchars($op['links_3'] ?? ''); ?></div>
  <div class="text"><?php echo htmlspecialchars($op['links_articles'] ?? ''); ?></div>

  <div class="label">University Record Article Summary</div>
  <div class="text"><?php echo htmlspecialchars($op['record_article_summary'] ?? ''); ?></div>
</div>

</body>
</html>

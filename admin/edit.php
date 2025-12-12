<?php
require_once __DIR__ . '/../includes/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die("Invalid ID.");
}

// Fetch existing record
$stmt = $conn->prepare("SELECT * FROM funding_opportunities WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$op = $result->fetch_assoc();
$stmt->close();

if (!$op) {
    die("Record not found.");
}

$success = false;
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name                       = trim($_POST['name'] ?? '');
    $ia_notes                   = trim($_POST['ia_notes'] ?? '');
    $general_info               = trim($_POST['general_info'] ?? '');
    $campaign_priority_areas    = trim($_POST['campaign_priority_areas'] ?? '');
    $unit_affiliation           = trim($_POST['unit_affiliation'] ?? '');
    $impact_areas               = trim($_POST['impact_areas'] ?? '');
    $umd_campaign_priority_areas= trim($_POST['umd_campaign_priority_areas'] ?? '');
    $additional_descriptors     = trim($_POST['additional_descriptors'] ?? '');
    $identified_funding_needs   = trim($_POST['identified_funding_needs'] ?? '');
    $case_for_support           = trim($_POST['case_for_support'] ?? '');
    $case_for_support_2         = trim($_POST['case_for_support_2'] ?? '');
    $who_is_served              = trim($_POST['who_is_served'] ?? '');
    $constituencies             = trim($_POST['constituencies'] ?? '');
    $faculty_staff_contacts     = trim($_POST['faculty_staff_contacts'] ?? '');
    $ready_stage                = trim($_POST['ready_stage'] ?? '');
    $has_fund                   = isset($_POST['has_fund']) ? 1 : 0;
    $has_received_funding       = isset($_POST['has_received_funding']) ? 1 : 0;
    $links_1                    = trim($_POST['links_1'] ?? '');
    $links_2                    = trim($_POST['links_2'] ?? '');
    $links_3                    = trim($_POST['links_3'] ?? '');
    $links_articles             = trim($_POST['links_articles'] ?? '');
    $record_article_summary     = trim($_POST['record_article_summary'] ?? '');

    if ($name === '') {
        $error = "Funding Opportunity Name is required.";
    } else {
        $update = $conn->prepare("
            UPDATE funding_opportunities SET
                name=?,
                ia_notes=?,
                general_info=?,
                campaign_priority_areas=?,
                unit_affiliation=?,
                impact_areas=?,
                umd_campaign_priority_areas=?,
                additional_descriptors=?,
                identified_funding_needs=?,
                case_for_support=?,
                case_for_support_2=?,
                who_is_served=?,
                constituencies=?,
                faculty_staff_contacts=?,
                ready_stage=?,
                has_fund=?,
                has_received_funding=?,
                links_1=?,
                links_2=?,
                links_3=?,
                links_articles=?,
                record_article_summary=?
            WHERE id=?
        ");

        if (!$update) {
            $error = "Prepare failed: " . $conn->error;
        } else {
            $update->bind_param(
                "sssssssssssssssiissssssi",
                $name,
                $ia_notes,
                $general_info,
                $campaign_priority_areas,
                $unit_affiliation,
                $impact_areas,
                $umd_campaign_priority_areas,
                $additional_descriptors,
                $identified_funding_needs,
                $case_for_support,
                $case_for_support_2,
                $who_is_served,
                $constituencies,
                $faculty_staff_contacts,
                $ready_stage,
                $has_fund,
                $has_received_funding,
                $links_1,
                $links_2,
                $links_3,
                $links_articles,
                $record_article_summary,
                $id
            );

            if ($update->execute()) {
                $success = true;

                // Refresh data after update
                $stmt = $conn->prepare("SELECT * FROM funding_opportunities WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $op = $stmt->get_result()->fetch_assoc();
                $stmt->close();
            } else {
                $error = "Update failed: " . $update->error;
            }

            $update->close();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Edit Funding Opportunity</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 30px; background: #f7f7f9; }
    .nav a { color:#0066cc; text-decoration:none; }
    .nav a:hover { text-decoration:underline; }
    form { background:#fff; padding:20px; max-width:900px; border:1px solid #ddd; }
    .row { margin-bottom:12px; }
    label { display:block; font-weight:bold; margin-bottom:4px; }
    input[type="text"], textarea { width:100%; padding:6px 8px; border:1px solid #ccc; box-sizing:border-box; }
    textarea { min-height:60px; resize:vertical; }
    .status { padding:8px; margin: 10px 0; }
    .success { background:#d4edda; color:#155724; }
    .error { background:#f8d7da; color:#721c24; }
    button { padding:8px 16px; cursor:pointer; }
  </style>
</head>
<body>

<div class="nav">
  <a href="../index.php">← Back to Inventory</a>
</div>

<h1>Edit Funding Opportunity</h1>

<?php if ($success): ?>
  <div class="status success">✅ Saved.</div>
<?php endif; ?>

<?php if ($error): ?>
  <div class="status error">⚠️ <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form method="post">
  <div class="row">
    <label>Funding Opportunity Name *</label>
    <input type="text" name="name" required value="<?php echo htmlspecialchars($op['name'] ?? ''); ?>">
  </div>

  <div class="row">
    <label>IA Staff and Fundraiser Notes</label>
    <textarea name="ia_notes"><?php echo htmlspecialchars($op['ia_notes'] ?? ''); ?></textarea>
  </div>

  <div class="row">
    <label>General Program Information</label>
    <textarea name="general_info"><?php echo htmlspecialchars($op['general_info'] ?? ''); ?></textarea>
  </div>

  <div class="row">
    <label>Look to Michigan Campaign Priority Areas</label>
    <textarea name="campaign_priority_areas"><?php echo htmlspecialchars($op['campaign_priority_areas'] ?? ''); ?></textarea>
  </div>

  <div class="row">
    <label>School/College/Campus/Unit Affiliation</label>
    <input type="text" name="unit_affiliation" value="<?php echo htmlspecialchars($op['unit_affiliation'] ?? ''); ?>">
  </div>

  <div class="row">
    <label>Look to Michigan Impact Areas</label>
    <textarea name="impact_areas"><?php echo htmlspecialchars($op['impact_areas'] ?? ''); ?></textarea>
  </div>

  <div class="row">
    <label>UM-Dearborn Campaign Priority Areas</label>
    <textarea name="umd_campaign_priority_areas"><?php echo htmlspecialchars($op['umd_campaign_priority_areas'] ?? ''); ?></textarea>
  </div>

  <div class="row">
    <label>Additional Program Descriptors</label>
    <textarea name="additional_descriptors"><?php echo htmlspecialchars($op['additional_descriptors'] ?? ''); ?></textarea>
  </div>

  <div class="row">
    <label>Identified Funding Needs</label>
    <textarea name="identified_funding_needs"><?php echo htmlspecialchars($op['identified_funding_needs'] ?? ''); ?></textarea>
  </div>

  <div class="row">
    <label>Case for Support / Impact Statement</label>
    <textarea name="case_for_support"><?php echo htmlspecialchars($op['case_for_support'] ?? ''); ?></textarea>
  </div>

  <div class="row">
    <label>Case for Support / Impact Statement (2)</label>
    <textarea name="case_for_support_2"><?php echo htmlspecialchars($op['case_for_support_2'] ?? ''); ?></textarea>
  </div>

  <div class="row">
    <label>Who is served by this program?</label>
    <textarea name="who_is_served"><?php echo htmlspecialchars($op['who_is_served'] ?? ''); ?></textarea>
  </div>

  <div class="row">
    <label>What constituencies might be interested in funding?</label>
    <textarea name="constituencies"><?php echo htmlspecialchars($op['constituencies'] ?? ''); ?></textarea>
  </div>

  <div class="row">
    <label>Faculty and Staff Contacts</label>
    <textarea name="faculty_staff_contacts"><?php echo htmlspecialchars($op['faculty_staff_contacts'] ?? ''); ?></textarea>
  </div>

  <div class="row">
    <label>Ready to fund or conceptual/idea stage?</label>
    <input type="text" name="ready_stage" value="<?php echo htmlspecialchars($op['ready_stage'] ?? ''); ?>">
  </div>

  <div class="row">
    <label><input type="checkbox" name="has_fund" <?php echo !empty($op['has_fund']) ? 'checked' : ''; ?>> There is a fund to receive gifts</label>
    <label><input type="checkbox" name="has_received_funding" <?php echo !empty($op['has_received_funding']) ? 'checked' : ''; ?>> Has received funding from grant(s) or donor(s)</label>
  </div>

  <div class="row">
    <label>Links (1)</label>
    <textarea name="links_1"><?php echo htmlspecialchars($op['links_1'] ?? ''); ?></textarea>
  </div>

  <div class="row">
    <label>Links (2)</label>
    <textarea name="links_2"><?php echo htmlspecialchars($op['links_2'] ?? ''); ?></textarea>
  </div>

  <div class="row">
    <label>Links (3)</label>
    <textarea name="links_3"><?php echo htmlspecialchars($op['links_3'] ?? ''); ?></textarea>
  </div>

  <div class="row">
    <label>Links to Articles</label>
    <textarea name="links_articles"><?php echo htmlspecialchars($op['links_articles'] ?? ''); ?></textarea>
  </div>

  <div class="row">
    <label>University Record Article Summary</label>
    <textarea name="record_article_summary"><?php echo htmlspecialchars($op['record_article_summary'] ?? ''); ?></textarea>
  </div>

  <div class="row">
    <button type="submit">Save Changes</button>
  </div>
</form>

</body>
</html>

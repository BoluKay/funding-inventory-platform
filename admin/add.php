<?php
// admin/add.php

require_once __DIR__ . '/../includes/db.php';

// If the form was submitted, handle the POST
$success = false;
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Grab form values safely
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
        $stmt = $conn->prepare("
            INSERT INTO funding_opportunities (
                name,
                ia_notes,
                general_info,
                campaign_priority_areas,
                unit_affiliation,
                impact_areas,
                umd_campaign_priority_areas,
                additional_descriptors,
                identified_funding_needs,
                case_for_support,
                case_for_support_2,
                who_is_served,
                constituencies,
                faculty_staff_contacts,
                ready_stage,
                has_fund,
                has_received_funding,
                links_1,
                links_2,
                links_3,
                links_articles,
                record_article_summary
            )
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
        ");

        if (!$stmt) {
            $error = "Prepare failed: " . $conn->error;
        } else {
            $stmt->bind_param(
    "sssssssssssssssiisssss",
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
    $record_article_summary
);


            if ($stmt->execute()) {
                $success = true;
                // Optionally clear form after success
            } else {
                $error = "Insert failed: " . $stmt->error;
            }

            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Funding Opportunity (Admin)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f7f7f9;
        }
        h1 {
            margin-bottom: 5px;
        }
        .subtitle {
            color: #555;
            font-size: 14px;
            margin-bottom: 15px;
        }
        .nav {
            margin-bottom: 15px;
        }
        .nav a {
            text-decoration: none;
            color: #0066cc;
            font-size: 14px;
        }
        .nav a:hover {
            text-decoration: underline;
        }
        form {
            background-color: #fff;
            padding: 20px;
            max-width: 900px;
            border: 1px solid #ddd;
        }
        .form-row {
            margin-bottom: 12px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 4px;
        }
        input[type="text"],
        textarea {
            width: 100%;
            padding: 6px 8px;
            font-size: 14px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        textarea {
            min-height: 60px;
            resize: vertical;
        }
        .inline-checkbox {
            display: inline-block;
            margin-right: 10px;
        }
        .status {
            margin-bottom: 10px;
            font-size: 14px;
        }
        .status.success {
            color: #155724;
            background-color: #d4edda;
            padding: 8px;
        }
        .status.error {
            color: #721c24;
            background-color: #f8d7da;
            padding: 8px;
        }
        button {
            padding: 8px 16px;
            font-size: 14px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="nav">
    <a href="../index.php">← Back to Inventory</a>
</div>

<h1>Add Funding Opportunity</h1>
<p class="subtitle">Admin-only form for IA staff / gift officers.</p>

<?php if ($success): ?>
    <div class="status success">
        ✅ Funding opportunity added successfully.
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="status error">
        ⚠️ <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<form method="post" action="">
    <div class="form-row">
        <label for="name">Funding Opportunity Name *</label>
        <input type="text" id="name" name="name" required>
    </div>

    <div class="form-row">
        <label for="ia_notes">IA Staff and Fundraiser Notes</label>
        <textarea id="ia_notes" name="ia_notes"></textarea>
    </div>

    <div class="form-row">
        <label for="general_info">General Program Information</label>
        <textarea id="general_info" name="general_info"></textarea>
    </div>

    <div class="form-row">
        <label for="campaign_priority_areas">Look to Michigan Campaign Priority Areas</label>
        <textarea id="campaign_priority_areas" name="campaign_priority_areas"></textarea>
    </div>

    <div class="form-row">
        <label for="unit_affiliation">School/College/Campus/Unit Affiliation</label>
        <input type="text" id="unit_affiliation" name="unit_affiliation">
    </div>

    <div class="form-row">
        <label for="impact_areas">Look to Michigan Impact Areas</label>
        <textarea id="impact_areas" name="impact_areas"></textarea>
    </div>

    <div class="form-row">
        <label for="umd_campaign_priority_areas">Look to Michigan UM-Dearborn Campaign Priority Areas</label>
        <textarea id="umd_campaign_priority_areas" name="umd_campaign_priority_areas"></textarea>
    </div>

    <div class="form-row">
        <label for="additional_descriptors">Additional Program Descriptors</label>
        <textarea id="additional_descriptors" name="additional_descriptors"></textarea>
    </div>

    <div class="form-row">
        <label for="identified_funding_needs">Identified Funding Needs</label>
        <textarea id="identified_funding_needs" name="identified_funding_needs"></textarea>
    </div>

    <div class="form-row">
        <label for="case_for_support">Case for Support / Impact Statement</label>
        <textarea id="case_for_support" name="case_for_support"></textarea>
    </div>

    <div class="form-row">
        <label for="case_for_support_2">Case for Support / Impact Statement (2)</label>
        <textarea id="case_for_support_2" name="case_for_support_2"></textarea>
    </div>

    <div class="form-row">
        <label for="who_is_served">Who is served by this program?</label>
        <textarea id="who_is_served" name="who_is_served"></textarea>
    </div>

    <div class="form-row">
        <label for="constituencies">What constituencies might be interested in funding?</label>
        <textarea id="constituencies" name="constituencies"></textarea>
    </div>

    <div class="form-row">
        <label for="faculty_staff_contacts">Faculty and Staff Contacts</label>
        <textarea id="faculty_staff_contacts" name="faculty_staff_contacts"></textarea>
    </div>

    <div class="form-row">
        <label for="ready_stage">Ready to fund or conceptual/idea stage?</label>
        <input type="text" id="ready_stage" name="ready_stage" placeholder="e.g., Ready to fund now; Conceptual stage">
    </div>

    <div class="form-row">
        <span class="inline-checkbox">
            <label>
                <input type="checkbox" name="has_fund">
                There is a fund to receive gifts
            </label>
        </span>
        <span class="inline-checkbox">
            <label>
                <input type="checkbox" name="has_received_funding">
                Has received funding from grant(s) or donor(s)
            </label>
        </span>
    </div>

    <div class="form-row">
        <label for="links_1">Links for additional information and materials</label>
        <textarea id="links_1" name="links_1"></textarea>
    </div>

    <div class="form-row">
        <label for="links_2">Links for additional information and materials (2)</label>
        <textarea id="links_2" name="links_2"></textarea>
    </div>

    <div class="form-row">
        <label for="links_3">Links for additional information and materials (3)</label>
        <textarea id="links_3" name="links_3"></textarea>
    </div>

    <div class="form-row">
        <label for="links_articles">Links to Articles</label>
        <textarea id="links_articles" name="links_articles"></textarea>
    </div>

    <div class="form-row">
        <label for="record_article_summary">University Record Article Summary</label>
        <textarea id="record_article_summary" name="record_article_summary"></textarea>
    </div>

    <div class="form-row">
        <button type="submit">Save Funding Opportunity</button>
    </div>
</form>

</body>
</html>

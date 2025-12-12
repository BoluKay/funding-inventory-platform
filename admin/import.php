<?php
require_once __DIR__ . '/../includes/db.php';

$success_count = 0;
$error = "";

function clean($v) {
    return trim((string)$v);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['csv']) || $_FILES['csv']['error'] !== UPLOAD_ERR_OK) {
        $error = "Please upload a valid CSV file.";
    } else {
        $tmp = $_FILES['csv']['tmp_name'];

        if (($handle = fopen($tmp, "r")) === false) {
            $error = "Could not read uploaded file.";
        } else {
            // Read header row
            $headers = fgetcsv($handle);
            if (!$headers) {
                $error = "CSV appears empty.";
            } else {
                // normalize headers (lowercase)
                $headers = array_map(fn($h) => strtolower(trim($h)), $headers);

                // Map CSV headers -> DB columns
                // Update these keys to match your CSV column names
                $map = [
                    "funding opportunity name" => "name",
                    "ia staff and fundraiser notes" => "ia_notes",
                    "general program information" => "general_info",
                    "look to michigan campaign priority areas" => "campaign_priority_areas",
                    "school/college/campus/unit affiliation" => "unit_affiliation",
                    "look to michigan impact areas" => "impact_areas",
                    "look to michigan um-dearborn campaign priority areas" => "umd_campaign_priority_areas",
                    "additional program descriptors" => "additional_descriptors",
                    "identified funding needs" => "identified_funding_needs",
                    "case for support / impact statement" => "case_for_support",
                    "case for support / impact statement (2)" => "case_for_support_2",
                    "who is served by this program?" => "who_is_served",
                    "what constituencies might be interested in funding?" => "constituencies",
                    "faculty and staff contacts" => "faculty_staff_contacts",
                    "ready to fund or is in conceptual/idea stage?" => "ready_stage",
                    "links for additional information and materials" => "links_1",
                    "links for additional information and materials (2)" => "links_2",
                    "links for additional information and materials (3)" => "links_3",
                    "links to articles" => "links_articles",
                    "university record article summary" => "record_article_summary",
                ];

                $insert = $conn->prepare("
                    INSERT INTO funding_opportunities (
                        name, ia_notes, general_info, campaign_priority_areas, unit_affiliation,
                        impact_areas, umd_campaign_priority_areas, additional_descriptors,
                        identified_funding_needs, case_for_support, case_for_support_2,
                        who_is_served, constituencies, faculty_staff_contacts, ready_stage,
                        has_fund, has_received_funding,
                        links_1, links_2, links_3, links_articles, record_article_summary
                    )
                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
                ");

                if (!$insert) {
                    $error = "Prepare failed: " . $conn->error;
                } else {
                    // Expected bind order:
                    // 15 strings, 2 ints, 5 strings = 22 params
                    while (($row = fgetcsv($handle)) !== false) {
                        // Build associative row: header -> value
                        $assoc = [];
                        foreach ($headers as $i => $h) {
                            $assoc[$h] = $row[$i] ?? "";
                        }

                        // Pull mapped values
                        $data = array_fill_keys([
                            "name","ia_notes","general_info","campaign_priority_areas","unit_affiliation",
                            "impact_areas","umd_campaign_priority_areas","additional_descriptors",
                            "identified_funding_needs","case_for_support","case_for_support_2",
                            "who_is_served","constituencies","faculty_staff_contacts","ready_stage",
                            "has_fund","has_received_funding",
                            "links_1","links_2","links_3","links_articles","record_article_summary"
                        ], "");

                        foreach ($map as $csvHeader => $dbCol) {
                            if (array_key_exists($csvHeader, $assoc)) {
                                $data[$dbCol] = clean($assoc[$csvHeader]);
                            }
                        }

                        // Name is required; skip empty rows
                        if (trim($data["name"]) === "") continue;

                        // Optional: interpret yes/no into 1/0 if those columns exist in CSV later
                        $has_fund = (int)($data["has_fund"] ?? 0);
                        $has_received = (int)($data["has_received_funding"] ?? 0);

                        $insert->bind_param(
                            "sssssssssssssssiissss",
                            $data["name"],
                            $data["ia_notes"],
                            $data["general_info"],
                            $data["campaign_priority_areas"],
                            $data["unit_affiliation"],
                            $data["impact_areas"],
                            $data["umd_campaign_priority_areas"],
                            $data["additional_descriptors"],
                            $data["identified_funding_needs"],
                            $data["case_for_support"],
                            $data["case_for_support_2"],
                            $data["who_is_served"],
                            $data["constituencies"],
                            $data["faculty_staff_contacts"],
                            $data["ready_stage"],
                            $has_fund,
                            $has_received,
                            $data["links_1"],
                            $data["links_2"],
                            $data["links_3"],
                            $data["links_articles"],
                            $data["record_article_summary"]
                        );

                        if ($insert->execute()) {
                            $success_count++;
                        }
                    }

                    $insert->close();
                }
            }
            fclose($handle);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Import CSV</title>
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Arial,sans-serif;margin:30px;background:#f7f7fb;}
    .card{background:#fff;border:1px solid #e0e0e5;border-radius:8px;padding:20px;max-width:900px;}
    .msg{margin:10px 0;padding:10px;border-radius:6px;}
    .ok{background:#d4edda;color:#155724;}
    .err{background:#f8d7da;color:#721c24;}
    a{color:#0b5ed7;text-decoration:none;}
    a:hover{text-decoration:underline;}
  </style>
</head>
<body>

<p><a href="../index.php">← Back to Inventory</a></p>

<div class="card">
  <h1>Import Funding Opportunities (CSV)</h1>
  <p style="color:#555;font-size:13px;">
    Upload a CSV export of your Google Sheet tab. Columns must match the expected header names.
  </p>

  <?php if ($success_count > 0): ?>
    <div class="msg ok">✅ Imported <?php echo (int)$success_count; ?> rows.</div>
  <?php endif; ?>

  <?php if ($error): ?>
    <div class="msg err">⚠️ <?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data">
    <input type="file" name="csv" accept=".csv" required>
    <button type="submit">Import</button>
  </form>

  <p style="margin-top:14px;font-size:12px;color:#666;">
    Tip: In Google Sheets → File → Download → Comma-separated values (.csv)
  </p>
</div>

</body>
</html>

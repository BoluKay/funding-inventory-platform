<?php
require_once __DIR__ . '/includes/db.php';

$search = trim($_GET['search'] ?? '');
$unit   = trim($_GET['unit'] ?? '');
$status = trim($_GET['status'] ?? ''); // ready | concept | unknown | ''

// Build query (for now: unfiltered list — we'll add filtering after it loads cleanly)
$where = [];
$params = [];
$types  = "";

// Search text across key columns
if ($search !== "") {
    $where[] = "(name LIKE ? OR ia_notes LIKE ? OR unit_affiliation LIKE ? OR identified_funding_needs LIKE ?)";
    $like = "%" . $search . "%";
    $params[] = $like; $types .= "s";
    $params[] = $like; $types .= "s";
    $params[] = $like; $types .= "s";
    $params[] = $like; $types .= "s";
}

// Filter by unit
if ($unit !== "") {
    $where[] = "unit_affiliation LIKE ?";
    $params[] = "%" . $unit . "%";
    $types .= "s";
}

// Filter by status (based on ready_stage text)
if ($status === "ready") {
    $where[] = "LOWER(ready_stage) LIKE ?";
    $params[] = "%ready%";
    $types .= "s";
} elseif ($status === "concept") {
    $where[] = "(LOWER(ready_stage) LIKE ? OR LOWER(ready_stage) LIKE ?)";
    $params[] = "%concept%"; $types .= "s";
    $params[] = "%idea%";    $types .= "s";
} elseif ($status === "unknown") {
    $where[] = "(ready_stage IS NULL OR ready_stage = '')";
}

$sql = "
    SELECT 
        id,
        name,
        unit_affiliation,
        campaign_priority_areas,
        ready_stage,
        has_fund,
        has_received_funding,
        links_1
    FROM funding_opportunities
";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Query prepare failed: " . $conn->error);
}

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();


?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Funding Opportunities Inventory</title>
    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            margin: 30px;
            background-color: #f7f7fb;
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 20px;
        }
        h1 {
            margin: 0;
            font-size: 26px;
        }
        .subtitle {
            margin-top: 6px;
            color: #555;
            font-size: 13px;
        }
        .actions a {
            display: inline-block;
            padding: 8px 14px;
            font-size: 14px;
            border-radius: 4px;
            border: 1px solid #0b5ed7;
            color: #0b5ed7;
            text-decoration: none;
            background-color: #fff;
        }
        .actions a:hover {
            background-color: #0b5ed7;
            color: #fff;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background-color: #fff;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 0 0 1px #e0e0e5;
        }
        th, td {
            border-bottom: 1px solid #eee;
            padding: 10px;
            font-size: 13px;
            vertical-align: top;
        }
        th {
            background-color: #f3f3f8;
            text-align: left;
            font-weight: 600;
        }
        tr:last-child td {
            border-bottom: none;
        }
        tr:hover td {
            background-color: #fafafa;
        }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11px;
        }
        .badge-ready {
            background-color: #d1e7dd;
            color: #0f5132;
        }
        .badge-idea {
            background-color: #fff3cd;
            color: #664d03;
        }
        .pill {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11px;
            background-color: #e7e7ff;
            color: #2c2c80;
        }
        .small {
            font-size: 11px;
            color: #666;
        }
        a.link {
            color: #0b5ed7;
            text-decoration: none;
        }
        a.link:hover {
            text-decoration: underline;
        }
        .empty-state {
            margin-top: 12px;
            color: #777;
            font-size: 14px;
        }
    </style>
</head>
<body>

<header>
    <div>
        <h1>Funding Opportunities Inventory</h1>
        <div class="subtitle">
            Internal view for IA staff and gift officers. Records are sourced from the D-SIP funding inventory.
        </div>
    </div>
    <div class="actions">
    <a href="admin/add.php">+ Add New Funding Opportunity (admin)</a>
    <a href="admin/import.php" style="margin-left:10px;">Import CSV</a>
</div>

    


</header>

<form method="get" style="margin: 15px 0; max-width: 1200px;">
  <input type="text" name="search" placeholder="Search name, notes, unit..." value="<?php echo htmlspecialchars($search); ?>" style="padding:8px; width: 320px;">
  
  <input type="text" name="unit" placeholder="Filter by unit..." value="<?php echo htmlspecialchars($unit); ?>" style="padding:8px; width: 220px; margin-left:8px;">
  
  <select name="status" style="padding:8px; margin-left:8px;">
    <option value="">All statuses</option>
    <option value="ready" <?php echo $status==='ready'?'selected':''; ?>>Ready</option>
    <option value="concept" <?php echo $status==='concept'?'selected':''; ?>>Conceptual/Idea</option>
    <option value="unknown" <?php echo $status==='unknown'?'selected':''; ?>>Unknown</option>
  </select>

  <button type="submit" style="padding:8px 14px; margin-left:8px;">Apply</button>
  <a href="index.php" style="margin-left:10px; font-size:14px;">Reset</a>
</form>

<?php if ($result && $result->num_rows > 0): ?>
    <table>
        <thead>
    <tr>
        <th>Opportunity</th>
        <th>Unit / Affiliation</th>
        <th>Campaign Priority Areas</th>
        <th>Status</th>
        <th>Fund / Prior Funding</th>
        <th>Primary Link</th>
        <th>Actions</th>
    </tr>
</thead>

        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <a class="link" href="view.php?id=<?php echo (int)$row['id']; ?>">
    <strong><?php echo htmlspecialchars($row['name']); ?></strong>
</a><br>

                        <span class="small">ID: <?php echo (int)$row['id']; ?></span>
                    </td>
                    <td>
                        <?php 
                        echo !empty($row['unit_affiliation']) 
                            ? htmlspecialchars($row['unit_affiliation']) 
                            : '<span class="small">Not specified</span>';
                        ?>
                    </td>
                    <td>
                        <?php
                        if (!empty($row['campaign_priority_areas'])) {
                            echo nl2br(htmlspecialchars($row['campaign_priority_areas']));
                        } else {
                            echo '<span class="small">No priority areas recorded</span>';
                        }
                        ?>
                    </td>
                    <td>
                        <?php
                        $stage = strtolower(trim((string)$row['ready_stage']));
                        if ($stage === 'ready' || str_contains($stage, 'ready')) {
                            echo '<span class="badge badge-ready">Ready to fund</span>';
                        } elseif (!empty($stage)) {
                            echo '<span class="badge badge-idea">' . htmlspecialchars($row['ready_stage']) . '</span>';
                        } else {
                            echo '<span class="small">Not set</span>';
                        }
                        ?>
                    </td>
                    <td>
                        <?php
                        echo $row['has_fund'] ? '<span class="pill">Fund exists</span><br>' : '<span class="small">No fund / unknown</span><br>';
                        echo $row['has_received_funding'] ? '<span class="small">Has received grants/donors</span>' : '<span class="small">No prior funding recorded</span>';
                        ?>
                    </td>
                    <td>
                        <?php if (!empty($row['links_1'])): ?>
                            <a class="link" href="<?php echo htmlspecialchars($row['links_1']); ?>" target="_blank">View</a>
                        <?php else: ?>
                            <span class="small">No link</span>
                        <?php endif; ?>
                    </td>
                    <td>
  <a href="admin/edit.php?id=<?php echo (int)$row['id']; ?>">Edit</a>
  |
  <a href="admin/delete.php?id=<?php echo (int)$row['id']; ?>"
     onclick="return confirm('Delete this funding opportunity? This cannot be undone.');">
     Delete
  </a>
</td>

                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p class="empty-state">
        No funding opportunities have been added yet. Once you create records in the admin area, they’ll appear here.
    </p>
<?php endif; ?>

</body>
</html>

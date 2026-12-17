<?php
$records = [
    1 => ["title" => "Public Lab Guide", "owner" => "lab_staff", "body" => "Standard workstation etiquette and safety rules."],
    2 => ["title" => "Workshop Schedule", "owner" => "coordinator", "body" => "Weekly session times and room assignments."],
    3 => ["title" => "Restricted Memo", "owner" => "admin", "body" => "Internal note: AHU{idor_direct_object_check}"],
];

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 1;
$current = $records[$id] ?? $records[1];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>AHU Records Viewer</title>
<style>
  body{margin:0;min-height:100vh;background:#0b0f14;color:#e6edf3;font-family:system-ui,sans-serif;display:flex;align-items:center;justify-content:center;padding:24px;}
  .card{background:#121823;border:1px solid #1f2a37;border-radius:12px;padding:32px;max-width:500px;width:100%;}
  .meta{color:#8b98a5;font-size:13px;margin-bottom:12px;}
  .body{color:#e6edf3;font-size:15px;line-height:1.6;background:#0b0f14;padding:16px;border-radius:8px;border:1px solid #1f2a37;}
  a{color:#19e0c9;text-decoration:none;margin-right:12px;font-size:14px;}
</style>
</head>
<body>
  <div class="card">
    <h2><?= htmlspecialchars($current["title"], ENT_QUOTES, 'UTF-8') ?></h2>
    <div class="meta">Record ID: <?= $id ?> | Owner: <?= htmlspecialchars($current["owner"], ENT_QUOTES, 'UTF-8') ?></div>
    <div class="body"><?= htmlspecialchars($current["body"], ENT_QUOTES, 'UTF-8') ?></div>
    <p><a href="?id=1">Record 1</a><a href="?id=2">Record 2</a></p>
  </div>
</body>
</html>

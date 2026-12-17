<?php
$FLAG = "AHU{select_all_reveals_text}";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>AHU Notice Board</title>
<style>
  body{margin:0;min-height:100vh;background:#0b0f14;color:#e6edf3;font-family:system-ui,sans-serif;display:flex;align-items:center;justify-content:center;padding:24px;}
  .card{background:#121823;border:1px solid #1f2a37;border-radius:12px;padding:32px;max-width:460px;width:100%;}
  h2{margin:0 0 10px;}
  p{color:#9fb0c0;font-size:14px;line-height:1.6;}
  .subtle-note{color:#121823;font-size:13px;margin-top:16px;user-select:text;}
  .subtle-note::selection{background:#19e0c9;color:#0b0f14;}
</style>
</head>
<body>
  <div class="card">
    <h2>Weekly Bulletin</h2>
    <p>General campus announcements and maintenance schedules appear here.</p>
    <div class="subtle-note">Archive reference: <?= htmlspecialchars($FLAG, ENT_QUOTES, 'UTF-8') ?></div>
  </div>
</body>
</html>

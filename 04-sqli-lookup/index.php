<?php
$db = new PDO("sqlite:/tmp/ahu_challenge.db");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$db->exec("CREATE TABLE IF NOT EXISTS items (id INTEGER PRIMARY KEY, name TEXT, category TEXT)");
$db->exec("CREATE TABLE IF NOT EXISTS secrets (id INTEGER PRIMARY KEY, label TEXT, secret_value TEXT)");

$count = (int)$db->query("SELECT COUNT(*) FROM items")->fetchColumn();
if ($count === 0) {
    $db->exec("INSERT INTO items (name, category) VALUES
        ('Router Manual', 'network'),
        ('Firewall Checklist', 'security'),
        ('Switch Topology', 'network')");
    $db->exec("INSERT INTO secrets (label, secret_value) VALUES
        ('archive_token', 'AHU{sql_query_structure_matters}')");
}

$q = $_GET["q"] ?? "";
$rows = [];
$error = "";

if ($q !== "") {
    $sql = "SELECT name, category FROM items WHERE name LIKE '%" . $q . "%'";
    try {
        $stmt = $db->query($sql);
        $rows = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>AHU Catalog Search</title>
<style>
  body{margin:0;min-height:100vh;background:#0b0f14;color:#e6edf3;font-family:system-ui,sans-serif;display:flex;align-items:center;justify-content:center;padding:24px;}
  .card{background:#121823;border:1px solid #1f2a37;border-radius:12px;padding:32px;max-width:520px;width:100%;}
  input{width:72%;padding:10px 12px;border-radius:8px;border:1px solid #1f2a37;background:#0b0f14;color:#e6edf3;}
  button{padding:10px 16px;border-radius:8px;border:none;background:#19e0c9;color:#0b0f14;font-weight:700;cursor:pointer;}
  .err{color:#ff7b72;background:#261418;padding:12px;border-radius:8px;margin-top:14px;font-size:13px;}
  ul{padding-left:18px;color:#c9d1d9;}
</style>
</head>
<body>
  <div class="card">
    <h2>Catalog Search</h2>
    <form method="get">
      <input type="text" name="q" value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>" placeholder="Search item name...">
      <button type="submit">Search</button>
    </form>
    <?php if ($error !== ""): ?>
      <div class="err"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php elseif ($q !== ""): ?>
      <ul>
        <?php foreach ($rows as $row): ?>
          <li><?= htmlspecialchars((string)($row["name"] ?? ""), ENT_QUOTES, 'UTF-8') ?> — <?= htmlspecialchars((string)($row["category"] ?? ""), ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</body>
</html>

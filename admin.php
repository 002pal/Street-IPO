<?php
declare(strict_types=1);
session_start();

// ==========================================
// 1. CONFIGURATION (SET YOUR PASSWORD HERE)
// ==========================================
$ADMIN_PASSWORD = 'YourSecretPassword123!'; 
$JSON_FILE = __DIR__ . '/data/market.json';

// ==========================================
// 2. AUTHENTICATION LOGIC
// ==========================================
$error = '';
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_pass'])) {
    if (hash_equals($ADMIN_PASSWORD, (string)$_POST['login_pass'])) {
        $_SESSION['sf_admin_auth'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $error = 'Incorrect password. Please try again.';
    }
}

$isLoggedIn = !empty($_SESSION['sf_admin_auth']);

// ==========================================
// 3. DATA LOADING & SAVING LOGIC
// ==========================================
$data = ['ipos' => [], 'news' => []];
if (file_exists($JSON_FILE)) {
    $decoded = json_decode((string)file_get_contents($JSON_FILE), true);
    if (is_array($decoded)) {
        $data['ipos'] = $decoded['ipos'] ?? [];
        $data['news'] = $decoded['news'] ?? [];
    }
}

$message = '';

if ($isLoggedIn && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    // ADD OR UPDATE IPO
    if ($action === 'save_ipo') {
        $id = preg_replace('/[^a-z0-9\-]/', '', strtolower(trim((string)$_POST['id'])));
        if (!$id) {
            $id = preg_replace('/[^a-z0-9]+/', '-', strtolower(trim((string)$_POST['name'])));
        }

        // $newIpo = [
        //     'id'           => $id,
        //     'name'         => trim((string)$_POST['name']),
        //     'category'     => trim((string)$_POST['category']),
        //     'exchange'     => trim((string)$_POST['exchange']),
        //     'status'       => trim((string)$_POST['status']),
        //     'priceLow'     => (float)$_POST['priceLow'],
        //     'priceHigh'    => (float)$_POST['priceHigh'],
        //     'issueSize'    => trim((string)$_POST['issueSize']),
        //     'lot'          => (int)$_POST['lot'],
        //     'gmp'          => (float)$_POST['gmp'],
        //     'openDate'     => trim((string)$_POST['openDate']),
        //     'closeDate'    => trim((string)$_POST['closeDate']),
        //     'listingDate'  => trim((string)$_POST['listingDate']),
        //     'subscription' => trim((string)$_POST['subscription']) ?: '—',
        //     'registrarUrl' => trim((string)$_POST['registrarUrl']) ?: 'https://www.bseindia.com/'
        // ];
        
        $newIpo = [
            'id'           => $id,
            'name'         => trim((string)$_POST['name']),
            'category'     => trim((string)$_POST['category']),
            'exchange'     => trim((string)$_POST['exchange']),
            'status'       => trim((string)$_POST['status']),
            'priceLow'     => (float)$_POST['priceLow'],
            'priceHigh'    => (float)$_POST['priceHigh'],
            'issueSize'    => trim((string)$_POST['issueSize']),
            'lot'          => (int)$_POST['lot'],
            'gmp'          => (float)$_POST['gmp'],
            'openDate'     => trim((string)$_POST['openDate']),
            'closeDate'    => trim((string)$_POST['closeDate']),
            'allotmentDate'=> trim((string)$_POST['allotmentDate']) ?: '—', // Added Bot Date
            'listingDate'  => trim((string)$_POST['listingDate']),
            'subscription' => trim((string)$_POST['subscription']) ?: '—',
            'registrarUrl' => trim((string)$_POST['registrarUrl']) ?: 'https://www.bseindia.com/'
        ];

        $editIndex = $_POST['edit_index'] ?? '';
        if ($editIndex !== '' && isset($data['ipos'][(int)$editIndex])) {
            $data['ipos'][(int)$editIndex] = $newIpo;
            $message = 'IPO updated successfully!';
        } else {
            array_unshift($data['ipos'], $newIpo); // Add to top of list
            $message = 'New IPO added successfully!';
        }

        file_put_contents($JSON_FILE, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    // DELETE IPO
    if ($action === 'delete_ipo' && isset($_POST['index'])) {
        $idx = (int)$_POST['index'];
        if (isset($data['ipos'][$idx])) {
            array_splice($data['ipos'], $idx, 1);
            file_put_contents($JSON_FILE, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $message = 'IPO deleted.';
        }
    }

    // ADD NEWS
    if ($action === 'add_news') {
        $newArticle = [
            'category' => strtoupper(trim((string)$_POST['category'])),
            'date'     => trim((string)$_POST['date']),
            'read'     => (int)$_POST['read'],
            'title'    => trim((string)$_POST['title']),
            'summary'  => trim((string)$_POST['summary']),
            'art'      => strtoupper(trim((string)$_POST['art']))
        ];
        array_unshift($data['news'], $newArticle);
        file_put_contents($JSON_FILE, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $message = 'News article published!';
    }

    // DELETE NEWS
    if ($action === 'delete_news' && isset($_POST['index'])) {
        $idx = (int)$_POST['index'];
        if (isset($data['news'][$idx])) {
            array_splice($data['news'], $idx, 1);
            file_put_contents($JSON_FILE, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            $message = 'News article removed.';
        }
    }
}

// Check if editing an existing IPO
$editingIpo = null;
$editIdx = '';
if ($isLoggedIn && isset($_GET['edit']) && isset($data['ipos'][(int)$_GET['edit']])) {
    $editIdx = (int)$_GET['edit'];
    $editingIpo = $data['ipos'][$editIdx];
}

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Panel | Streetfolio</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
<style>
  :root { --bg:#080d18; --panel:#111c2b; --line:#26354a; --green:#4de0b2; --red:#ff7f86; --gold:#f4c66a; --ink:#f4f7fb; --muted:#8e9aab; }
  * { box-sizing: border-box; }
  body { margin:0; background:var(--bg); color:var(--ink); font-family:"DM Sans",sans-serif; font-size:14px; line-height:1.5; }
  .wrap { max-width:1100px; margin:0 auto; padding:30px 20px; }
  .header { display:flex; justify-content:space-between; align-items:center; padding-bottom:20px; border-bottom:1px solid var(--line); margin-bottom:30px; }
  .header h1 { font:800 22px Manrope,sans-serif; margin:0; }
  .header h1 span { color:var(--green); }
  .panel { background:var(--panel); border:1px solid var(--line); border-radius:14px; padding:24px; margin-bottom:28px; }
  .panel h2 { font:700 18px Manrope,sans-serif; margin:0 0 18px; }
  .grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(210px, 1fr)); gap:14px; }
  label { display:block; font-size:11px; color:var(--muted); font-weight:700; margin-bottom:5px; text-transform:uppercase; letter-spacing:.05em; }
  input, select, textarea { width:100%; background:#0b1421; border:1px solid #36475e; border-radius:8px; padding:10px 12px; color:#fff; font:13px "DM Sans",sans-serif; }
  input:focus, select:focus, textarea:focus { outline:none; border-color:var(--green); }
  .btn { display:inline-block; background:var(--green); color:#061a1a; font:700 13px "DM Sans",sans-serif; border:0; border-radius:8px; padding:11px 18px; cursor:pointer; text-decoration:none; }
  .btn-ghost { background:transparent; border:1px solid #36475e; color:var(--ink); }
  .btn-danger { background:#3b1820; color:var(--red); border:1px solid #5c2330; padding:6px 10px; font-size:12px; }
  .btn-edit { background:#183834; color:var(--green); border:1px solid #265c55; padding:6px 10px; font-size:12px; }
  .alert { padding:12px 16px; border-radius:8px; margin-bottom:20px; font-weight:600; }
  .alert-ok { background:#123b34; border:1px solid #287b68; color:var(--green); }
  .alert-err { background:#3b1820; border:1px solid #7a2938; color:var(--red); }
  table { width:100%; border-collapse:collapse; margin-top:10px; }
  th { text-align:left; font-size:11px; color:var(--muted); text-transform:uppercase; padding:10px; border-bottom:1px solid var(--line); }
  td { padding:12px 10px; border-bottom:1px solid #1d2a3d; font-size:13px; }
  .login-box { max-width:380px; margin:90px auto; }
  .actions { display:flex; gap:8px; }
</style>
</head>
<body>

<?php if (!$isLoggedIn): ?>
  <div class="wrap login-box">
    <div class="panel">
      <h1 style="font:800 22px Manrope; margin:0 0 6px;">street<span style="color:var(--green)">folio</span></h1>
      <p style="color:var(--muted); margin:0 0 20px;">Enter admin password to manage IPOs</p>
      <?php if ($error): ?><div class="alert alert-err"><?= e($error) ?></div><?php endif; ?>
      <form method="post">
        <div style="margin-bottom:16px;">
          <label>Admin Password</label>
          <input type="password" name="login_pass" required autofocus>
        </div>
        <button class="btn" style="width:100%;" type="submit">Unlock Dashboard</button>
      </form>
    </div>
  </div>

<?php else: ?>
  <div class="wrap">
    <div class="header">
      <h1>street<span>folio</span> - Admin</h1>
      <div class="actions">
        <!--<a class="btn btn-ghost" href="index.php" target="_blank">View Live Site ↗</a>-->
        <a class="btn btn-ghost" href="/" target="_blank">View Live Site ↗</a>
        <a class="btn btn-ghost" href="admin.php?logout=1">Logout</a>
      </div>
    </div>

    <?php if ($message): ?><div class="alert alert-ok"><?= e($message) ?></div><?php endif; ?>

    <!-- ADD / EDIT IPO FORM -->
    <div class="panel">
      <h2><?= $editingIpo ? 'Edit IPO: ' . e($editingIpo['name']) : 'Add New IPO' ?></h2>
      <form method="post">
        <input type="hidden" name="action" value="save_ipo">
        <input type="hidden" name="edit_index" value="<?= e($editIdx) ?>">

        <div class="grid">
          <div>
            <label>Company Name *</label>
            <input type="text" name="name" required placeholder="e.g. Swiggy Limited" value="<?= e($editingIpo['name'] ?? '') ?>">
          </div>
          <div>
            <label>URL Slug ID (Auto if blank)</label>
            <input type="text" name="id" placeholder="e.g. swiggy" value="<?= e($editingIpo['id'] ?? '') ?>">
          </div>
          <div>
            <label>Category</label>
            <select name="category">
              <?php foreach (['Mainboard', 'SME'] as $cat): ?>
                <option value="<?= $cat ?>" <?= ($editingIpo['category'] ?? '') === $cat ? 'selected' : '' ?>><?= $cat ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label>Exchange</label>
            <input type="text" name="exchange" required placeholder="BSE & NSE" value="<?= e($editingIpo['exchange'] ?? 'BSE & NSE') ?>">
          </div>
          <div>
            <label>Status *</label>
            <select name="status">
              <?php foreach (['Upcoming', 'Open', 'Closed', 'Listed'] as $st): ?>
                <option value="<?= $st ?>" <?= ($editingIpo['status'] ?? '') === $st ? 'selected' : '' ?>><?= $st ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label>Price Low (₹) *</label>
            <input type="number" step="any" name="priceLow" required placeholder="210" value="<?= e($editingIpo['priceLow'] ?? '') ?>">
          </div>
          <div>
            <label>Price High (₹) *</label>
            <input type="number" step="any" name="priceHigh" required placeholder="225" value="<?= e($editingIpo['priceHigh'] ?? '') ?>">
          </div>
          <div>
            <label>Issue Size *</label>
            <input type="text" name="issueSize" required placeholder="₹1,240 Cr" value="<?= e($editingIpo['issueSize'] ?? '') ?>">
          </div>
          <div>
            <label>Lot Size (Shares) *</label>
            <input type="number" name="lot" required placeholder="66" value="<?= e($editingIpo['lot'] ?? '') ?>">
          </div>
          <div>
            <label>GMP Estimate (₹) *</label>
            <input type="number" step="any" name="gmp" required placeholder="48" value="<?= e($editingIpo['gmp'] ?? '0') ?>">
          </div>
          <div>
            <label>Open Date *</label>
            <input type="text" name="openDate" required placeholder="18 Nov 2026" value="<?= e($editingIpo['openDate'] ?? '') ?>">
          </div>
          <div>
            <label>Close Date *</label>
            <input type="text" name="closeDate" required placeholder="20 Nov 2026" value="<?= e($editingIpo['closeDate'] ?? '') ?>">
          </div>
          <div>
              <label>Bot / Allotment Date *</label>
              <input type="text" name="allotmentDate" required placeholder="24 Nov 2026" value="<?= e($editingIpo['allotmentDate'] ?? '') ?>">
          </div>
          <div>
            <label>Listing Date *</label>
            <input type="text" name="listingDate" required placeholder="26 Nov 2026" value="<?= e($editingIpo['listingDate'] ?? '') ?>">
          </div>
          <div>
            <label>Subscription (Times)</label>
            <input type="text" name="subscription" placeholder="8.42 or —" value="<?= e($editingIpo['subscription'] ?? '—') ?>">
          </div>
          <div>
            <label>Registrar URL</label>
            <input type="url" name="registrarUrl" placeholder="https://ris.kfintech.com/ipostatus/" value="<?= e($editingIpo['registrarUrl'] ?? 'https://www.bseindia.com/') ?>">
          </div>
        </div>

        <div style="margin-top:20px; display:flex; gap:10px;">
          <button class="btn" type="submit"><?= $editingIpo ? 'Save Changes' : 'Add IPO to Site' ?></button>
          <?php if ($editingIpo): ?>
            <a class="btn btn-ghost" href="admin.php">Cancel Edit</a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    <!-- MANAGE EXISTING IPOS -->
    <div class="panel">
      <h2>Manage IPOs (<?= count($data['ipos']) ?>)</h2>
      <div style="overflow-x:auto;">
        <table>
          <thead>
            <tr>
              <th>Company</th>
              <th>Status</th>
              <th>Price Band</th>
              <th>GMP</th>
              <th>Dates</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($data['ipos'] as $idx => $i): ?>
              <tr>
                <td><strong><?= e($i['name']) ?></strong><br><small style="color:var(--muted)"><?= e($i['category']) ?></small></td>
                <td><?= e($i['status']) ?></td>
                <td>₹<?= e($i['priceLow']) ?> – ₹<?= e($i['priceHigh']) ?></td>
                <td style="color:<?= $i['gmp'] >= 0 ? 'var(--green)' : 'var(--red)' ?>">₹<?= e($i['gmp']) ?></td>
                <td><?= e($i['openDate']) ?> to <?= e($i['closeDate']) ?></td>
                <td>
                  <div class="actions">
                    <a class="btn btn-edit" href="admin.php?edit=<?= $idx ?>">Edit</a>
                    <form method="post" onsubmit="return confirm('Delete <?= e($i['name']) ?>?');" style="margin:0;">
                      <input type="hidden" name="action" value="delete_ipo">
                      <input type="hidden" name="index" value="<?= $idx ?>">
                      <button class="btn btn-danger" type="submit">Delete</button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- MANAGE NEWS -->
    <div class="panel">
      <h2>Publish Market News</h2>
      <form method="post" style="margin-bottom:24px;">
        <input type="hidden" name="action" value="add_news">
        <div class="grid">
          <div>
            <label>Category</label>
            <input type="text" name="category" required placeholder="IPO BASICS">
          </div>
          <div>
            <label>Date</label>
            <input type="text" name="date" required value="<?= date('d M Y') ?>">
          </div>
          <div>
            <label>Read Time (Mins)</label>
            <input type="number" name="read" required value="4">
          </div>
          <div>
            <label>Card Badge Text</label>
            <input type="text" name="art" required placeholder="04 / MARKET UPDATE">
          </div>
        </div>
        <div style="margin-top:14px;">
          <label>Article Headline</label>
          <input type="text" name="title" required placeholder="Enter headline...">
        </div>
        <div style="margin-top:14px;">
          <label>Short Summary</label>
          <textarea name="summary" rows="2" required placeholder="Enter 1-2 sentence summary..."></textarea>
        </div>
        <button class="btn" style="margin-top:14px;" type="submit">Publish News</button>
      </form>

      <table>
        <thead><tr><th>Headline</th><th>Category</th><th>Date</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($data['news'] as $idx => $n): ?>
            <tr>
              <td><?= e($n['title']) ?></td>
              <td><?= e($n['category']) ?></td>
              <td><?= e($n['date']) ?></td>
              <td>
                <form method="post" onsubmit="return confirm('Delete this news card?');" style="margin:0;">
                  <input type="hidden" name="action" value="delete_news">
                  <input type="hidden" name="index" value="<?= $idx ?>">
                  <button class="btn btn-danger" type="submit">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>
</body>
</html>
<?php


require 'config.php';
require_login();


$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT id,fullname,email,user_type,picture,created_at FROM users WHERE id = ?');
$stmt->execute([$user_id]);
$user = $stmt->fetch();
if (!$user) { echo 'User not found'; exit; }
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Profile</title>

<style>
:root{
  --primary:#0f172a;
  --accent:#2563eb;
  --muted:#6b7280;
  --card:#ffffff;
  --bg:#eef2ff;
  --danger:#dc2626;
  --glass: rgba(255,255,255,0.6);
}

/* Reset & layout */
*{box-sizing:border-box}
body {
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(180deg, #eef2ff 0%, #f8fafc 60%);
    color: var(--primary);
    -webkit-font-smoothing:antialiased;
    -moz-osx-font-smoothing:grayscale;
}
.container {
    width: 92%;
    max-width: 1100px;
    margin: 34px auto;
}

/* NAVBAR */
.nav {
    background: linear-gradient(90deg, rgba(37,99,235,0.95), rgba(15,23,42,0.95));
    color: #fff;
    padding: 12px 18px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap:12px;
    box-shadow: 0 8px 30px rgba(15,23,42,0.12);
}
.nav .brand { font-weight:700; font-size:16px; letter-spacing:0.2px; color:#fff }
.nav a {
    color: rgba(255,255,255,0.9);
    text-decoration: none;
    margin-left: 12px;
    font-weight: 600;
    font-size:14px;
}
.nav a:hover { text-decoration:underline; }


.profile-grid{
  display:grid;
  grid-template-columns: 260px 1fr;
  gap:24px;
  margin-top:18px;
  align-items:start;
}


.card {
    background: linear-gradient(180deg, var(--card), var(--glass));
    border-radius: 14px;
    padding: 18px;
    box-shadow: 0 10px 30px rgba(20,20,50,0.06);
    border: 1px solid rgba(15,23,42,0.04);
}

/* AVATAR */
.avatar-wrap {
    display:flex;
    flex-direction:column;
    align-items:center;
    gap:12px;
    text-align:center;
}
.avatar {
    width:140px;
    height:140px;
    border-radius:50%;
    object-fit:cover;
    border:5px solid rgba(37,99,235,0.12);
    box-shadow: 0 8px 20px rgba(15,23,42,0.12);
    background: linear-gradient(135deg,#e6f0ff,#f0f7ff);
    font-size:40px;
    color:var(--accent);
    display:flex;
    align-items:center;
    justify-content:center;
}

/* ACTIONS */
.actions {
    display:flex;
    gap:10px;
    margin-top:6px;
}
.btn {
    padding:8px 12px;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
    font-size:13px;
    display:inline-flex;
    align-items:center;
    gap:8px;
}
.btn-outline {
    background:transparent;
    color:var(--accent);
    border:1px solid rgba(37,99,235,0.12);
}
.btn-primary {
    background:var(--accent);
    color:#fff;
    border:1px solid rgba(37,99,235,0.12);
}
.btn-danger {
    background:var(--danger);
    color:#fff;
}

/* MAIN INFO */
.user-info strong {
    display:block;
    font-size:20px;
    margin-bottom:6px;
}
.meta { color:var(--muted); font-size:13px; margin-bottom:4px; }

/* STATS */
.stats {
    display:flex;
    gap:10px;
    margin-top:14px;
}
.stat {
    flex:1;
    background:linear-gradient(180deg,#fff,#fbfdff);
    padding:10px;
    border-radius:10px;
    border:1px solid rgba(15,23,42,0.04);
    text-align:center;
}
.stat .num { font-weight:700; font-size:18px; color:var(--primary); }
.stat .label { color:var(--muted); font-size:12px; margin-top:4px; }

/* DTR SECTION */
.section {
    margin-top:12px;
}
.section .title {
    font-size:18px;
    color:var(--primary);
    font-weight:700;
    margin-bottom:8px;
}

/* TABLE */
.table-wrap {
    margin-top:8px;
    overflow:auto;
}
table {
    width:100%;
    border-collapse:separate;
    border-spacing:0;
    min-width:720px;
    background:transparent;
}
thead th {
    text-align:left;
    padding:12px 14px;
    background:linear-gradient(90deg, rgba(15,23,42,0.04), rgba(37,99,235,0.03));
    color:var(--primary);
    font-size:13px;
    font-weight:700;
    border-bottom:1px solid rgba(15,23,42,0.04);
}
tbody td {
    padding:12px 14px;
    background:#fff;
    border-bottom:1px solid rgba(15,23,42,0.03);
    font-size:14px;
    color:var(--primary);
}
tbody tr:hover td { background:linear-gradient(90deg, #f8fafc,#fff); }

/* small helper */
.badge {
    display:inline-block;
    padding:6px 10px;
    border-radius:999px;
    font-size:12px;
    font-weight:700;
    color:#fff;
}

/* responsive */
@media (max-width:900px){
  .profile-grid{ grid-template-columns:1fr; }
  .avatar{ width:120px;height:120px }
  table{ min-width:600px }
}
</style>

</head>

<body>

<div class="container">

  <!-- NAVBAR -->
  <div class="nav">
    <div class="brand">DTR Portal</div>
    <div style="margin-left:12px;color:rgba(255,255,255,0.9)">
      Welcome, <strong><?php echo htmlspecialchars($user['fullname']); ?></strong>
      <span style="color:rgba(255,255,255,0.7);font-weight:600;margin-left:8px">(<?php echo htmlspecialchars($user['user_type']); ?>)</span>
    </div>
    <div style="margin-left:auto">
      <?php if(is_admin()): ?>
        <a href="admin_dashboard.php">Admin Dashboard</a> |
      <?php endif; ?>
      <a href="logout.php">Logout</a>
    </div>
  </div>

  <!-- PROFILE GRID -->
  <div class="profile-grid">

    <!-- SIDEBAR -->
    <div class="card">
      <div class="avatar-wrap">
        <?php if($user['picture'] && file_exists($user['picture'])): ?>
          <img src="<?php echo htmlspecialchars($user['picture']); ?>" class="avatar" alt="avatar">
        <?php else: ?>
          <div class="avatar"><?php echo strtoupper(substr($user['fullname'], 0, 1)); ?></div>
        <?php endif; ?>

        <div style="width:100%;margin-top:8px">
          <div style="font-size:12px;color:var(--muted)">Member since</div>
          <div style="font-weight:700"><?php echo htmlspecialchars(date('F j, Y', strtotime($user['created_at']))); ?></div>
        </div>
      </div>

      <div class="stats" style="margin-top:14px">
        <div class="stat">
          <div class="num">—</div>
          <div class="label">Total Days</div>
        </div>
        <div class="stat">
          <div class="num">—</div>
          <div class="label">Late</div>
        </div>
        <div class="stat">
          <div class="num">—</div>
          <div class="label">Absences</div>
        </div>
      </div>

      <div style="margin-top:14px;text-align:center">
        <a href="delete_account.php" class="btn btn-danger"
           onclick="return confirm('Delete your account? This cannot be undone.');">
           Delete account
        </a>
      </div>
    </div>

    <!-- MAIN CONTENT -->
    <div>
      <div class="card">
        <div class="user-info">
          <strong><?php echo htmlspecialchars($user['fullname']); ?></strong>
          <div class="meta"><?php echo htmlspecialchars($user['email']); ?> · <span style="text-transform:capitalize"><?php echo htmlspecialchars($user['user_type']); ?></span></div>
        </div>

        <div class="section">
          <div class="title">DTR SYSTEM <span style="color:var(--muted);font-size:13px"> (Scheduler)</span></div>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Time In</th>
                  <th>Time Out</th>
                  <th>Breaks</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><?php echo htmlspecialchars(date('M d, Y')); ?></td>
                  <td>—</td>
                  <td>—</td>
                  <td>—</td>
                  <td><span class="badge" style="background:#94a3b8">No record</span></td>
                </tr>
                <tr>
                  <td><?php echo htmlspecialchars(date('M d, Y', strtotime('-1 day'))); ?></td>
                  <td>08:45</td>
                  <td>17:30</td>
                  <td>1h</td>
                  <td><span class="badge" style="background:#16a34a">Present</span></td>
                </tr>
              </tbody>
            </table>
          </div>

          <div style="margin-top:12px;font-size:13px;color:var(--muted)">
            Tip: Use the scheduler to add or edit your time entries.
          </div>
        </div>
      </div>
    </div>

  </div>
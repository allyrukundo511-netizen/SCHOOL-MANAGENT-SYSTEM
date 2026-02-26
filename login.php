<?php
// Developer-style login with secure backend
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli('localhost','root','','sms');
if($conn->connect_errno){
    die('DB connection failed: '.$conn->connect_error);
}

$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])){
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if($username === '' || $password === ''){
        $error = 'Enter username and password.';
    } else {
        $stmt = $conn->prepare('SELECT id, username, password FROM users WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $res = $stmt->get_result();
        if($res && $res->num_rows === 1){
            $row = $res->fetch_assoc();
            $hash = $row['password'];
            $verified = false;
            if(password_verify($password, $hash)){
                $verified = true;
            } elseif ($password === $hash) {
                // legacy plain-text password — rehash and accept
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $up = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
                $up->bind_param('si', $newHash, $row['id']);
                $up->execute();
                $verified = true;
            }

            if($verified){
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                header('Location: sms.php');
                exit;
            } else {
                $error = 'Wrong username or password.';
            }
        } else {
            $error = 'Wrong username or password.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Developer Login — SMS</title>
  <style>
    :root{--bg:#0f1724;--panel:#0b1220;--accent:#7c3aed;--muted:#94a3b8}
    *{box-sizing:border-box}
    body{margin:0;font-family:Inter,ui-sans-serif,system-ui,Segoe UI,Roboto,Helvetica,Arial;background:linear-gradient(180deg,var(--bg),#071024);color:#e6eef8;display:flex;align-items:center;justify-content:center;height:100vh}
    .panel{width:420px;background:linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.01));border:1px solid rgba(255,255,255,0.04);padding:28px;border-radius:12px;box-shadow:0 10px 30px rgba(2,6,23,0.6)}
    .brand{display:flex;align-items:center;gap:12px;margin-bottom:18px}
    .logo{width:46px;height:46px;border-radius:8px;background:linear-gradient(135deg,var(--accent),#2dd4bf);display:flex;align-items:center;justify-content:center;font-weight:700;color:#021124}
    h1{font-size:18px;margin:0}
    p.lead{color:var(--muted);margin:6px 0 18px;font-size:13px}
    form .row{display:flex;gap:10px;flex-direction:column}
    input[type=text],input[type=password]{background:transparent;border:1px solid rgba(255,255,255,0.06);padding:12px;border-radius:8px;color:#e6eef8}
    input::placeholder{color:rgba(230,238,248,0.4)}
    .actions{display:flex;gap:8px;align-items:center;margin-top:12px}
    button{background:var(--accent);border:none;color:#fff;padding:10px 14px;border-radius:8px;cursor:pointer}
    .secondary{background:transparent;border:1px solid rgba(255,255,255,0.06);color:var(--muted)}
    .error{background:#661010;color:#ffdede;padding:10px;border-radius:8px;margin-bottom:12px}
    .meta{margin-top:12px;color:var(--muted);font-size:13px}
    @media(max-width:480px){.panel{width:92vw;padding:18px}}
  </style>
</head>
<body>
  <div class="panel">
    <div class="brand">
      <div class="logo">SMS</div>
      <div>
        <h1>SMS ACADEMY —LOGIN</h1>
        <p class="lead">Sign  account to manage SMS academy</p>
      </div>
    </div>

    <?php if(!empty(
$error)): ?>
      <div class="error"><?php echo htmlspecialchars($error, ENT_QUOTES); ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
      <div class="row">
        <label class="sr-only">Username
          <input type="text" name="username" placeholder="username" required autofocus>
        </label>
        <label class="sr-only">Password
          <input type="password" name="password" placeholder="password" required>
        </label>
      </div>
      <div class="actions">
        <button type="submit" name="submit">Sign in</button>
        <button type="button" class="secondary" onclick="location.href='register.php'">Create account</button>
      </div>
      <div class="meta"></div>
    </form>
  </div>
</body>
</html>
<?php
// Developer-style register with OTP placeholder
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli('localhost','root','','sms');
if($conn->connect_errno){ die('DB connection failed: '.$conn->connect_error); }

$msg = '';
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])){
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $password2 = $_POST['password2'] ?? '';

        if($name === '' || $phone === '' || $password === ''){
                $msg = 'Please fill required fields.';
        } elseif($password !== $password2){
                $msg = 'Passwords do not match.';
        } else {
                // check existing phone
                $stmt = $conn->prepare('SELECT id FROM regster WHERE phone = ? LIMIT 1');
                $stmt->bind_param('s', $phone);
                $stmt->execute();
                $res = $stmt->get_result();
                if($res && $res->num_rows > 0){
                        $msg = 'Phone number already registered.';
                } else {
                        $hash = password_hash($password, PASSWORD_DEFAULT);
                        $otp = random_int(100000, 999999);
                        $otp_expire = date('Y-m-d H:i:s', strtotime('+10 minutes'));

                        $ins = $conn->prepare('INSERT INTO regster (name, phone, password, otp, otp_expire) VALUES (?, ?, ?, ?, ?)');
                        $ins->bind_param('ssiss', $name, $phone, $hash, $otp, $otp_expire);
                        $ins->execute();

                        // --- Send SMS: placeholder (configure Twilio or other provider) ---
                        /*
                        require 'vendor/autoload.php';
                        use Twilio\Rest\Client;
                        $sid = getenv('TWILIO_SID');
                        $token = getenv('TWILIO_AUTH_TOKEN');
                        $from = getenv('TWILIO_FROM');
                        $twilio = new Client($sid, $token);
                        $twilio->messages->create($phone, ['from'=>$from, 'body'=>"Your verification code: $otp"]);
                        */

                        $msg = 'Registration successful — verification code sent (your email/phone).';
                }
        }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Register — SMS (Developer)</title>
    <style>
        :root{--bg:#071022;--panel:#07182a;--accent:#06b6d4;--muted:#94a3b8}
        *{box-sizing:border-box}
        body{margin:0;font-family:Inter,system-ui,Segoe UI,Roboto,Helvetica,Arial;color:#e6eef8;background:linear-gradient(180deg,#020617,var(--bg));display:flex;align-items:center;justify-content:center;height:100vh}
        .card{width:420px;padding:28px;border-radius:12px;background:linear-gradient(180deg,rgba(255,255,255,0.02),rgba(255,255,255,0.01));border:1px solid rgba(255,255,255,0.03);box-shadow:0 12px 30px rgba(2,6,23,0.7)}
        .brand{display:flex;gap:12px;align-items:center;margin-bottom:12px}
        .logo{width:48px;height:48px;border-radius:10px;background:linear-gradient(135deg,var(--accent),#7c3aed);display:flex;align-items:center;justify-content:center;font-weight:700;color:#021124}
        h2{margin:0;font-size:18px}
        p.lead{color:var(--muted);margin:6px 0 18px;font-size:13px}
        form .row{display:flex;flex-direction:column;gap:10px}
        input{background:transparent;border:1px solid rgba(255,255,255,0.06);Padding:12px;border-radius:8px;color:#e6eef8}
        input::placeholder{color:rgba(230,238,248,0.4)}
        .actions{display:flex;gap:10px;margin-top:12px}
        button{background:var(--accent);border:none;padding:10px 14px;border-radius:8px;color:#021124;cursor:pointer}
        .secondary{background:transparent;border:1px solid rgba(255,255,255,0.06);color:var(--muted)}
        .msg{padding:10px;border-radius:8px;margin-bottom:12px}
        .msg.info{background:#042f2f;color:#c7fff6}
        .msg.error{background:#4a1111;color:#ffdede}
        @media(max-width:480px){.card{width:92vw;padding:18px}}
    </style>
</head>
<body>
    <div class="card">
        <div class="brand">
            <div class="logo">SMS</div>
            <div>
                <h2>Register — SMS ACADEMY</h2>
                <p class="lead">Create  account (SMS )</p>
            </div>
        </div>

        <?php if(!empty($msg)): ?>
            <div class="msg <?php echo (strpos($msg,'success')!==false || strpos($msg,'OTP')!==false)?'info':'error'; ?>"><?php echo htmlspecialchars($msg, ENT_QUOTES); ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <div class="row">
                <input type="text" name="name" placeholder="Full name" required>
                <input type="text" name="phone" placeholder="Phone (e.g. +2507...)" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="password2" placeholder="Confirm password" required>
            </div>
            <div class="actions">
                <button type="submit" name="register">Register</button>
                <button type="button" class="secondary" onclick="location.href='login.php'">Back to login</button>
            </div>
            <div style="margin-top:10px;color:var(--muted);font-size:13px">NOTE:YOUR CHOICE IS GOOD</div>
        </form>
    </div>
</body>
</html>
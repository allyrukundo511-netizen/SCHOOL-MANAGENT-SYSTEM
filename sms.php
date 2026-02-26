
<?php
// Require authenticated session
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}
//DB connection, 
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli('localhost','root','','sms');
if($conn->connect_errno){
    die('DB connection failed: '.$conn->connect_error);
}
function e($s){ return htmlspecialchars($s, ENT_QUOTES); }

// POST handlers
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    if(isset($_POST['add_student'])){
        $name = $_POST['name'] ?? '';
        $gender = $_POST['gender'] ?? '';
        $class = $_POST['class_trade'] ?? '';
        $reason = $_POST['reason'] ?? '';
        $stmt = $conn->prepare('INSERT INTO the1 (name, gender, class_trade, reason) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $name, $gender, $class, $reason);
        $stmt->execute();
        header('Location: '.$_SERVER['PHP_SELF'].'?msg=student_added'); exit;
    }
    if(isset($_POST['add_director'])){
        $stmt = $conn->prepare('INSERT INTO director (name,phone,email) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $_POST['d_name'], $_POST['d_phone'], $_POST['d_email']);
        $stmt->execute();
        header('Location: '.$_SERVER['PHP_SELF'].'?msg=director_added'); exit;
    }
    if(isset($_POST['add_teacher'])){
        $stmt = $conn->prepare('INSERT INTO teacher (name,subject,phone) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $_POST['t_name'], $_POST['t_subject'], $_POST['t_phone']);
        $stmt->execute();
        header('Location: '.$_SERVER['PHP_SELF'].'?msg=teacher_added'); exit;
    }
    if(isset($_POST['add_busser'])){
        $stmt = $conn->prepare('INSERT INTO busser (name,vehicle,phone) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $_POST['b_name'], $_POST['b_vehicle'], $_POST['b_phone']);
        $stmt->execute();
        header('Location: '.$_SERVER['PHP_SELF'].'?msg=busser_added'); exit;
    }
    if(isset($_POST['add_patron'])){
        $stmt = $conn->prepare('INSERT INTO patron (name,phone) VALUES (?, ?)');
        $stmt->bind_param('ss', $_POST['p_name'], $_POST['p_phone']);
        $stmt->execute();
        header('Location: '.$_SERVER['PHP_SELF'].'?msg=patron_added'); exit;
    }
    if(isset($_POST['add_matron'])){
        $stmt = $conn->prepare('INSERT INTO matron (name,phone) VALUES (?, ?)');
        $stmt->bind_param('ss', $_POST['m_name'], $_POST['m_phone']);
        $stmt->execute();
        header('Location: '.$_SERVER['PHP_SELF'].'?msg=matron_added'); exit;
    }
    if(isset($_POST['update'])){
        $stmt = $conn->prepare('UPDATE the1 SET name=?, gender=?, class_trade=?, reason=? WHERE id=?');
        $stmt->bind_param('ssssi', $_POST['name'], $_POST['gender'], $_POST['class_trade'], $_POST['reason'], $_POST['id']);
        $stmt->execute();
        header('Location: '.$_SERVER['PHP_SELF'].'?msg=student_updated'); exit;
    }
}

// GET delete handlers
if(isset($_GET['delete'])){
    $stmt = $conn->prepare('DELETE FROM the1 WHERE id = ?');
    $stmt->bind_param('i', $_GET['delete']); $stmt->execute();
    header('Location: '.$_SERVER['PHP_SELF'].'?msg=student_deleted'); exit;
}
if(isset($_GET['delete_director'])){
    $stmt = $conn->prepare('DELETE FROM director WHERE id = ?');
    $stmt->bind_param('i', $_GET['delete_director']); $stmt->execute();
    header('Location: '.$_SERVER['PHP_SELF'].'?msg=director_deleted'); exit;
}
if(isset($_GET['delete_teacher'])){
    $stmt = $conn->prepare('DELETE FROM teacher WHERE id = ?');
    $stmt->bind_param('i', $_GET['delete_teacher']); $stmt->execute();
    header('Location: '.$_SERVER['PHP_SELF'].'?msg=teacher_deleted'); exit;
}
if(isset($_GET['delete_busser'])){
    $stmt = $conn->prepare('DELETE FROM busser WHERE id = ?');
    $stmt->bind_param('i', $_GET['delete_busser']); $stmt->execute();
    header('Location: '.$_SERVER['PHP_SELF'].'?msg=busser_deleted'); exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>School Management System</title>
<style>
:root{--accent:#0077b6;--muted:#f4f6f8;--nav:#023e8a}
*{box-sizing:border-box}
body{margin:0;font-family:Inter,Arial,Helvetica,sans-serif;background:var(--muted);color:#222}
.header{background:linear-gradient(90deg,#1b6ca8,#2c5612);color:#fff;padding:16px 20px;display:flex;align-items:center;gap:16px}
.header img{width:64px;height:64px;border-radius:8px}
.container{display:flex;min-height:calc(100vh - 96px)}
nav{width:220px;background:var(--nav);color:#fff;padding-top:12px}
nav ul{list-style:none;padding:0;margin:0}
nav li{padding:14px 18px;border-bottom:1px solid rgba(255,255,255,0.06);cursor:pointer;display:flex;align-items:center;gap:10px}
nav li:hover{background:#0366b6}
nav li i{width:18px;text-align:center}
main{flex:1;padding:20px}
.card{background:#fff;padding:16px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.06);margin-bottom:16px}
.table{width:100%;border-collapse:collapse}
.table th,.table td{padding:10px;border:1px solid #eee;text-align:left}
.table th{background:var(--accent);color:#fff}
.form-row{display:flex;gap:10px;flex-wrap:wrap}
input[type=text],input[type=email],input[type=date],select,button{padding:10px;border:1px solid #ddd;border-radius:6px}
input,select{flex:1;min-width:160px}
button{background:var(--accent);color:#fff;border:none;padding:10px 16px;cursor:pointer;border-radius:6px}
button.secondary{background:#6c757d}
.action-btn{color:#d62828;text-decoration:none}
.flash{padding:10px;margin-bottom:12px;border-radius:6px}
.flash.success{background:#e6f7ee;color:#1b6b3a}
@media(max-width:800px){nav{display:none} .container{flex-direction:column}}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="header">
  <img src="rtb.png" alt="logo">
  <div>
    <div style="font-size:20px;font-weight:600">School Management System</div>
    <div style="font-size:12px;opacity:.9">Welcome to SMS Academy</div>
  </div>
  <div style="margin-left:auto"> <a href="logout.php" style="color:inherit;text-decoration:none;display:flex;align-items:center;gap:10px"><i class="fa fa-sign-out-alt"></i>Logout</a>


</div>
</div>
<div class="container">
<nav>
<ul>
<li onclick="showSection('dashboard')"><i class="fa fa-calendar"></i>DATES</li>
<li onclick="showSection('students')"><i class="fa fa-user-graduate"></i>STUDENTS</li>
<li onclick="showSection('D')"><i class="fa fa-user-tie"></i>DIRECTOR</li>
<li onclick="showSection('T')"><i class="fa fa-chalkboard-teacher"></i>TEACHERS</li>
<li onclick="showSection('S')"><i class="fa fa-bus"></i>BUSSER</li>
<li onclick="showSection('E')"><i class="fa fa-user"></i>PATRON</li>
<li onclick="showSection('Y')"><i class="fa fa-user-friends"></i>MATRON</li>

</ul>
</nav>
<main>
<?php if(isset($_GET['msg'])): ?>
  <div class="flash success card"><?php echo e($_GET['msg']); ?></div>
<?php endif; ?>

<section id="dashboard" class="card">
  <h2>Insert Session Date</h2>
  <form action="save_date.php" method="POST" class="form-row">
    <input type="date" name="date" required>
    <button type="submit" name="submit">Add Date</button>
  </form>
</section>

<section id="D" class="card" style="display:none">
  <h2>Director</h2>
  <table class="table">
    <tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Action</th></tr>
    <?php
    $res = $conn->query('SELECT * FROM director');
    while($row = $res->fetch_assoc()): ?>
    <tr>
      <td><?php echo e($row['id']); ?></td>
      <td><?php echo e($row['name']); ?></td>
      <td><?php echo e($row['phone']); ?></td>
      <td><?php echo e($row['email']); ?></td>
      <td><a href="?delete_director=<?php echo e($row['id']); ?>" class="action-btn"><i class="fa fa-trash"></i> Delete</a></td>
    </tr>
    <?php endwhile; ?>
  </table>
  <form method="POST" class="form-row" style="margin-top:12px">
    <input type="text" name="d_name" placeholder="Director Name" required>
    <input type="text" name="d_phone" placeholder="Phone" required>
    <input type="email" name="d_email" placeholder="Email" required>
    <button type="submit" name="add_director"><i class="fa fa-plus"></i> Add Director</button>
  </form>
</section>

<section id="T" class="card" style="display:none">
  <h2>Teachers</h2>
  <table class="table">
    <tr><th>ID</th><th>Name</th><th>Subject</th><th>Phone</th><th>Action</th></tr>
    <?php $res = $conn->query('SELECT * FROM teacher'); while($row = $res->fetch_assoc()): ?>
    <tr>
      <td><?php echo e($row['id']); ?></td>
      <td><?php echo e($row['name']); ?></td>
      <td><?php echo e($row['subject']); ?></td>
      <td><?php echo e($row['phone']); ?></td>
      <td><a href="?delete_teacher=<?php echo e($row['id']); ?>" class="action-btn"><i class="fa fa-trash"></i> Delete</a></td>
    </tr>
    <?php endwhile; ?>
  </table>
  <form method="POST" class="form-row" style="margin-top:12px">
    <input type="text" name="t_name" placeholder="Teacher Name" required>
    <input type="text" name="t_subject" placeholder="Subject" required>
    <input type="text" name="t_phone" placeholder="Phone" required>
    <button type="submit" name="add_teacher"><i class="fa fa-plus"></i> Add Teacher</button>
  </form>
</section>

<section id="S" class="card" style="display:none">
  <h2>Busser</h2>
  <table class="table">
    <tr><th>ID</th><th>Name</th><th>Vehicle</th><th>Phone</th><th>Action</th></tr>
    <?php $res = $conn->query('SELECT * FROM busser'); while($row = $res->fetch_assoc()): ?>
    <tr>
      <td><?php echo e($row['id']); ?></td>
      <td><?php echo e($row['name']); ?></td>
      <td><?php echo e($row['vehicle']); ?></td>
      <td><?php echo e($row['phone']); ?></td>
      <td><a href="?delete_busser=<?php echo e($row['id']); ?>" class="action-btn"><i class="fa fa-trash"></i> Delete</a></td>
    </tr>
    <?php endwhile; ?>
  </table>
  <form method="POST" class="form-row" style="margin-top:12px">
    <input type="text" name="b_name" placeholder="Busser Name" required>
    <input type="text" name="b_vehicle" placeholder="Vehicle" required>
    <input type="text" name="b_phone" placeholder="Phone" required>
    <button type="submit" name="add_busser"><i class="fa fa-plus"></i> Add Busser</button>
  </form>
</section>

<section id="E" class="card" style="display:none">
  <h2>Patron</h2>
  <form method="POST" class="form-row">
    <input type="text" name="p_name" placeholder="Patron Name" required>
    <input type="text" name="p_phone" placeholder="Phone" required>
    <button type="submit" name="add_patron"><i class="fa fa-plus"></i> Add Patron</button>
  </form>
</section>

<section id="Y" class="card" style="display:none">
  <h2>Matron</h2>
  <form method="POST" class="form-row">
    <input type="text" name="m_name" placeholder="Matron Name" required>
    <input type="text" name="m_phone" placeholder="Phone" required>
    <button type="submit" name="add_matron"><i class="fa fa-plus"></i> Add Matron</button>
  </form>
</section>

<section id="students" class="card" style="display:none">
  <h2>Students</h2>
  <table class="table">
    <tr><th>ID</th><th>Name</th><th>Gender</th><th>Class</th><th>Reason</th><th>Action</th></tr>
    <?php $res = $conn->query('SELECT * FROM the1'); while($row = $res->fetch_assoc()): ?>
    <tr>
      <td><?php echo e($row['id']); ?></td>
      <td><?php echo e($row['name']); ?></td>
      <td><?php echo e($row['gender']); ?></td>
      <td><?php echo e($row['class_trade']); ?></td>
      <td><?php echo e($row['reason']); ?></td>
      <td><a class="action-btn" href="?delete=<?php echo e($row['id']); ?>"><i class="fa fa-trash"></i> Delete</a></td>
    </tr>
    <?php endwhile; ?>
  </table>

  <div style="margin-top:16px;padding:12px;background:#fff;border-radius:8px">
    <h3>Add New Student</h3>
    <form method="POST" class="form-row">
      <input type="text" name="name" placeholder="Student Name" required>
      <input type="text" name="gender" placeholder="Gender" required>
      <input type="text" name="class_trade" placeholder="Class/Trade" required>
      <input type="text" name="reason" placeholder="Reason" required>
      <button type="submit" name="add_student"><i class="fa fa-plus"></i> Add Student</button>
    </form>
  </div>
</section>

</main>
</div>

<script>
function showSection(id){
  const ids = ['dashboard','students','D','S','T','Y','E'];
  ids.forEach(i=>{const el=document.getElementById(i); if(el) el.style.display='none'});
  const target = document.getElementById(id);
  if(target) target.style.display='block';
}
// default view
showSection('dashboard');
</script>
</body>
</html>

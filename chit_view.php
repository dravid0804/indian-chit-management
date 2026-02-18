<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$chit_id = (int)($_GET['chit_id'] ?? 0);
$month   = (int)($_GET['month'] ?? date('m'));
$year    = (int)($_GET['year'] ?? date('Y'));

$chit = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM chits WHERE id='$chit_id'")
);

/* FETCH MEMBERS */
$members = [];
$res = mysqli_query($conn,"
    SELECT id, member_name 
    FROM chit_members 
    WHERE chit_id='$chit_id'
    ORDER BY id ASC
");
while($r=mysqli_fetch_assoc($res)) $members[]=$r;

$totalCollected=0;
$totalRemaining=0;
$totalAmount=$chit['monthly_amount']*count($members);
$memberCount = count($members);
?>
<!DOCTYPE html>
<html>
<head>
<title><?= htmlspecialchars($chit['chit_name']) ?></title>

<style>
/* ===== GLOBAL ===== */
*{box-sizing:border-box}
body{
    font-family:"Segoe UI",Arial;
    background:#f4f6f8;
    margin:0;
    overflow-x:hidden;
}

/* ===== HEADER ===== */
header{
    background:linear-gradient(90deg,#2d89ef,#1b5fc9);
    color:#fff;
    padding:14px 18px;
    display:flex;
    align-items:center;
    position:fixed;
    top:0;
    width:100%;
    z-index:1000;
}
.menu-btn{font-size:22px;cursor:pointer}
.header-title{flex:1;text-align:center;font-size:20px;font-weight:600}

/* ===== SIDEBAR ===== */
.sidebar{
    position:fixed;top:0;left:-260px;
    width:260px;height:100%;
    background:#1f2937;
    padding-top:60px;
    transition:.35s ease;
    z-index:1200;
}
.sidebar.show{left:0}
.sidebar a{
    display:block;padding:14px 22px;
    color:#e5e7eb;text-decoration:none
}
.sidebar a:hover{background:#374151}
.close-btn{
    position:absolute;top:12px;left:12px;
    background:#dc3545;color:#fff;
    border:none;width:32px;height:32px;
    border-radius:6px;cursor:pointer;
}

/* ===== OVERLAY ===== */
.overlay{
    position:fixed;top:0;left:0;
    width:100%;height:100%;
    background:rgba(0,0,0,.4);
    display:none;z-index:1100
}
.overlay.show{display:block}

/* ===== MAIN ===== */
.main{
    padding-top:120px;
    transition:.35s ease
}
.main.shift{margin-left:260px}

/* Month dropdown */
.month-select{
    display:block;
    margin:10px auto;
    padding:6px 12px;
    font-size:16px;
    border-radius:6px;
    border:1px solid #ccc;
    cursor:pointer;
}

/* ===== TABLE ===== */
.chit-table{
    width:95%;margin:20px auto;
    border-collapse:collapse;background:#fff;
    border-radius:14px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}
.chit-table th{
    background:#2d89ef;color:#fff;padding:10px;font-weight:600;letter-spacing:.5px;
}
.chit-table td{
    padding:8px;text-align:center;
    border-bottom:1px solid #eee;font-size:14px;
}
.chit-table tr:hover{
    background:#f0f7ff;
}
.unpaid{background:#ffe6e6}
.paid-full{background:#e6ffea}
.total-row{background:#f1f1f1;font-weight:bold}

input[type=text]{width:140px;padding:6px}
input[type=number]{width:90px;padding:6px;text-align:center}

/* ===== GLOSSY BUTTONS ===== */
button{
    border:none;cursor:pointer;
    transition:all .25s ease;
}
.edit-btn,.save-btn,.history-btn,.export-btn{
    color:#fff;
    background:linear-gradient(135deg,#4facfe,#00c6ff);
    padding:8px 18px;
    border-radius:8px;
    box-shadow:0 4px 10px rgba(0,0,0,.2);
}
.save-btn{background:linear-gradient(135deg,#43e97b,#38f9d7)}
.history-btn{background:linear-gradient(135deg,#17a2b8,#0dcaf0)}
.export-btn{
    background:linear-gradient(135deg,#6f42c1,#9b6df3);
    display:block;margin:20px auto
}
.del-btn{
    background:linear-gradient(135deg,#ff4d4d,#dc3545);
    color:#fff;padding:6px 12px;border-radius:6px
}
button:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 14px rgba(0,0,0,.3)
}
button:active{transform:scale(.96)}

.save-mode{
    background:linear-gradient(135deg,#28a745,#5cd85c)!important
}
.edit-only{display:none}

/* ===== MODALS ===== */
.modal{
    display:none;position:fixed;
    top:0;left:0;width:100%;height:100%;
    background:rgba(0,0,0,.5);
    z-index:1300
}
.modal-content{
    background:#fff;
    width:360px;margin:120px auto;
    padding:25px;border-radius:12px;
    text-align:center;
    animation:pop .3s ease
}
@keyframes pop{
    from{transform:scale(.8);opacity:0}
    to{transform:scale(1);opacity:1}
}
.modal h3{margin-top:0;color:#2d89ef}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <button class="close-btn" onclick="toggleMenu()">✕</button>
    <a href="dashboard.php">Dashboard</a>
    <a href="create_chit.php">Create Chit</a>
    <a href="logout.php">Logout</a>
</div>

<div class="overlay" id="overlay" onclick="toggleMenu()"></div>

<header>
    <div class="menu-btn" onclick="toggleMenu()">☰</div>
    <div class="header-title">CHIT MANAGEMENT</div>
</header>

<div class="main" id="main">

<h2 style="text-align:center">
<?= htmlspecialchars($chit['chit_name']) ?> — <?= date('F', mktime(0,0,0,$month)) ?> <?= $year ?>
</h2>

<!-- Month dropdown -->
<select id="monthSelect" class="month-select" onchange="changeMonth()">
<?php
for($m=1;$m<=12;$m++){
    $selected = ($m==$month) ? 'selected' : '';
    echo "<option value='$m' $selected>".date('F', mktime(0,0,0,$m))."</option>";
}
?>
</select>

<div style="text-align:center">
<button id="editBtn" class="edit-btn" onclick="toggleEdit()">Edit Members</button>
<button class="edit-btn" onclick="openAddModal()">+ Add Member</button>
</div>

<table class="chit-table" id="memberTable">
<tr>
<th>Member</th><th>Total</th><th>Pay Now</th>
<th>Paid</th><th>Remaining</th><th>History</th>
<th>Save</th><th>Remove</th>
</tr>

<?php foreach($members as $m):
$hp=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT SUM(paid_amount) paid FROM payment_history
WHERE chit_id='$chit_id' AND member_id='{$m['id']}'
AND month='$month' AND year='$year'
"));
$paid=$hp['paid']??0;
$remain=$chit['monthly_amount']-$paid;
$totalCollected+=$paid;
$totalRemaining+=$remain;
$rowClass=($paid>=$chit['monthly_amount'])?'paid-full':(($paid==0)?'unpaid':'');
?>
<tr class="<?= $rowClass ?>" data-id="<?= $m['id'] ?>">
<form method="post" action="save_monthly.php" onsubmit="return validatePayment(this)">
<td>
<span class="name-text"><?= htmlspecialchars($m['member_name']) ?></span>
<input class="name-input edit-only" type="text" value="<?= htmlspecialchars($m['member_name']) ?>">
</td>
<td><?= $chit['monthly_amount'] ?></td>
<td><input type="number" name="amount_paid" max="<?= $chit['monthly_amount'] ?>"></td>
<td><?= $paid ?></td>
<td><?= $remain ?></td>
<td><button type="button" class="history-btn">History</button></td>
<td>
<input type="hidden" name="chit_id" value="<?= $chit_id ?>">
<input type="hidden" name="member_id" value="<?= $m['id'] ?>">
<input type="hidden" name="month" value="<?= $month ?>">
<input type="hidden" name="year" value="<?= $year ?>">
<button class="save-btn">Save</button>
</td>
<td><button type="button" class="del-btn">X</button></td>
</form>
</tr>
<?php endforeach; ?>

<tr class="total-row">
<td>Total</td><td><?= $totalAmount ?></td><td></td>
<td><?= $totalCollected ?></td><td><?= $totalRemaining ?></td>
<td colspan="3"></td>
</tr>
</table>

<button class="export-btn" onclick="exportPDF()">Export PDF</button>
</div>

<!-- ALERT MODAL -->
<div class="modal" id="alertModal">
<div class="modal-content">
<h3 id="alertTitle">Notice</h3>
<p id="alertMsg"></p>
<br>
<button class="save-btn" onclick="closeAlert()">OK</button>
</div>
</div>

<!-- ADD MEMBER MODAL -->
<div class="modal" id="addMemberModal">
<div class="modal-content">
<h3>Add Member</h3>
<form method="post" action="add_member.php">
<input type="hidden" name="chit_id" value="<?= $chit_id ?>">
<input type="text" name="member_name" placeholder="Enter member name" required>
<br><br>
<button class="save-btn">Add Member</button>
<button type="button" class="edit-btn" onclick="closeAddModal()">Cancel</button>
</form>
</div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>

<script>
const MEMBER_COUNT = <?= $memberCount ?>;

function toggleMenu(){
    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');
    main.classList.toggle('shift');
}

/* Month change */
function changeMonth(){
    const m = document.getElementById('monthSelect').value;
    const y = <?= $year ?>;
    window.location.href = "chit_details.php?chit_id=<?= $chit_id ?>&month=" + m + "&year=" + y;
}

/* CUSTOM ALERT */
function showAlert(title,msg){
    document.getElementById('alertTitle').innerText=title;
    document.getElementById('alertMsg').innerText=msg;
    document.getElementById('alertModal').style.display='block';
}
function closeAlert(){ document.getElementById('alertModal').style.display='none'; }

/* EDIT MEMBERS */
let edit=false;
function toggleEdit(){
    if(MEMBER_COUNT===0){
        showAlert("No Members","Please add at least one member before editing.");
        return;
    }
    edit=!edit;
    const btn=document.getElementById('editBtn');
    btn.innerText=edit?'Save Members':'Edit Members';
    btn.classList.toggle('save-mode',edit);
    document.querySelectorAll('.edit-only').forEach(e=>{
        e.style.display=edit?'inline':'none';
    });
}

/* PAYMENT VALIDATION */
function validatePayment(form){
    const amt=form.amount_paid.value;
    const max=<?= $chit['monthly_amount'] ?>;
    if(amt && amt>max){
        showAlert("Invalid Amount","Payment cannot exceed ₹"+max);
        form.amount_paid.value='';
        return false;
    }
    return true;
}

/* EXPORT PDF */
function exportPDF(){
const {jsPDF}=window.jspdf;
const doc=new jsPDF();
doc.setFontSize(16);
doc.text("<?= htmlspecialchars($chit['chit_name']) ?>",14,15);
doc.setFontSize(11);
doc.text("<?= date('F', mktime(0,0,0,$month)) ?> <?= $year ?>",14,22);
doc.text("Generated: "+new Date().toLocaleDateString(),14,28);

doc.autoTable({
    html:'#memberTable',
    startY:35,
    theme:'striped',
    styles:{fontSize:9},
    columnStyles:{5:{cellWidth:0},6:{cellWidth:0},7:{cellWidth:0}}
});
doc.save("chit_report.pdf");
}

/* ADD MEMBER */
function openAddModal(){ document.getElementById('addMemberModal').style.display='block'; }
function closeAddModal(){ document.getElementById('addMemberModal').style.display='none'; }

/* HISTORY */
document.querySelectorAll('.history-btn').forEach(btn=>{
    btn.onclick=function(){
        const row=this.closest('tr');
        const id=row.dataset.id;
        window.open(
            'member_history.php?member_id='+id+'&chit_id=<?= $chit_id ?>',
            '_blank',
            'width=700,height=500'
        );
    }
});

/* REMOVE MEMBER */
document.querySelectorAll('.del-btn').forEach(btn=>{
    btn.onclick=function(){
        const row=this.closest('tr');
        const id=row.dataset.id;
        if(confirm('Remove this member permanently?')){
            location.href='delete_member.php?id='+id+'&chit_id=<?= $chit_id ?>';
        }
    }
});
</script>

</body>
</html>

<?php
session_start();
if (!isset($_SESSION['students'])) {
  $_SESSION['students'] = [
    ['stdNo'=>'20003','stdName'=>'Ahmed Ali','stdEmail'=>'ahmed@gmail.com','stdGAP'=>88.7],
    ['stdNo'=>'30304','stdName'=>'Mona Khalid','stdEmail'=>'mona@gmail.com','stdGAP'=>78.5],
    ['stdNo'=>'10002','stdName'=>'Bilal Hmaza','stdEmail'=>'bilal@gmail.com','stdGAP'=>98.7],
    ['stdNo'=>'10005','stdName'=>'Said Ali','stdEmail'=>'said@gmail.com','stdGAP'=>98.7],
    ['stdNo'=>'10007','stdName'=>'Mohammed Ahmed','stdEmail'=>'mohamed@gmail.com','stdGAP'=>98.7],
  ];
}
$students = &$_SESSION['students'];
if (isset($_GET['delete'])) {
  $id = trim($_GET['delete']);
  $students = array_values(array_filter($students, fn($s)=>$s['stdNo']!==$id));
}
$err='';
if (!empty($_POST) && isset($_POST['add_one'])) {
  $name=trim($_POST['stdName']??''); $id=trim($_POST['stdNo']??'');
  $email=trim($_POST['stdEmail']??''); $gpa=trim($_POST['stdGAP']??'');
  if($name===''||$id===''||$email===''||$gpa==='') $err='Please fill all fields.';
  elseif(!is_numeric($gpa)) $err='GPA must be a number.';
  elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)) $err='Invalid email.';
  elseif(array_filter($students,fn($s)=>$s['stdNo']===$id)) $err='ID already exists.';
  else { $students[]=['stdNo'=>$id,'stdName'=>$name,'stdEmail'=>$email,'stdGAP'=>(float)$gpa]; header("Location: ".$_SERVER['PHP_SELF']); exit; }
}
if (!empty($_POST) && isset($_POST['import_csv']) && isset($_FILES['csv']) && is_uploaded_file($_FILES['csv']['tmp_name'])) {
  $fh=fopen($_FILES['csv']['tmp_name'],'r'); $line=0;
  while(($row=fgetcsv($fh))!==false){ $line++; if($line==1 && preg_match('/stdNo/i',$row[0]??'')) continue;
    [$id,$name,$email,$gpa]=array_pad($row,4,''); $id=trim($id);$name=trim($name);$email=trim($email);$gpa=trim($gpa);
    if($id===''||$name===''||$email===''||!is_numeric($gpa)) continue;
    if(array_filter($students,fn($s)=>$s['stdNo']===$id)) continue;
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)) continue;
    $students[]=['stdNo'=>$id,'stdName'=>$name,'stdEmail'=>$email,'stdGAP'=>(float)$gpa];
  }
  fclose($fh); header("Location: ".$_SERVER['PHP_SELF']); exit;
}
function gpaBadge(float $g): array {
  if ($g>=90) return ['Excellent','b-ex'];
  if ($g>=85) return ['Very Good','b-vg'];
  if ($g>=70) return ['Good','b-gd'];
  if ($g>=60) return ['Pass','b-ps'];
  return ['Fail','b-fl'];
}
?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Students – Elegant View</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root{
  --bg:#edf5ff; --bg2:#ffeef6; --panel:#ffffffcc; --text:#0f172a; --muted:#64748b;
  --ring: linear-gradient(135deg,#8ab4ff,transparent 60%), linear-gradient(315deg,#ffb2cf,transparent 60%);
  --blob1:#bde3ff44; --blob2:#ffc3d444;
}
[data-theme="dark"]{
  --bg:#0b1326; --bg2:#1a0f20; --panel:#0f172acc; --text:#e5e7eb; --muted:#9aa4b2;
  --ring: linear-gradient(135deg,#5ea1ff,transparent 60%), linear-gradient(315deg,#ff86b3,transparent 60%);
  --blob1:#2c5a8a55; --blob2:#7a244e55;
}
body{
  background:
    radial-gradient(900px 500px at -10% -10%, var(--blob1), transparent 60%),
    radial-gradient(900px 500px at 110% 110%, var(--blob2), transparent 60%),
    linear-gradient(120deg, var(--bg), var(--bg2));
  color:var(--text);
}
.panel{background:var(--panel); backdrop-filter: blur(10px); border:1px solid #ffffff33; border-radius:16px; box-shadow:0 10px 30px rgba(0,0,0,.08);}
.input-glass, .select-glass{background:var(--panel); border:1px solid #ffffff55; color:var(--text);}
.input-glass::placeholder{color:var(--muted);}
.toggle{position:fixed; top:14px; right:14px; z-index:99}
.stripe{
  position: relative; border-radius:18px; padding:16px 18px; background:var(--panel);
  display:flex; gap:16px; align-items:flex-start; transition: transform .15s ease, box-shadow .15s ease;
}
.stripe:hover{ transform: translateY(-2px); box-shadow: 0 16px 40px rgba(0,0,0,.12); }
.stripe::before{
  content:""; position:absolute; inset:0; border-radius:20px; padding:1px; background:var(--ring); -webkit-mask:
    linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0); -webkit-mask-composite: xor; mask-composite: exclude;
}
.avatar{
  flex:0 0 46px; height:46px; border-radius:12px; display:flex; align-items:center; justify-content:center;
  background: radial-gradient(120px 60px at 20% 20%, #fff6, transparent), linear-gradient(135deg,#6fb1ff,#ff9fcf);
  color:#fff; font-weight:700;
}
.info{flex:1 1 auto; min-width:0;}
.info h6{margin:0 0 6px 0; font-weight:700;}
.meta{color:var(--muted); font-size:.92rem;}
.badge-chip{display:inline-block; padding:.32rem .6rem; border-radius:999px; font-weight:600; font-size:.8rem;}
.b-ex{background:#0f6d4a; color:#fff} .b-vg{background:#0ea5b6; color:#fff}
.b-gd{background:#f59e0b; color:#111827} .b-ps{background:#64748b; color:#fff} .b-fl{background:#dc2626; color:#fff}
.actions{display:flex; align-items:center; gap:8px;}
.btn-ghost{border:1px solid #ffffff55; background:transparent; color:var(--muted);}
.btn-ghost:hover{background:#dc2626; color:#fff; border-color:#dc2626}
.grid{display:grid; grid-template-columns:1fr; gap:14px;}
@media (min-width: 768px){ .grid{grid-template-columns:1fr 1fr;} }
@media (min-width: 1200px){ .grid{grid-template-columns:1fr 1fr 1fr;} }
</style>
</head>
<body>
<button class="btn btn-sm btn-secondary toggle" id="toggleMode" title="Toggle Mode"><i class="bi bi-brightness-high"></i></button>
<div class="container py-4">
  <div class="panel p-3 p-md-4 mb-4">
    <div class="d-flex align-items-center gap-2 mb-3"><i class="bi bi-plus-lg fs-5"></i><h5 class="mb-0">Add New Student</h5></div>
    <?php if($err): ?><div class="alert alert-danger py-2 mb-3"><?= htmlspecialchars($err) ?></div><?php endif; ?>
    <form method="post" class="row g-2 g-md-3">
      <input type="hidden" name="add_one" value="1">
      <div class="col-12 col-md-3"><input class="form-control input-glass" name="stdName" placeholder="Student Name" required></div>
      <div class="col-6 col-md-2"><input class="form-control input-glass" name="stdNo" placeholder="ID" required></div>
      <div class="col-12 col-md-4"><input type="email" class="form-control input-glass" name="stdEmail" placeholder="Email" required></div>
      <div class="col-6 col-md-2"><input class="form-control input-glass" name="stdGAP" placeholder="GPA" required></div>
      <div class="col-6 col-md-1 d-grid"><button class="btn btn-primary">Add</button></div>
    </form>
  </div>
  <div id="grid" class="grid">
    <?php foreach ($students as $s): [$label,$cls]=gpaBadge((float)$s['stdGAP']); ?>
      <div class="stu-card"
           data-name="<?= htmlspecialchars(strtolower($s['stdName'])) ?>"
           data-id="<?= htmlspecialchars(strtolower($s['stdNo'])) ?>"
           data-email="<?= htmlspecialchars(strtolower($s['stdEmail'])) ?>"
           data-gpa="<?= htmlspecialchars((float)$s['stdGAP']) ?>">
        <div class="stripe">
          <div class="avatar"><?= htmlspecialchars(strtoupper($s['stdName'][0])) ?></div>
          <div class="info">
            <h6><?= htmlspecialchars($s['stdName']) ?></h6>
            <div class="meta">
              <i class="bi bi-credit-card-2-front me-1"></i>ID: <?= htmlspecialchars($s['stdNo']) ?> &nbsp; • &nbsp;
              <i class="bi bi-envelope me-1"></i><?= htmlspecialchars($s['stdEmail']) ?> &nbsp; • &nbsp;
              <i class="bi bi-graph-up me-1"></i>GPA: <?= number_format((float)$s['stdGAP'],1) ?>
            </div>
            <div class="mt-2">
              <span class="badge-chip <?= $cls ?>"><?= $label ?></span>
            </div>
          </div>
          <div class="actions ms-auto">
            <a class="btn btn-sm btn-ghost" href="?delete=<?= urlencode($s['stdNo']) ?>" title="Delete">
              <i class="bi bi-trash"></i>
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <div class="panel p-3 p-md-4 my-4">
    <div class="row g-2 align-items-center">
      <div class="col-12 col-md-4">
        <input id="search" class="form-control input-glass" placeholder="Search by name, ID or email">
      </div>
      <div class="col-6 col-md-3">
        <select id="sortBy" class="form-select select-glass">
          <option value="">Sort…</option>
          <option value="name_asc">Name A→Z</option>
          <option value="name_desc">Name Z→A</option>
          <option value="gpa_asc">GPA ↑</option>
          <option value="gpa_desc">GPA ↓</option>
        </select>
      </div>
      <div class="col-6 col-md-5 text-end">
        <button id="exportCsv" class="btn btn-outline-primary me-2"><i class="bi bi-download"></i> Export CSV</button>
        <form method="post" enctype="multipart/form-data" class="d-inline">
          <input type="hidden" name="import_csv" value="1">
          <label class="btn btn-outline-secondary mb-0">
            <i class="bi bi-upload"></i> Import CSV
            <input type="file" name="csv" accept=".csv" hidden onchange="this.form.submit()">
          </label>
        </form>
      </div>
    </div>
  </div>
  <div class="text-center text-muted mt-2 mb-4">
    Total Students: <strong id="totalCount"><?= count($students) ?></strong>
  </div>
</div>
<script>
const root=document.documentElement, saved=localStorage.getItem('theme'); if(saved) root.setAttribute('data-theme',saved);
document.getElementById('toggleMode').addEventListener('click',()=>{const cur=root.getAttribute('data-theme')==='dark'?'light':'dark';root.setAttribute('data-theme',cur);localStorage.setItem('theme',cur);});
const q=document.getElementById('search'),
      cards=[...document.querySelectorAll('.stu-card')],
      total=document.getElementById('totalCount'),
      grid=document.getElementById('grid');

function applyFilter(){
  const s=q.value.trim().toLowerCase(); let shown=0;
  cards.forEach(c=>{const hit=[c.dataset.name,c.dataset.id,c.dataset.email].some(v=>v.includes(s)); c.style.display=hit?'':'none'; if(hit) shown++;});
  total.textContent=shown;
}
q.addEventListener('input',applyFilter);

const sortSel=document.getElementById('sortBy');
function sortCards(){
  const val=sortSel.value; const sorted=[...cards].sort((a,b)=>{
    if(val==='name_asc') return a.dataset.name.localeCompare(b.dataset.name);
    if(val==='name_desc')return b.dataset.name.localeCompare(a.dataset.name);
    if(val==='gpa_asc')  return (+a.dataset.gpa)-(+b.dataset.gpa);
    if(val==='gpa_desc') return (+b.dataset.gpa)-(+a.dataset.gpa);
    return 0;
  });
  sorted.forEach(c=>grid.appendChild(c));
}
sortSel.addEventListener('change',sortCards);

document.getElementById('exportCsv').addEventListener('click',()=>{
  const visible=[...cards].filter(c=>c.style.display!=='none');
  const rows=[['stdNo','stdName','stdEmail','stdGAP']];
  visible.forEach(c=>{
    const id=c.dataset.id, name=c.dataset.name.replace(/\b\w/g,m=>m.toUpperCase()), email=c.dataset.email, gpa=c.dataset.gpa;
    rows.push([id,name,email,gpa]);
  });
  const csv=rows.map(r=>r.map(x=>`"${String(x).replace(/"/g,'""')}"`).join(',')).join('\r\n');
  const blob=new Blob([csv],{type:'text/csv;charset=utf-8;'}); const a=document.createElement('a');
  a.href=URL.createObjectURL(blob); a.download='students.csv'; a.click();
});
applyFilter();
</script>
</body>
</html>

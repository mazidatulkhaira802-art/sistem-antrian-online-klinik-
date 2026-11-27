<?php
require 'config.php';
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function login_user(){ return $_SESSION['user'] ?? null; }
function require_login(){
    if (!login_user()) { header('Location: index.php?page=login'); exit; }
}
function require_admin(){
    require_login();
    if (login_user()['role'] !== 'admin') { header('Location: index.php?page=beranda'); exit; }
}
$page = $_GET['page'] ?? 'beranda';
$err = '';
$ok = '';

if ($page === 'logout') { session_destroy(); header('Location: index.php'); exit; }

if ($page === 'register' && $_SERVER['REQUEST_METHOD']==='POST') {
    $nama=trim($_POST['nama']??''); $email=trim($_POST['email']??''); $hp=trim($_POST['no_hp']??'');
    $pw=$_POST['password']??'';
    if (!$nama || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pw)<6) $err='Lengkapi data dengan benar. Password minimal 6 karakter.';
    else {
        try {
            $st=$pdo->prepare("INSERT INTO users(nama,email,no_hp,password,role) VALUES(?,?,?,?, 'pasien')");
            $st->execute([$nama,$email,$hp,password_hash($pw,PASSWORD_DEFAULT)]);
            $ok='Registrasi berhasil. Silakan login.';
            $page='login';
        } catch(PDOException $ex){ $err='Email sudah digunakan atau data tidak valid.'; }
    }
}
if ($page === 'login' && $_SERVER['REQUEST_METHOD']==='POST') {
    $st=$pdo->prepare("SELECT * FROM users WHERE email=?"); $st->execute([trim($_POST['email']??'')]); $u=$st->fetch();
    if ($u && password_verify($_POST['password']??'', $u['password'])) {
        $_SESSION['user']=['id'=>$u['id'],'nama'=>$u['nama'],'email'=>$u['email'],'role'=>$u['role']];
        header('Location: index.php?page='.($u['role']==='admin'?'dashboard':'beranda')); exit;
    } else $err='Email atau password salah.';
}
if ($page === 'daftar' && $_SERVER['REQUEST_METHOD']==='POST') {
    require_login();
    $poli=(int)($_POST['poli_id']??0); $dokter=(int)($_POST['dokter_id']??0);
    $cek=$pdo->prepare("SELECT d.id,d.poli_id,p.nama_poli FROM dokter d JOIN poli p ON p.id=d.poli_id WHERE d.id=? AND d.poli_id=?");
    $cek->execute([$dokter,$poli]); $d=$cek->fetch();
    if (!$d) $err='Pilihan poli dan dokter tidak sesuai.';
    else {
        $tanggal=date('Y-m-d');
        $prefix='A';
        $q=$pdo->prepare("SELECT COUNT(*) FROM antrian WHERE tanggal=? AND poli_id=?"); $q->execute([$tanggal,$poli]);
        $nomor=$prefix.'-'.str_pad((int)$q->fetchColumn()+1,3,'0',STR_PAD_LEFT);
        $ins=$pdo->prepare("INSERT INTO antrian(user_id,poli_id,dokter_id,nomor_antrian,tanggal) VALUES(?,?,?,?,?)");
        $ins->execute([login_user()['id'],$poli,$dokter,$nomor,$tanggal]);
        header('Location: index.php?page=konfirmasi&id='.$pdo->lastInsertId()); exit;
    }
}
if ($page === 'ubah_status' && $_SERVER['REQUEST_METHOD']==='POST') {
    require_admin();
    $allowed=['Menunggu','Dipanggil','Dilayani','Selesai','Batal'];
    $status=$_POST['status']??'';
    if(in_array($status,$allowed,true)){
        $st=$pdo->prepare("UPDATE antrian SET status=? WHERE id=?"); $st->execute([$status,(int)$_POST['id']]);
    }
    header('Location: index.php?page=antrian'); exit;
}
if ($page === 'hapus_dokter' && login_user() && login_user()['role']==='admin') {
    $st=$pdo->prepare("DELETE FROM dokter WHERE id=?"); $st->execute([(int)($_GET['id']??0)]);
    header('Location: index.php?page=dokter'); exit;
}
if ($page === 'tambah_dokter' && $_SERVER['REQUEST_METHOD']==='POST') {
    require_admin();
    $st=$pdo->prepare("INSERT INTO dokter(nama_dokter,poli_id,jadwal) VALUES(?,?,?)");
    $st->execute([trim($_POST['nama_dokter']), (int)$_POST['poli_id'], trim($_POST['jadwal'])]);
    header('Location: index.php?page=dokter'); exit;
}

$polies=$pdo->query("SELECT * FROM poli ORDER BY id")->fetchAll();
$dokters=$pdo->query("SELECT d.*,p.nama_poli FROM dokter d JOIN poli p ON p.id=d.poli_id ORDER BY d.id")->fetchAll();
$me=login_user();
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Klinik Sehat - Sistem Antrian</title><link rel="stylesheet" href="style.css"></head><body>
<header class="topbar"><a class="brand" href="index.php"><span class="logo">✚</span><span><b>Klinik Sehat</b><small>Sehat Bersama, Lebih Baik</small></span></a><nav><a href="index.php">Beranda</a><a href="index.php?page=tentang">Tentang</a><a href="index.php?page=faq">FAQ</a><?php if($me): ?><a href="index.php?page=<?= $me['role']==='admin'?'dashboard':'status' ?>">Akun Saya</a><a class="nav-btn" href="index.php?page=logout">Logout</a><?php else: ?><a class="nav-btn" href="index.php?page=login">Login</a><?php endif; ?></nav></header>
<main class="container">
<?php if($err): ?><div class="alert error"><?=e($err)?></div><?php endif; ?><?php if($ok): ?><div class="alert success"><?=e($ok)?></div><?php endif; ?>

<?php if($page==='beranda'): ?>
<section class="hero"><div class="hero-copy"><span class="eyebrow">LAYANAN KESEHATAN MUDAH</span><h1>Sistem Antrian<br>Online Klinik</h1><p>Daftar antrian dengan mudah, lebih cepat dan nyaman. Pilih poli dan dokter tanpa harus menunggu lama di klinik.</p><a class="btn" href="index.php?page=<?= $me?'pendaftaran':'login' ?>">Mulai Antrian →</a></div><div class="hero-art"><div class="medical-cross">✚</div><div class="doctor-emoji">⚕</div><div class="art-note">Pelayanan cepat<br>dan terpercaya</div></div></section>
<div class="features"><div><span>◷</span><b>Antrian Online</b><small>Daftar kapan saja</small></div><div><span>ϟ</span><b>Proses Cepat</b><small>Hemat waktu tunggu</small></div><div><span>✓</span><b>Pelayanan Terpercaya</b><small>Prioritas kesehatan</small></div></div>
<section class="section"><h2>Pilih Layanan Poli</h2><p class="muted center">Kami menyediakan beberapa layanan pemeriksaan untuk kebutuhan kesehatan Anda.</p><div class="grid"><?php foreach($polies as $p): ?><div class="tile"><div class="tile-icon">✚</div><h3><?=e($p['nama_poli'])?></h3><p>Daftar pemeriksaan secara online.</p></div><?php endforeach; ?></div></section>
<?php elseif($page==='login'): ?>
<div class="auth-card"><h1>Selamat Datang</h1><p class="muted">Login untuk melanjutkan pendaftaran antrian.</p><form method="post"><label>Email / No. HP</label><input type="email" name="email" required placeholder="nama@email.com"><label>Password</label><input type="password" name="password" required placeholder="Masukkan password"><button class="btn full">Masuk</button></form><p class="center">Belum punya akun? <a href="index.php?page=register">Daftar di sini</a></p></div>
<?php elseif($page==='register'): ?>
<div class="auth-card"><h1>Registrasi Pasien</h1><p class="muted">Buat akun untuk mendaftar antrian klinik.</p><form method="post"><label>Nama lengkap</label><input name="nama" required><label>Email</label><input type="email" name="email" required><label>Nomor HP</label><input name="no_hp" required><label>Password (minimal 6 karakter)</label><input type="password" name="password" minlength="6" required><button class="btn full">Daftar</button></form><p class="center">Sudah punya akun? <a href="index.php?page=login">Login</a></p></div>
<?php elseif($page==='pendaftaran'): require_login(); ?>
<div class="panel"><div class="panel-head"><h2>Pendaftaran Antrian</h2><p>Langkah 1 dari 2 · Pilih poli dan dokter</p></div><form method="post" action="index.php?page=daftar" class="form-wide"><label>Pilih Poli</label><select name="poli_id" id="poli" required><option value="">-- Pilih Poli --</option><?php foreach($polies as $p): ?><option value="<?=$p['id']?>"><?=e($p['nama_poli'])?></option><?php endforeach; ?></select><label>Pilih Dokter</label><select name="dokter_id" id="dokter" required><option value="">-- Pilih dokter setelah memilih poli --</option><?php foreach($dokters as $d): ?><option value="<?=$d['id']?>" data-poli="<?=$d['poli_id']?>"><?=e($d['nama_dokter'])?> — <?=e($d['nama_poli'])?></option><?php endforeach; ?></select><div class="info">Pastikan pilihan poli dan dokter sudah benar sebelum melanjutkan.</div><button class="btn full">Daftar Antrian →</button></form></div>
<?php elseif($page==='daftar'): ?>
<?php elseif($page==='konfirmasi'): require_login(); $st=$pdo->prepare("SELECT a.*,p.nama_poli,d.nama_dokter FROM antrian a JOIN poli p ON p.id=a.poli_id JOIN dokter d ON d.id=a.dokter_id WHERE a.id=? AND a.user_id=?"); $st->execute([(int)($_GET['id']??0),$me['id']]); $a=$st->fetch(); ?>
<div class="auth-card success-card"><?php if($a): ?><div class="checkmark">✓</div><h1>Pendaftaran Berhasil!</h1><p>Nomor Antrian Anda</p><div class="queue-number"><?=e($a['nomor_antrian'])?></div><p><b><?=e($a['nama_poli'])?></b><br><?=e($a['nama_dokter'])?></p><div class="info">Estimasi waktu tunggu: <b>± 15 Menit</b><br>Status: <?=e($a['status'])?></div><a class="btn full" href="index.php?page=status">Lihat Status Antrian</a><?php else: ?><p>Data antrian tidak ditemukan.</p><?php endif; ?></div>
<?php elseif($page==='status'): require_login(); $st=$pdo->prepare("SELECT a.*,p.nama_poli,d.nama_dokter FROM antrian a JOIN poli p ON p.id=a.poli_id JOIN dokter d ON d.id=a.dokter_id WHERE a.user_id=? ORDER BY a.id DESC"); $st->execute([$me['id']]); $rows=$st->fetchAll(); ?>
<section class="panel"><div class="panel-head"><h2>Status Antrian Anda</h2></div><?php if(!$rows): ?><p class="center">Belum ada antrian. <a href="index.php?page=pendaftaran">Daftar sekarang</a>.</p><?php else: ?><div class="table-wrap"><table><tr><th>Nomor</th><th>Poli</th><th>Dokter</th><th>Tanggal</th><th>Status</th></tr><?php foreach($rows as $r): ?><tr><td><b><?=e($r['nomor_antrian'])?></b></td><td><?=e($r['nama_poli'])?></td><td><?=e($r['nama_dokter'])?></td><td><?=e($r['tanggal'])?></td><td><span class="status"><?=e($r['status'])?></span></td></tr><?php endforeach; ?></table></div><?php endif; ?><a class="btn" href="index.php?page=pendaftaran">Daftar Antrian Baru</a></section>
<?php elseif($page==='dashboard'): require_admin(); $total=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='pasien'")->fetchColumn(); $aktif=(int)$pdo->query("SELECT COUNT(*) FROM antrian WHERE status IN ('Menunggu','Dipanggil','Dilayani') AND tanggal=CURDATE()")->fetchColumn(); $selesai=(int)$pdo->query("SELECT COUNT(*) FROM antrian WHERE status='Selesai' AND tanggal=CURDATE()")->fetchColumn(); ?>
<div class="admin-layout"><aside class="sidebar"><h2>✚ Klinik Sehat</h2><a class="active" href="index.php?page=dashboard">▦ Dashboard</a><a href="index.php?page=pasien">♙ Data Pasien</a><a href="index.php?page=antrian">☷ Antrian</a><a href="index.php?page=dokter">⚕ Dokter</a><a href="index.php?page=laporan">▥ Laporan</a><a href="index.php?page=logout">⇥ Logout</a></aside><section class="admin-main"><h1>Dashboard Admin</h1><p class="muted">Ringkasan aktivitas klinik hari ini.</p><div class="stats"><div class="stat"><span>👥</span><small>Total Pasien</small><b><?=$total?></b></div><div class="stat"><span>◷</span><small>Antrian Aktif Hari Ini</small><b><?=$aktif?></b></div><div class="stat"><span>✓</span><small>Selesai Hari Ini</small><b><?=$selesai?></b></div></div><h2>Menu Pengelolaan</h2><div class="grid"><a class="tile" href="index.php?page=antrian"><h3>Kelola Antrian</h3><p>Ubah status antrian pasien.</p></a><a class="tile" href="index.php?page=dokter"><h3>Data Dokter</h3><p>Tambah atau hapus dokter.</p></a><a class="tile" href="index.php?page=laporan"><h3>Laporan</h3><p>Rekap jumlah antrian.</p></a></div></section></div>
<?php elseif($page==='pasien'): require_admin(); $rows=$pdo->query("SELECT id,nama,email,no_hp,created_at FROM users WHERE role='pasien' ORDER BY id DESC")->fetchAll(); ?>
<section class="panel"><h1>Data Pasien</h1><div class="table-wrap"><table><tr><th>Nama</th><th>Email</th><th>No. HP</th><th>Terdaftar</th></tr><?php foreach($rows as $r): ?><tr><td><?=e($r['nama'])?></td><td><?=e($r['email'])?></td><td><?=e($r['no_hp'])?></td><td><?=e($r['created_at'])?></td></tr><?php endforeach; ?></table></div></section>
<?php elseif($page==='antrian' || $page==='laporan'): require_admin(); $from=$_GET['from']??date('Y-m-01'); $to=$_GET['to']??date('Y-m-d'); $st=$pdo->prepare("SELECT a.*,u.nama,p.nama_poli,d.nama_dokter FROM antrian a JOIN users u ON u.id=a.user_id JOIN poli p ON p.id=a.poli_id JOIN dokter d ON d.id=a.dokter_id WHERE a.tanggal BETWEEN ? AND ? ORDER BY a.tanggal DESC,a.id DESC"); $st->execute([$from,$to]); $rows=$st->fetchAll(); ?>
<section class="panel"><h1><?=$page==='antrian'?'Pengelolaan Antrian':'Laporan Antrian'?></h1><form class="filter" method="get"><input type="hidden" name="page" value="<?=$page?>"><label>Dari</label><input type="date" name="from" value="<?=e($from)?>"><label>Sampai</label><input type="date" name="to" value="<?=e($to)?>"><button class="btn">Tampilkan</button><button type="button" class="btn secondary" onclick="window.print()">Cetak</button></form><div class="table-wrap"><table><tr><th>Nomor</th><th>Pasien</th><th>Poli</th><th>Dokter</th><th>Tanggal</th><th>Status</th><?php if($page==='antrian'): ?><th>Ubah Status</th><?php endif; ?></tr><?php foreach($rows as $r): ?><tr><td><?=e($r['nomor_antrian'])?></td><td><?=e($r['nama'])?></td><td><?=e($r['nama_poli'])?></td><td><?=e($r['nama_dokter'])?></td><td><?=e($r['tanggal'])?></td><td><?=e($r['status'])?></td><?php if($page==='antrian'): ?><td><form method="post" action="index.php?page=ubah_status" class="inline-form"><input type="hidden" name="id" value="<?=$r['id']?>"><select name="status"><?php foreach(['Menunggu','Dipanggil','Dilayani','Selesai','Batal'] as $s): ?><option <?=$r['status']===$s?'selected':''?>><?=$s?></option><?php endforeach; ?></select><button class="btn small">Simpan</button></form></td><?php endif; ?></tr><?php endforeach; ?></table></div><p class="muted">Jumlah data: <?=count($rows)?> antrian</p></section>
<?php elseif($page==='dokter'): require_admin(); ?>
<section class="panel"><h1>Data Dokter</h1><form method="post" action="index.php?page=tambah_dokter" class="doctor-form"><input name="nama_dokter" placeholder="Nama dokter" required><select name="poli_id" required><?php foreach($polies as $p): ?><option value="<?=$p['id']?>"><?=e($p['nama_poli'])?></option><?php endforeach; ?></select><input name="jadwal" placeholder="Jadwal praktik" value="Senin - Jumat"><button class="btn">Tambah Dokter</button></form><div class="table-wrap"><table><tr><th>Nama Dokter</th><th>Poli</th><th>Jadwal</th><th>Aksi</th></tr><?php foreach($dokters as $d): ?><tr><td><?=e($d['nama_dokter'])?></td><td><?=e($d['nama_poli'])?></td><td><?=e($d['jadwal'])?></td><td><a class="danger-link" onclick="return confirm('Hapus dokter ini?')" href="index.php?page=hapus_dokter&id=<?=$d['id']?>">Hapus</a></td></tr><?php endforeach; ?></table></div></section>
<?php elseif($page==='tentang' || $page==='faq'): ?><section class="panel"><h1><?=$page==='tentang'?'Tentang Klinik Sehat':'Pertanyaan Umum (FAQ)'?></h1><?php if($page==='tentang'): ?><p>Klinik Sehat menyediakan layanan pendaftaran antrian online untuk membantu pasien mendapatkan layanan kesehatan dengan lebih praktis.</p><?php else: ?><h3>Bagaimana cara mendapatkan nomor antrian?</h3><p>Login, pilih menu pendaftaran, tentukan poli dan dokter, lalu sistem akan memberikan nomor antrian.</p><h3>Apakah harus membuat akun?</h3><p>Ya, pasien perlu registrasi dan login terlebih dahulu.</p><?php endif; ?></section>
<?php else: ?><section class="panel"><h1>Halaman tidak ditemukan</h1><a href="index.php">Kembali ke beranda</a></section><?php endif; ?>
</main><footer>© <?=date('Y')?> Klinik Sehat · Sistem Antrian Online</footer>
<script>
const poli=document.getElementById('poli'), dokter=document.getElementById('dokter');
if(poli && dokter){ const opts=[...dokter.options]; poli.addEventListener('change',()=>{ dokter.value=''; opts.forEach((o,i)=>{if(i===0){o.hidden=false;return;} o.hidden=o.dataset.poli!==poli.value;}); }); }
</script></body></html>

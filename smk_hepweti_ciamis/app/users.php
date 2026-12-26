<?php
require_role(['admin']);
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name=post_string('name');$email=post_string('email');$role=post_string('role');$pass=(string)($_POST['password']??'');
    if($name && filter_var($email,FILTER_VALIDATE_EMAIL) && strlen($pass)>=8 && in_array($role,['admin','guru','siswa'],true)) {
        $q=$pdo->prepare('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)');
        try{$q->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT),$role]);flash('Pengguna berhasil dibuat.');}catch(PDOException $e){flash('Email sudah digunakan.','danger');}
        header('Location: '.url('users'));exit;
    } else flash('Lengkapi data. Password minimal 8 karakter.','danger');
}
page_title('Manajemen Pengguna');$rows=$pdo->query('SELECT id,name,email,role,is_active,created_at FROM users ORDER BY id DESC')->fetchAll();
?>
<div class="panel"><div class="panel-heading"><div><h5>Tambah Akun</h5><small>Buat akun Admin, Guru, atau Siswa.</small></div></div><form method="post" class="record-form"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><div class="row g-3">
<div class="col-md-3"><label class="form-label">Nama</label><input class="form-control" name="name" required></div><div class="col-md-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div><div class="col-md-2"><label class="form-label">Peran</label><select class="form-select" name="role"><option>admin</option><option>guru</option><option>siswa</option></select></div><div class="col-md-2"><label class="form-label" for="new-user-password">Password</label><div class="password-field"><input class="form-control" id="new-user-password" type="password" name="password" minlength="8" required><button class="password-toggle" type="button" data-password-toggle aria-controls="new-user-password" aria-label="Tampilkan password" aria-pressed="false"><i class="bi bi-eye-slash" aria-hidden="true"></i></button></div></div><div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary">Buat Akun</button></div></div></form><hr>
<div class="table-responsive"><table class="table"><thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?=e($r['name'])?></td><td><?=e($r['email'])?></td><td><?=e($r['role'])?></td><td><?= $r['is_active']?'Aktif':'Nonaktif' ?></td></tr><?php endforeach; ?></tbody></table></div></div><?php layout_footer(); ?>

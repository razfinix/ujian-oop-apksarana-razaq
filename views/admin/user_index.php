<?php $title='Kelola User'; require __DIR__.'/../component/header.php'; require __DIR__.'/../component/user/navbar.php'; require __DIR__.'/../component/user/sidebar.php'; ?>
<div class="main-content">
<div class="topbar"><div><h5 class="mb-0 fw-bold" style="color:#2c1e22;">Kelola User</h5></div>
<a href="index.php?module=user&action=create" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah</a></div>
<?php if(isset($_SESSION['success'])):?><div class="alert alert-success"><?=$_SESSION['success'];unset($_SESSION['success']);?></div><?php endif;?>
<?php if(isset($_SESSION['error'])):?><div class="alert alert-danger"><?=$_SESSION['error'];unset($_SESSION['error']);?></div><?php endif;?>
<div class="stat-card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
<thead><tr><th>#</th><th>Username</th><th>Nama</th><th>Role</th><th width="120">Aksi</th></tr></thead>
<tbody><?php $no=1; while($row=mysqli_fetch_assoc($data)):?>
<tr><td><?=$no++?></td><td><?=htmlspecialchars($row['username'])?></td><td><?=htmlspecialchars($row['nama_lengkap'])?></td>
<td><span class="badge bg-secondary"><?=strtoupper($row['role'])?></span></td>
<td><a href="index.php?module=user&action=edit&id=<?=$row['id']?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
<a href="index.php?module=user&action=delete&id=<?=$row['id']?>" class="btn btn-sm btn-outline-danger btn-hapus"><i class="fas fa-trash"></i></a></td></tr>
<?php endwhile;?></tbody></table></div></div>
<?php require __DIR__.'/../component/user/footer.php';?></div>
<?php require __DIR__.'/../component/footerjs.php';?>

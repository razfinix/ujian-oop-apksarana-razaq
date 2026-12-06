<?php $title='Data Peminjam'; require __DIR__.'/../component/header.php'; require __DIR__.'/../component/user/navbar.php'; require __DIR__.'/../component/user/sidebar.php'; ?>
<div class="main-content">
<div class="topbar"><div><h5 class="mb-0 fw-bold" style="color:#2c1e22;">Data Peminjam</h5><small class="text-muted">Orang yang meminjam alat</small></div>
<a href="index.php?module=peminjam&action=create" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah</a></div>
<?php if(isset($_SESSION['success'])):?><div class="alert alert-success"><?=$_SESSION['success'];unset($_SESSION['success']);?></div><?php endif;?>
<?php if(isset($_SESSION['error'])):?><div class="alert alert-danger"><?=$_SESSION['error'];unset($_SESSION['error']);?></div><?php endif;?>
<div class="stat-card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
<thead><tr><th>#</th><th>Kode</th><th>Nama</th><th>Identitas</th><th>Unit</th><th>No HP</th><th width="120">Aksi</th></tr></thead>
<tbody><?php $no=1; while($row=mysqli_fetch_assoc($data)):?>
<tr>
<td><?=$no++?></td>
<td><?=htmlspecialchars($row['kode_peminjam'])?></td>
<td><?=htmlspecialchars($row['nama_peminjam'])?></td>
<td><?=htmlspecialchars($row['identitas']??'-')?></td>
<td><?=htmlspecialchars($row['unit']??'-')?></td>
<td><?=htmlspecialchars($row['no_hp']??'-')?></td>
<td>
<a href="index.php?module=peminjam&action=edit&id=<?=$row['id']?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
<a href="index.php?module=peminjam&action=delete&id=<?=$row['id']?>" class="btn btn-sm btn-outline-danger btn-hapus"><i class="fas fa-trash"></i></a>
</td></tr>
<?php endwhile;?></tbody></table></div></div>
<?php require __DIR__.'/../component/user/footer.php';?></div>
<?php require __DIR__.'/../component/footerjs.php';?>

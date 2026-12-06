<?php $title='Data Alat'; require __DIR__.'/../component/header.php'; require __DIR__.'/../component/user/navbar.php'; require __DIR__.'/../component/user/sidebar.php'; ?>
<div class="main-content">
<div class="topbar"><div><h5 class="mb-0 fw-bold" style="color:#2c1e22;">Data Alat</h5></div>
<a href="index.php?module=alat&action=create" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah</a></div>
<?php if(isset($_SESSION['success'])):?><div class="alert alert-success"><?=$_SESSION['success'];unset($_SESSION['success']);?></div><?php endif;?>
<?php if(isset($_SESSION['error'])):?><div class="alert alert-danger"><?=$_SESSION['error'];unset($_SESSION['error']);?></div><?php endif;?>
<div class="stat-card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
<thead><tr><th>#</th><th>Kode</th><th>Nama</th><th>Kategori</th><th>Kondisi</th><th>Status</th><th>Stok</th><th width="120">Aksi</th></tr></thead>
<tbody><?php $no=1; while($row=mysqli_fetch_assoc($data)):?>
<tr><td><?=$no++?></td><td><?=htmlspecialchars($row['kode_alat'])?></td><td><?=htmlspecialchars($row['nama_alat'])?></td>
<td><?=htmlspecialchars($row['nama_kategori']??'-')?></td><td><?=htmlspecialchars($row['kondisi'])?></td>
<td><?php if($row['status']=='tersedia'):?><span class="badge bg-success">Tersedia</span><?php elseif($row['status']=='dipinjam'):?><span class="badge bg-warning text-dark">Dipinjam</span><?php else:?><span class="badge bg-secondary">Maintenance</span><?php endif;?></td>
<td><?=$row['stok']?></td>
<td><a href="index.php?module=alat&action=edit&id=<?=$row['id']?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
<a href="index.php?module=alat&action=delete&id=<?=$row['id']?>" class="btn btn-sm btn-outline-danger btn-hapus"><i class="fas fa-trash"></i></a></td></tr>
<?php endwhile;?></tbody></table></div></div>
<?php require __DIR__.'/../component/user/footer.php';?></div>
<?php require __DIR__.'/../component/footerjs.php';?>

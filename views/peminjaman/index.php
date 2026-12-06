<?php $title='Data Peminjaman'; require __DIR__.'/../component/header.php'; require __DIR__.'/../component/user/navbar.php'; require __DIR__.'/../component/user/sidebar.php'; ?>
<div class="main-content">
<div class="topbar"><div><h5 class="mb-0 fw-bold" style="color:#2c1e22;">Data Peminjaman</h5></div>
<a href="index.php?module=peminjaman&action=create" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Input Peminjaman</a></div>
<?php if(isset($_SESSION['success'])):?><div class="alert alert-success"><?=$_SESSION['success'];unset($_SESSION['success']);?></div><?php endif;?>
<?php if(isset($_SESSION['error'])):?><div class="alert alert-danger"><?=$_SESSION['error'];unset($_SESSION['error']);?></div><?php endif;?>
<div class="stat-card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
<thead><tr><th>#</th><th>Kode</th><th>Peminjam</th><th>Alat</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th><th width="140">Aksi</th></tr></thead>
<tbody><?php $no=1; while($row=mysqli_fetch_assoc($data)):?>
<tr><td><?=$no++?></td><td><?=htmlspecialchars($row['kode_peminjaman'])?></td>
<td><?=htmlspecialchars($row['nama_peminjam']??'-')?></td><td><?=htmlspecialchars($row['nama_alat']??'-')?></td>
<td><?=$row['tanggal_pinjam']?></td><td><?=$row['tanggal_kembali']?></td>
<td><?php if($row['status']=='dipinjam'):?><span class="badge bg-warning text-dark">Dipinjam</span>
<?php elseif($row['status']=='dikembalikan'):?><span class="badge bg-success">Dikembalikan</span>
<?php else:?><span class="badge bg-danger">Terlambat</span><?php endif;?></td>
<td><?php if($row['status']=='dipinjam'):?>
<a href="index.php?module=peminjaman&action=kembalikan&id=<?=$row['id']?>" class="btn btn-sm btn-success" onclick="return confirm('Konfirmasi pengembalian?')"><i class="fas fa-undo"></i></a>
<?php endif;?>
<a href="index.php?module=peminjaman&action=delete&id=<?=$row['id']?>" class="btn btn-sm btn-outline-danger btn-hapus"><i class="fas fa-trash"></i></a></td></tr>
<?php endwhile;?></tbody></table></div></div>
<?php require __DIR__.'/../component/user/footer.php';?></div>
<?php require __DIR__.'/../component/footerjs.php';?>

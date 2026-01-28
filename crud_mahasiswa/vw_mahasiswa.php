<?php 
include_once 'config.php';
include_once 'mahasiswa_controller.php';
$ctrl = new MahasiswaController($koneksi);
$res = $ctrl->handleRequest();

$page = $_GET['page'] ?? 'dashboard';
if (isset($_GET['action']) && $_GET['action'] != 'export') $page = 'data';
if (isset($_GET['cari'])) $page = 'data';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Informasi Mahasiswa Final</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --sidebar-bg: #0d1b2a; --main-bg: #f4f7fa; }
        body { background: var(--main-bg); font-family: 'Inter', sans-serif; }
        .sidebar { width: 260px; height: 100vh; position: fixed; background: var(--sidebar-bg); color: white; }
        .sidebar-brand { padding: 30px; border-bottom: 1px solid rgba(255,255,255,0.1); text-align: center; }
        .menu-item { padding: 15px 30px; display: block; color: rgba(255,255,255,0.7); text-decoration: none; border-left: 4px solid transparent; }
        .menu-item:hover, .menu-item.active { background: #1b263b; color: white; border-left-color: #3b82f6; }
        .main-content { margin-left: 260px; padding: 40px; }
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .stat-card { padding: 25px; color: white; border-radius: 15px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand"><h4 class="fw-bold"><i class="bi bi-mortarboard-fill"></i> SIM</h4></div>
    <div class="mt-4">
        <a href="?page=dashboard" class="menu-item <?= $page=='dashboard'?'active':'' ?>"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a href="?page=data" class="menu-item <?= $page=='data'?'active':'' ?>"><i class="bi bi-people me-2"></i> Data Mahasiswa</a>
        <a href="?action=export" class="menu-item text-success"><i class="bi bi-file-earmark-excel me-2"></i> Ekspor Excel</a>
    </div>
</div>

<div class="main-content">
    <?php if ($page == 'dashboard'): ?>
        <h3 class="fw-bold mb-4">Statistik Kampus</h3>
        <div class="row g-4">
            <div class="col-md-4"><div class="stat-card shadow-sm" style="background:#0d1b2a;"><h6>Total Mahasiswa</h6><h2><?= $res['stats']['total'] ?></h2></div></div>
            <div class="col-md-4"><div class="stat-card shadow-sm" style="background:#1b263b;"><h6>Laki-laki</h6><h2><?= $res['stats']['laki'] ?></h2></div></div>
            <div class="col-md-4"><div class="stat-card shadow-sm" style="background:#415a77;"><h6>Perempuan</h6><h2><?= $res['stats']['perempuan'] ?></h2></div></div>
        </div>
        <div class="mt-5 card card-custom p-5 text-center">
            <h5>Selamat Datang di Panel Admin</h5>
            <p class="text-muted">Gunakan menu di samping untuk mengelola data mahasiswa.</p>
        </div>

    <?php elseif ($page == 'data'): ?>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">Kelola Mahasiswa</h3>
            <form method="GET" class="d-flex gap-2">
                <input type="hidden" name="page" value="data">
                <input type="text" name="cari" class="form-control" placeholder="Cari NIM/Nama..." value="<?= $_GET['cari'] ?? '' ?>">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
                <?php if(isset($_GET['cari'])): ?><a href="?page=data" class="btn btn-secondary"><i class="bi bi-arrow-clockwise"></i></a><?php endif; ?>
            </form>
        </div>

        <div class="card card-custom p-4 mb-4">
            <h5 class="fw-bold mb-3"><?= isset($res['editData']) ? 'Edit Data' : 'Tambah Data' ?></h5>
            <form method="POST" action="vw_mahasiswa.php?page=data" class="row g-3">
                <input type="hidden" name="id" value="<?= $res['editData']['id'] ?? '' ?>">
                <div class="col-md-3"><input type="text" name="nim" class="form-control" placeholder="NIM" value="<?= $res['editData']['nim'] ?? '' ?>" required></div>
                <div class="col-md-3"><input type="text" name="nama" class="form-control" placeholder="Nama" value="<?= $res['editData']['nama'] ?? '' ?>" required></div>
                <div class="col-md-3"><input type="text" name="jurusan" class="form-control" placeholder="Jurusan" value="<?= $res['editData']['jurusan'] ?? '' ?>" required></div>
                <div class="col-md-3">
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="Laki-laki" <?= (isset($res['editData']) && $res['editData']['jenis_kelamin']=='Laki-laki')?'selected':'' ?>>Laki-laki</option>
                        <option value="Perempuan" <?= (isset($res['editData']) && $res['editData']['jenis_kelamin']=='Perempuan')?'selected':'' ?>>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-3"><input type="number" name="angkatan" class="form-control" placeholder="Angkatan" value="<?= $res['editData']['angkatan'] ?? '' ?>" required></div>
                <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email" value="<?= $res['editData']['email'] ?? '' ?>" required></div>
                <div class="col-md-3 text-end">
                    <button type="submit" name="save" class="btn btn-dark w-100">Simpan Data</button>
                </div>
            </form>
        </div>

        <div class="card card-custom overflow-hidden">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr><th>NIM</th><th>Nama</th><th>Jurusan</th><th>JK</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php while($row = $res['mahasiswa']->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-bold"><?= $row['nim'] ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['jurusan'] ?></td>
                        <td><span class="badge <?= $row['jenis_kelamin']=='Laki-laki'?'bg-primary':'bg-danger' ?>"><?= $row['jenis_kelamin'] ?></span></td>
                        <td>
                            <a href="?action=edit&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-dark"><i class="bi bi-pencil"></i></a>
                            <a href="?action=hapus&id=<?= $row['id'] ?>" class="btn btn-sm btn-dark" onclick="return confirm('Hapus?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
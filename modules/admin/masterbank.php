<?php
include_once __DIR__ . '/../../config/database.php';
$conn = getDBConnection();

// === Tambah Data Bank ===
if (isset($_POST['tambah'])) {
    $nama_bank    = $conn->real_escape_string($_POST['nama_bank']);
    $kode_bank    = $conn->real_escape_string($_POST['kode_bank']);
    $no_rekening  = $conn->real_escape_string($_POST['no_rekening']);
    $nama_pemilik = $conn->real_escape_string($_POST['nama_pemilik']);
    $status       = $conn->real_escape_string($_POST['status']);

    // upload logo
    $logo = '';
    if (!empty($_FILES['logo']['name'])) {
        $logo = time() . '_' . basename($_FILES['logo']['name']);
        $target_path = __DIR__ . '/../../public/uploads/' . $logo;
        move_uploaded_file($_FILES['logo']['tmp_name'], $target_path);
    }

    $sql = "INSERT INTO masterbank (nama_bank, kode_bank, no_rekening, nama_pemilik, logo, status)
            VALUES ('$nama_bank', '$kode_bank', '$no_rekening', '$nama_pemilik', '$logo', '$status')";
    $conn->query($sql);
    header("Location: /admin/masterbank");
    exit;
}

// === Hapus Data Bank ===
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $conn->query("DELETE FROM masterbank WHERE id = $id");
    header("Location: /admin/masterbank");
    exit;
}

// === Edit Data Bank ===
if (isset($_POST['edit'])) {
    $id           = (int) $_POST['id'];
    $nama_bank    = $conn->real_escape_string($_POST['nama_bank']);
    $kode_bank    = $conn->real_escape_string($_POST['kode_bank']);
    $no_rekening  = $conn->real_escape_string($_POST['no_rekening']);
    $nama_pemilik = $conn->real_escape_string($_POST['nama_pemilik']);
    $status       = $conn->real_escape_string($_POST['status']);

    $logo_update = "";
    if (!empty($_FILES['logo']['name'])) {
        $logo = time() . '_' . basename($_FILES['logo']['name']);
        $target_path = __DIR__ . '/../../public/uploads/' . $logo;
        move_uploaded_file($_FILES['logo']['tmp_name'], $target_path);
        $logo_update = ", logo='$logo'";
    }

    $sql = "UPDATE masterbank 
            SET nama_bank='$nama_bank', kode_bank='$kode_bank', no_rekening='$no_rekening', 
                nama_pemilik='$nama_pemilik', status='$status' $logo_update
            WHERE id=$id";
    $conn->query($sql);
    header("Location: /admin/masterbank");
    exit; 
}

include_once __DIR__ . '/partials/app.php';
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Master Bank</title>
  <link rel="stylesheet" href="../../../public/assets/css/adminlte.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<div class="container">
    <h3 class="mb-3">Master Bank</h3>

    <!-- Form Tambah -->
    <form method="post" enctype="multipart/form-data" class="card p-3 mb-4">
        <h5>Tambah Bank Baru</h5>
        <div class="row">
            <div class="col-md-4">
                <label>Nama Bank</label>
                <input type="text" name="nama_bank" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label>Kode Bank</label>
                <input type="text" name="kode_bank" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label>No Rekening</label>
                <input type="text" name="no_rekening" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label>Nama Pemilik</label>
                <input type="text" name="nama_pemilik" class="form-control" required>
            </div>
            <div class="col-md-3 mt-3">
                <label>Logo</label>
                <input type="file" name="logo" class="form-control">
            </div>
            <div class="col-md-2 mt-3">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>
            <div class="col-md-2 mt-4">
                <button type="submit" name="tambah" class="btn btn-success w-100">Tambah</button>
            </div>
        </div>
    </form>

    <!-- Tabel Data -->
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nama Bank</th>
                <th>Kode Bank</th>
                <th>No Rekening</th>
                <th>Pemilik</th>
                <th>Logo</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        $result = $conn->query("SELECT * FROM masterbank ORDER BY id DESC");
        while ($row = $result->fetch_assoc()):
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nama_bank']) ?></td>
                <td><?= htmlspecialchars($row['kode_bank']) ?></td>
                <td><?= htmlspecialchars($row['no_rekening']) ?></td>
                <td><?= htmlspecialchars($row['nama_pemilik']) ?></td>
                <td>
                    <?php if ($row['logo']): ?>
                        <img src="../../../public/uploads/<?= htmlspecialchars($row['logo']) ?>" alt="Logo" width="60">
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="badge bg-<?= $row['status'] == 'aktif' ? 'success' : 'secondary' ?>">
                        <?= htmlspecialchars($row['status']) ?>
                    </span>
                </td>
                <td>
                    <a href="?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Hapus data ini?')">Hapus</a>

                    <!-- Tombol Edit -->
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#editModal<?= $row['id'] ?>">Edit</button>
                </td>
            </tr>

            <!-- Modal Edit -->
            <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <form method="post" enctype="multipart/form-data">
                    <div class="modal-header">
                      <h5 class="modal-title">Edit Bank</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <input type="hidden" name="id" value="<?= $row['id'] ?>">
                      <div class="mb-2">
                        <label>Nama Bank</label>
                        <input type="text" name="nama_bank" value="<?= htmlspecialchars($row['nama_bank']) ?>" class="form-control" required>
                      </div>
                      <div class="mb-2">
                        <label>Kode Bank</label>
                        <input type="text" name="kode_bank" value="<?= htmlspecialchars($row['kode_bank']) ?>" class="form-control" required>
                      </div>
                      <div class="mb-2">
                        <label>No Rekening</label>
                        <input type="text" name="no_rekening" value="<?= htmlspecialchars($row['no_rekening']) ?>" class="form-control" required>
                      </div>
                      <div class="mb-2">
                        <label>Nama Pemilik</label>
                        <input type="text" name="nama_pemilik" value="<?= htmlspecialchars($row['nama_pemilik']) ?>" class="form-control" required>
                      </div>
                      <div class="mb-2">
                        <label>Logo</label>
                        <input type="file" name="logo" class="form-control">
                      </div>
                      <div class="mb-2">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="aktif" <?= $row['status'] == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="nonaktif" <?= $row['status'] == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                      <button type="submit" name="edit" class="btn btn-primary">Simpan</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>

        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include_once __DIR__ . '/partials/footer.php';?>

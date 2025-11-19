<?php
include_once __DIR__ . '/../../config/database.php';
$conn = getDBConnection();

// Folder untuk menyimpan icon
$uploadDir = __DIR__ . '/../../uploads/icons/';
if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);

// Proses Create
if (isset($_POST['simpan'])) {
    $nama_kategori = $_POST['nama_kategori'];
    $icon_file = $_FILES['icon']['name'];

    $icon_path = '';
    if ($icon_file) {
        $targetFile = $uploadDir . basename($icon_file);
        if (move_uploaded_file($_FILES['icon']['tmp_name'], $targetFile)) {
            $icon_path = 'uploads/icons/' . $icon_file;
        }
    }

    $query = $conn->query("INSERT INTO kategori (nama_kategori, icon) VALUES ('$nama_kategori', '$icon_path')");
    if ($query) {
        header("Location: /admin/kategori");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Gagal menambahkan kategori: " . $conn->error . "</div>";
    }
}

// Proses Update
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama_kategori = $_POST['nama_kategori'];
    $icon_path = $_POST['existing_icon'];

    if (!empty($_FILES['icon']['name'])) {
        $icon_file = $_FILES['icon']['name'];
        $targetFile = $uploadDir . basename($icon_file);
        if (move_uploaded_file($_FILES['icon']['tmp_name'], $targetFile)) {
            $icon_path = 'uploads/icons/' . $icon_file;
        }
    }

    $query = $conn->query("UPDATE kategori SET nama_kategori='$nama_kategori', icon='$icon_path' WHERE id='$id'");
    if ($query) {
        header("Location: /admin/kategori");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Gagal update kategori: " . $conn->error . "</div>";
    }
}

// Proses Delete
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $row = $conn->query("SELECT icon FROM kategori WHERE id='$id'")->fetch_assoc();
    if ($row['icon'] && file_exists(__DIR__ . '/../../' . $row['icon'])) {
        unlink(__DIR__ . '/../../' . $row['icon']);
    }

    $query = $conn->query("DELETE FROM kategori WHERE id='$id'");
    if ($query) header("Location: /admin/kategori");
    else echo "<div class='alert alert-danger'>Gagal hapus kategori: " . $conn->error . "</div>";
}

include_once __DIR__ . '/partials/app.php';
?>

<main class="app-main">
    <div class="container mt-4">
        <h2 class="mb-4 text-primary">Manajemen Kategori</h2>

        <!-- Form tambah / edit kategori -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <?php
                $editMode = isset($_GET['edit']);
                $data = null;
                if ($editMode) {
                    $id = $_GET['edit'];
                    $data = $conn->query("SELECT * FROM kategori WHERE id='$id'")->fetch_assoc();
                }
                ?>
                <h5 class="card-title"><?= $editMode ? 'Edit Kategori' : 'Tambah Kategori' ?></h5>
                <form method="post" class="row g-3" enctype="multipart/form-data">
                    <?php if ($editMode) : ?>
                        <input type="hidden" name="id" value="<?= $data['id'] ?>">
                        <input type="hidden" name="existing_icon" value="<?= $data['icon'] ?>">
                    <?php endif; ?>

                    <div class="col-md-6">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" value="<?= $editMode ? $data['nama_kategori'] : '' ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Icon (Drag & Drop / Klik untuk pilih)</label>
                        <div id="dropZone" class="border border-primary rounded p-3 text-center" style="cursor:pointer;">
                            <span id="dropText">Tarik file di sini atau klik untuk pilih</span>
                            <input type="file" name="icon" id="iconInput" class="form-control d-none" <?= $editMode ? '' : 'required' ?>>
                            <div class="mt-2">
                                <img id="iconPreview" src="<?= $editMode ? '../../' . $data['icon'] : '' ?>" style="height:50px;">
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <button type="submit" name="<?= $editMode ? 'update' : 'simpan' ?>" class="btn <?= $editMode ? 'btn-success' : 'btn-primary' ?>">
                            <?= $editMode ? 'Update' : 'Simpan' ?>
                        </button>
                        <?php if ($editMode) : ?>
                            <a href="/admin/kategori" class="btn btn-secondary">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel daftar kategori -->
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Daftar Kategori</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Nama Kategori</th>
                                <th>Icon</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $result = $conn->query("SELECT * FROM kategori ORDER BY id DESC");
                            while ($row = $result->fetch_assoc()) :
                            ?>
                                <tr>
                                    <td><?= $no ?></td>
                                    <td><?= $row['nama_kategori'] ?></td>
                                    <td>
                                        <?php if ($row['icon']) : ?>
                                            <img src="../../<?= $row['icon'] ?>" style="height:40px;">
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="?edit=<?= $row['id'] ?>" class="btn btn-sm btn-warning me-1">Edit</a>
                                        <a href="?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php
                                $no++;
                            endwhile;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Script drag & drop preview -->
<script>
const dropZone = document.getElementById('dropZone');
const iconInput = document.getElementById('iconInput');
const iconPreview = document.getElementById('iconPreview');

dropZone.addEventListener('click', () => iconInput.click());

dropZone.addEventListener('dragover', e => {
    e.preventDefault();
    dropZone.classList.add('bg-light');
});

dropZone.addEventListener('dragleave', e => {
    e.preventDefault();
    dropZone.classList.remove('bg-light');
});

dropZone.addEventListener('drop', e => {
    e.preventDefault();
    dropZone.classList.remove('bg-light');
    const file = e.dataTransfer.files[0];
    if (file) {
        iconInput.files = e.dataTransfer.files;
        const reader = new FileReader();
        reader.onload = function(e){
            iconPreview.src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
});

iconInput.addEventListener('change', function(e){
    const file = this.files[0];
    if(file){
        const reader = new FileReader();
        reader.onload = function(e){
            iconPreview.src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
});
</script>

<?php include_once __DIR__ . '/partials/footer.php'; ?>

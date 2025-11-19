<?php
include_once __DIR__ . '/../../config/database.php';

$uploadDir = __DIR__ . '/../../uploads/posts/';
if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);

// FETCH untuk modal edit (FIX JSON)
if (isset($_GET['fetch']) && $_GET['fetch'] == 1 && isset($_GET['id'])) {

    if (ob_get_length()) ob_clean();

    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-cache, must-revalidate');

    $id = intval($_GET['id']);
    $conn = getDBConnection();

    $result = $conn->query("SELECT * FROM posts WHERE id='$id'");
    if ($result && $result->num_rows > 0) {
        echo json_encode($result->fetch_assoc());
    } else {
        echo json_encode(['error' => 'Data tidak ditemukan']);
    }

    $conn->close();
    exit;
}

// SINGLE DELETE
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn = getDBConnection();

    $row = $conn->query("SELECT foto FROM posts WHERE id=$id")->fetch_assoc();
    if ($row['foto'] && file_exists(__DIR__ . '/../../' . $row['foto'])) {
        unlink(__DIR__ . '/../../' . $row['foto']);
    }

    $conn->query("DELETE FROM posts WHERE id=$id");
    $conn->close();

    header("Location: /admin/posts");
    exit;
}

// CREATE / UPDATE
if (isset($_POST['simpan']) || isset($_POST['update'])) {
    $conn = getDBConnection();
    $id = $_POST['id'] ?? null;
    $judul = $_POST['judul'];
    $slug = $_POST['slug'];
    $nominal = $_POST['nominal'];
    $deskripsi = $_POST['deskripsi'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status'];
    $kategori_id = $_POST['kategori_id'];
    $created_by = 1;

    $foto_path = $_POST['existing_foto'] ?? '';

    if (!empty($_FILES['foto']['name'])) {
        $foto_file = $_FILES['foto']['name'];
        $targetFile = $uploadDir . basename($foto_file);
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $targetFile)) {
            if ($foto_path && file_exists(__DIR__ . '/../../' . $foto_path))
                unlink(__DIR__ . '/../../' . $foto_path);
            $foto_path = 'uploads/posts/' . $foto_file;
        }
    }

    if (isset($_POST['simpan'])) {
        $conn->query("INSERT INTO posts (judul, slug, nominal, deskripsi, foto, tanggal, status, created_by, kategori_id)
                      VALUES ('$judul', '$slug', '$nominal', '$deskripsi', '$foto_path', '$tanggal', '$status', '$created_by', '$kategori_id')");
    } else {
        $conn->query("UPDATE posts SET judul='$judul', slug='$slug', nominal='$nominal', deskripsi='$deskripsi',
                      foto='$foto_path', tanggal='$tanggal', status='$status', kategori_id='$kategori_id' WHERE id='$id'");
    }
    $conn->close();
    header("Location: /admin/posts");
    exit;
}

// BULK DELETE
if (isset($_POST['delete_bulk'])) {
    $conn = getDBConnection();
    $ids = explode(',', $_POST['delete_ids'] ?? '');
    foreach ($ids as $id) {
        $row = $conn->query("SELECT foto FROM posts WHERE id='$id'")->fetch_assoc();
        if ($row['foto'] && file_exists(__DIR__ . '/../../' . $row['foto'])) unlink(__DIR__ . '/../../' . $row['foto']);
        $conn->query("DELETE FROM posts WHERE id='$id'");
    }
    $conn->close();
    header("Location: /admin/posts");
    exit;
}

include_once __DIR__ . '/partials/app.php';
?>

<main class="app-main">
<div class="container-fluid mt-4">
    <div class="row">
        <div class="col">
            <h2 class="mb-4">Posts Admin</h2>

            <div class="mb-3 d-flex justify-content-between">
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#postModal" onclick="openModal('tambah')">Tambah Post</button>
                <form method="post" id="bulkDeleteForm">
                    <input type="hidden" name="delete_bulk" value="1">
                    <input type="hidden" name="delete_ids" id="delete_ids">
                    <button type="submit" class="btn btn-danger">Delete Terpilih</button>
                </form>
            </div>

            <!-- Modal -->
            <div class="modal fade" id="postModal" tabindex="-1" aria-labelledby="postModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-lg">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="postModalLabel">Tambah Post</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <form method="post" enctype="multipart/form-data" id="postForm">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="post_id">
                        <input type="hidden" name="existing_foto" id="existing_foto">

                        <div class="mb-3">
                            <label class="form-label">Judul</label>
                            <input type="text" class="form-control" name="judul" id="judul" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Slug</label>
                            <input type="text" class="form-control" name="slug" id="slug" required readonly>
                            <small class="text-muted">Slug otomatis dibuat dari judul</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nominal</label>
                            <input type="number" class="form-control" name="nominal" id="nominal" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea class="form-control" name="deskripsi" id="deskripsi" rows="4" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select class="form-select" name="kategori_id" id="kategori_id" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php
                                $conn = getDBConnection();
                                $kategori = $conn->query("SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori ASC");
                                while ($k = $kategori->fetch_assoc()):
                                ?>
                                    <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
                                <?php endwhile; $conn->close(); ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" class="form-control" name="tanggal" id="tanggal" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" id="status" required>
                                <?php foreach(['aktif','nonaktif','pending'] as $st): ?>
                                    <option value="<?= $st ?>"><?= ucfirst($st) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto</label>
                            <div class="drop-zone" id="dropZone">
                                <span>Drag & Drop atau klik untuk pilih file</span>
                                <input type="file" name="foto" id="foto" class="form-control">
                            </div>
                            <div id="fotoPreview" class="mt-2"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="simpan" id="submitBtn" class="btn btn-primary">Simpan</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>

            <!-- Tabel Posts -->
            <div class="card shadow-sm">
                <div class="card-body p-2">
                    <table id="postsTable" class="table table-striped table-hover table-sm align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th><input type="checkbox" id="checkAll"></th>
                                <th>Judul</th>
                                <th>Slug</th>
                                <th>Nominal</th>
                                <th>Dana Terkumpul</th>
                                <th>Deskripsi</th>
                                <th>Foto</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $posts = getPosts();
                        $conn = getDBConnection();
                        foreach($posts as $row):
                            $postId = $row['id'];
                            $q = $conn->query("SELECT SUM(jumlah) AS total FROM donasi WHERE post_id = $postId");
                            $total = 0;
                            if ($q && $q->num_rows > 0) {
                                $data = $q->fetch_assoc();
                                $total = (float)($data['total'] ?? 0);
                            }
                        ?>
                            <tr>
                                <td><input type="checkbox" class="checkItem" value="<?= $row['id'] ?>"></td>
                                <td><?= htmlspecialchars($row['judul']) ?></td>
                                <td><?= htmlspecialchars($row['slug']) ?></td>
                                <td>Rp <?= number_format($row['nominal'],2,',','.') ?></td>
                                <td>Rp <?= number_format($total,2,',','.') ?></td>
                                <td><?= strlen($row['deskripsi'])>50 ? substr($row['deskripsi'],0,50).'...' : $row['deskripsi'] ?></td>
                                <td><?php if($row['foto']): ?><img src="../../<?= $row['foto'] ?>" style="height:50px;" class="rounded"><?php endif;?></td>
                                <td><?= $row['tanggal'] ?></td>
                                <td><span class="badge <?= $row['status']=='aktif'?'bg-success':($row['status']=='nonaktif'?'bg-secondary':'bg-warning') ?>"><?= ucfirst($row['status']) ?></span></td>
                                <td>
                                    <button class="btn btn-sm btn-warning mb-1" onclick="openModal('edit', <?= $row['id'] ?>)">Edit</button>
                                    <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger mb-1">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; $conn->close(); ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
</main>

<?php include_once __DIR__ . '/partials/footer.php'; ?>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const judulInput = document.getElementById("judul");
    const slugInput = document.getElementById("slug");

    judulInput.addEventListener("input", () => {
        let slug = judulInput.value
            .toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .trim()
            .replace(/\s+/g, '-');
        slugInput.value = slug;
    });
});

function openModal(type, id=null){
    const modalTitle = document.getElementById('postModalLabel');
    const submitBtn = document.getElementById('submitBtn');
    const form = document.getElementById('postForm');
    const fotoPreview = document.getElementById('fotoPreview');
    const fotoInput = document.getElementById('foto');

    fotoPreview.innerHTML = '';
    fotoInput.value = '';

    if(type==='tambah'){
        modalTitle.innerText='Tambah Post';
        submitBtn.name='simpan';
        form.reset();
        document.getElementById('post_id').value='';
        document.getElementById('existing_foto').value='';
    } else if(type==='edit' && id){
        modalTitle.innerText='Edit Post';
        submitBtn.name='update';

        // FIX: memastikan fetch selalu mengenai file posts yang benar
        fetch(window.location.pathname + '?fetch=1&id=' + id)
        .then(res => {
            if (!res.ok) {
                throw new Error('Network response was not ok: ' + res.status + ' ' + res.statusText);
            }
            return res.json();
        })
        .then(data => {
            if (data.error) {
                alert('Error: ' + data.error);
                return;
            }
            document.getElementById('post_id').value = data.id;
            document.getElementById('judul').value = data.judul;
            document.getElementById('slug').value = data.slug;
            document.getElementById('nominal').value = data.nominal;
            document.getElementById('deskripsi').value = data.deskripsi;
            document.getElementById('tanggal').value = data.tanggal;
            document.getElementById('status').value = data.status;
            document.getElementById('kategori_id').value = data.kategori_id;
            document.getElementById('existing_foto').value = data.foto;

            if (data.foto) {
                fotoPreview.innerHTML = '<img src="../../' + data.foto + '" style="height:70px;" class="rounded">';
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            alert('Terjadi kesalahan saat mengambil data: ' + error.message);
        });
    }

    var myModal = new bootstrap.Modal(document.getElementById('postModal'));
    myModal.show();
}
</script>

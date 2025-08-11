<?php
$id = isset($_GET['edit']) ? intval($_GET['edit']) : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email     = mysqli_real_escape_string($koneksi, $_POST['email']);
    $phone     = mysqli_real_escape_string($koneksi, $_POST['phone']);
    $alamat    = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $instagram = mysqli_real_escape_string($koneksi, $_POST['instagram']);
    $facebook  = mysqli_real_escape_string($koneksi, $_POST['facebook']);
    $twitter   = mysqli_real_escape_string($koneksi, $_POST['twitter']);
    $linkedin  = mysqli_real_escape_string($koneksi, $_POST['linkedin']);
    $now       = date("Y-m-d H:i:s");

    // Logo handling
    $logo_name = '';
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['logo']['tmp_name'];
        $filename = time() . '_' . basename($_FILES['logo']['name']);
        $target_dir = "uploads/logos/"; // buat folder ini jika belum ada
        if (!is_dir($target_dir)) mkdir($target_dir, 0755, true);

        $logo_path = $target_dir . $filename;
        if (move_uploaded_file($tmp_name, $logo_path)) {
            $logo_name = $logo_path;
        }
    }

    if ($id > 0) {
        // Update
        $set_logo = $logo_name ? ", logo = '$logo_name'" : "";
        $query = "UPDATE settings SET 
                    email = '$email',
                    phone = '$phone',
                    alamat = '$alamat',
                    instagram = '$instagram',
                    facebook = '$facebook',
                    twitter = '$twitter',
                    linkedin = '$linkedin',
                    updated_at = '$now'
                    $set_logo
                  WHERE id = $id";

        $result = mysqli_query($koneksi, $query);
        if ($result) {
            header("Location: ?page=setting&update=berhasil");
            exit();
        } else {
            echo "Error update: " . mysqli_error($koneksi);
        }
    } else {
        // Insert
        $query = "INSERT INTO settings 
                    (email, phone, alamat, logo, instagram, facebook, twitter, linkedin, created_at, updated_at)
                  VALUES 
                    ('$email', '$phone', '$alamat', '$logo_name', '$instagram', '$facebook', '$twitter', '$linkedin', '$now', '$now')";

        $result = mysqli_query($koneksi, $query);
        if ($result) {
            header("Location: ?page=setting&tambah=berhasil");
            exit();
        } else {
            echo "Error insert: " . mysqli_error($koneksi);
        }
    }
}

// Ambil data untuk form edit
if ($id > 0) {
    $query = mysqli_query($koneksi, "SELECT * FROM settings WHERE id = $id");
    $rowEdit = mysqli_fetch_assoc($query);
}
?>

<div class="pagetitle">
    <h1>Setting</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item">Pages</li>
            <li class="breadcrumb-item active">Blank</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<form action="" method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" class="form-control" id="email" required>
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label">Nomor Telepon</label>
        <input type="text" name="phone" class="form-control" id="phone" required>
    </div>

    <div class="mb-3">
        <label for="alamat" class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" id="alamat" rows="3" required></textarea>
    </div>

    <div class="mb-3">
        <label for="logo" class="form-label">Logo (upload file)</label>
        <input type="file" name="logo" class="form-control" id="logo" accept="image/*">
    </div>

    <div class="mb-3">
        <label for="instagram" class="form-label">Instagram</label>
        <input type="url" name="instagram" class="form-control" id="instagram" placeholder="https://instagram.com/...">
    </div>

    <div class="mb-3">
        <label for="facebook" class="form-label">Facebook</label>
        <input type="url" name="facebook" class="form-control" id="facebook" placeholder="https://facebook.com/...">
    </div>

    <div class="mb-3">
        <label for="twitter" class="form-label">Twitter</label>
        <input type="url" name="twitter" class="form-control" id="twitter" placeholder="https://twitter.com/...">
    </div>

    <div class="mb-3">
        <label for="linkedin" class="form-label">LinkedIn</label>
        <input type="url" name="linkedin" class="form-control" id="linkedin" placeholder="https://linkedin.com/...">
    </div>

    <!-- ID biasanya auto increment di DB, tapi bisa ditampilkan jika diperlukan -->
    <div class="mb-3">
        <label for="id" class="form-label">ID</label>
        <input type="text" name="id" class="form-control" id="id" readonly value="[AUTO GENERATED]">
    </div>

    <!-- created_at dan updated_at biasanya otomatis, tapi bisa ditampilkan -->
    <div class="mb-3">
        <label class="form-label">Created At</label>
        <input type="text" class="form-control" readonly value="<?php echo date('Y-m-d H:i:s'); ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Updated At</label>
        <input type="text" class="form-control" readonly value="<?php echo date('Y-m-d H:i:s'); ?>">
    </div>

    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        <button type="reset" class="btn btn-secondary">Reset</button>
    </div>
</form>
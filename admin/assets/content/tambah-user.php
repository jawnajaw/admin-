<?php
// Asumsi $koneksi sudah ada



$id = isset($_GET['edit']) ? intval($_GET['edit']) : 0;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sesuaikan dengan name input di form
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    if ($id > 0) {
        // Update user
        $update = mysqli_query($koneksi, "UPDATE user SET username='$username', email='$email', password='$password_hash' WHERE id=$id");
        if ($update) {
            header("Location: ?page=user&ubah=berhasil");
            exit();
        } else {
            echo "Error update: " . mysqli_error($koneksi);
        }
    } else {
        // Insert user baru
        $insert = mysqli_query($koneksi, "INSERT INTO user (username, email, password) VALUES ('$username', '$email', '$password_hash')");
        if ($insert) {
            header("Location: ?page=user&tambah=berhasil");
            exit();
        } else {
            echo "Error insert: " . mysqli_error($koneksi);
        }
    }
}


// Jika edit, ambil data user
if ($id > 0) {
    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE id=$id LIMIT 1");
    $rowEdit = mysqli_fetch_assoc($query);
    $title = "Edit User";
} else {
    $title = "Tambah User";
    $rowEdit = null;
}
//hapus data user 

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']); // sanitize ID
    $delete = mysqli_query($koneksi, "DELETE FROM user WHERE id = $id");

    if ($delete) {
        header("Location: ?page=user&delete=berhasil");
        exit();
    } else {
        echo "Gagal menghapus user: " . mysqli_error($koneksi);
    }
}

// Ambil semua user
$query = mysqli_query($koneksi, "SELECT * FROM user ORDER BY id DESC");
$rows = mysqli_fetch_all($query, MYSQLI_ASSOC);
?>


<div class="pagetitle">
    <h1><?php echo $title ?></h1>
    <h1>Tambah User</h1>
</div><!-- End Page Title -->

<section class="section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Form Tambah User</h5>
                        <h1><?php echo $title ?></h1>
                        <form action="" method="post">
                            <div class="mb-3">
                                <label for="username" class="form-label">Nama Lengkap</label>
                                <input type="text" name="username" class="form-control" id="username" placeholder="Masukkan nama lengkap" required value="<?php echo $rowEdit['username'] ?? '' ?>">
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Alamat Email</label>
                                <input type="email" name="email" class="form-control" id="email" placeholder="Masukkan email" required value="<?php echo $rowEdit['email'] ?? '' ?>">
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Kata Sandi</label>
                                <input type="password" name="password" class="form-control" id="password" placeholder="Masukkan password">
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                                <button type="reset" class="btn btn-secondary">Reset</button>
                            </div>
                        </form>


                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
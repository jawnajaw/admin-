<?php
$query = mysqli_query($koneksi, "SELECT * FROM user ORDER BY id DESC");
$rows = mysqli_fetch_all($query, MYSQLI_ASSOC);
?>

<div class="pagetitle">
  <h1>Data User</h1>

</div><!-- End Page Title -->

<section class="section py-5">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h5 class="card-title mb-4">Data User</h5>

            <div class="table-responsive mb-3" align="right">
              <a href="?page=tambah-user" class="btn btn-primary mb-3">Tambah</a>

              <table class="table table-hover table-striped align-middle text-center">
                <thead class="table-dark">
                  <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Email</th>
                    <th scope="col">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($rows as $key => $row): ?>
                    <tr>
                      <td><?php echo $key + 1; ?></td>
                      <!-- Pastikan nama kolomnya sesuai di DB, misal "name" bukan "username" -->
                      <td><?php echo htmlspecialchars($row['username']); ?></td>
                      <td><?php echo htmlspecialchars($row['email']); ?></td>
                      <td>
                        <a href="?page=tambah-user&edit=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                        <a href="?page=tambah-user&delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin hapus user ini?')">Hapus</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>

            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>
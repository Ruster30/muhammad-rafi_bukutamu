
       <h1>Edit Buku Tamu</h1>
       <?php
       require 'koneksi.php';
       if(isset($_GET['id'])){
           $id = $_GET['id'];
           $query = "SELECT * FROM tamu WHERE id=$id";
           $result = $koneksi->query($query);
           $data = mysqli_fetch_assoc($result);
       } else {
           echo "ID not provided.";
           exit();
       }
       ?>
       <form action="proses.php" method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $data['nama']; ?>">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo $data['email']; ?>">
            </div>
            <div class="mb-3">
                <label for="komentar" class="form-label">Komentar</label>
                <textarea class="form-control" id="komentar" rows="3" name="komentar"><?php echo $data['komentar']; ?></textarea>
            </div>
            <div>
                <input type="submit" name="submit" class="btn btn-primary">
            </div>
        </form>


<h1>List Data Tamu</h1>
       <a class="btn btn-primary" href="index.php?page=create">Tambah data</a>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Email</th>
                    <th scope="col">Komentar</th>
                    <th scope="col">Waktu</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                require 'koneksi.php';
                $tampil = $koneksi->query("SELECT * FROM tamu");
                $no=1;
                //Looping data tamu
                while($data = mysqli_fetch_assoc($tampil)){
                ?>
                    <tr>
                        <td> <?= $no++ ?> </td>
                        <td> <?= $data['nama'] ?> </td>
                        <td> <?= $data['email'] ?> </td>
                        <td> <?= $data['komentar'] ?> </td>
                        <td> <?= $data['date_created'] ?> </td>
                        <td>
                            <a href="index.php?id=<?= $data['id'] ?>&page=edit" class="btn btn-warning btn-sm">Edit</a>
                            <form action="proses.php" method="post" style="display:inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $data['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this record?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
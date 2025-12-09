<?php
    include 'header.php';
?>

<div class="container">
    <br><br><br>
    <div class="col-md-5 col-md-offset-3">
        <div class="panel">
            <div class="panel-heading">
                <h4>Ubah Password</h4>
            </div>
            <div class="panel-body">
                <?php
                include "../koneksi.php";
                $data = mysqli_query($koneksi, "select password from admin limit 1");
                while ($d=mysqli_fetch_array($data))
                    {
                ?>
                <form method="POST" action="password_update.php">
                    <div class="form-group">
                        <label>Ubah Password</label>
                        <input type="password" name="password"  placeholder="Masukkan Password .." class="form-control">
                    </div>
                    <br>
                    <input type="submit" class="btn btn-primary" value="Ubah Password">
                </form>
                <?php
                    }
                ?>
            </div>
        </div>
    </div>    
</div>
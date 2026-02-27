<?php
include "service/database.php";
session_start();

if (!isset($_SESSION["is_login"])) {
    header('Location:login.php');
    exit;
}

if (isset($_POST["logout"])) {
    session_unset();
    session_destroy();
    header('Location:index.php');
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Page</title>
    <link rel="stylesheet" href="layout/style.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <?php include "layout/header.html" ?>

    <div class="max-auto">
        <!--EDIT PRESENSI MEMBER-->
        <div class="card">
            <div class="card-header">
                Edit Presensi Member
            </div>
            <div class="card-body">
                <?php 
                if(!empty($error)){
                ?>
                    <div class="alert alert-danger" role="alert">
                    <?php echo $error;?>
                    </div>
                <?php
                }

                ?>
                <?php 
                if(!empty($sukses)){
                    ?>
                    <div class="alert alert-success" role="alert">
                    <?php echo $sukses;?>
                    </div>
                <?php
                }
                ?>

                <form action="" method="POST">
                    <div class="mb-3 row">
                        <label for="username" class="col-sm-2 col-form-label">Username</label>
                        <div class="col-sm-10">
                            <select class="form-control" id="username" name="username" required>
                                <option value="">-- Pilih Username --</option>
                                <?php foreach($member_list as $member): ?>
                                    <option value="<?php echo $member; ?>" <?php if($username == $member) echo "selected"; ?>>
                                        <?php echo $member; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="tanggal" class="col-sm-2 col-form-label">Tanggal</label>
                        <div class="col-sm-10">
                            <input type="date" class="form-control" id="tanggal" name="tanggal"
                                value="<?php echo $tanggal; ?>" required>
                        </div>
                    </div>
                     <div class="mb-3 row">
                        <label for="presensi" class="col-sm-2 col-form-label">Presensi</label>
                        <div class="col-sm-10">
                            <select class="form-control" id="presensi" name="presensi" required>
                                <option value="">-- Pilih Kehadiran --</option>
                                <option value="Hadir" <?php if($presensi=="Hadir") echo"selected"?>>Hadir</option>
                                <option value="Sakit" <?php if($presensi=="Sakit") echo"selected"?>>Sakit</option>
                                <option value="Izin" <?php if($presensi=="Izin") echo"selected"?>>Izin</option>
                                <option value="Alfa" <?php if($presensi=="Alfa") echo"selected"?>>Tidak Hadir</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-sm-10 offset-sm-2">
                            <input type="submit" name="simpan" value="Simpan Data" class="btn btn-primary" />
                            <button type="reset" class="btn btn-secondary">Reset</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!--PRESENSI DATA-->
        <div class="card">
            <div class="card-header text-white bg-secondary">
                Presensi
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Username</th>
                            <th scope="col">Presensi</th>
                            <th scope="col">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql2 = "SELECT * FROM absen ORDER BY id DESC";
                        $q2 = mysqli_query($db, $sql2);
                        $no = 1;
                        while ($r2 = mysqli_fetch_array($q2)) {
                            $id = $r2['id'];
                            $username = $r2['username'];
                            $presensi = $r2['presensi'];
                            $tanggal = $r2['tanggal'];
                        ?>
                            <tr>
                                <td scope="row"><?php echo $no++; ?></td>
                                <td scope="row"><?php echo $username; ?></td>
                                <td scope="row"><?php echo $presensi; ?></td>
                                <td scope="row"><?php echo $tanggal; ?></td>
                                <td scope="row">
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php include "layout/footer.html" ?>
</body>

</html>
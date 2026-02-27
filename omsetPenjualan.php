<?php
session_start();

// memastikan user sudah login
if(!isset($_SESSION["is_login"])){
    header('Location:login.php');
    exit;
}

include "service/database.php";

// --- LOGIKA CRUD ---

// 1. CREATE (Tambah Data)
if(isset($_POST['create'])){
    // Ambil username dari session (karena tabel selling punya relasi ke tabel member)
    $username = $_SESSION['username']; 
    
    $tanggal = $_POST['tanggal'];
    $cireng_isi = (int)$_POST['cireng_isi'];
    $dimsum = (int)$_POST['dimsum'];
    $dimsum_mentai = (int)$_POST['dimsum_mentai'];
    $wonton = (int)$_POST['wonton'];
    $gula_aren = (int)$_POST['kopi_gula_aren']; 
    $markisa_sp = (int)$_POST['markisa_sprite'];

    // Query INSERT harus menyertakan username agar ngga kena error Foreign Key
    $sql = "INSERT INTO selling (username, tanggal, cireng_isi, dimsum, dimsum_mentai, wonton, gula_aren, markisa_sp)
            VALUES ('$username', '$tanggal', $cireng_isi, $dimsum, $dimsum_mentai, $wonton, $gula_aren, $markisa_sp)";
    
    if($db->query($sql) === TRUE){
        echo "<script>alert('Data berhasil ditambahkan!'); window.location.href='omsetPenjualan.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error: " . $db->error . "');</script>";
    }
}

// 2. DELETE (Hapus Data)
if(isset($_POST['delete'])){
    $tanggal = $_POST['tanggal_delete'];
    // Hapus berdasarkan tanggal 
    $sql = "DELETE FROM selling WHERE tanggal='$tanggal'";
    if($db->query($sql) === TRUE){
        header("Location: omsetPenjualan.php");
        exit;
    } else {
        echo "Error: " . $db->error;
    }
}

// 3. READ (Ambil Data)
$query = "SELECT * FROM selling ORDER BY tanggal DESC";
$result = $db->query($query);
$selling_data = array();
if($result && $result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $selling_data[] = $row;
    }
}

if(isset($_POST["logout"])){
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
    <title>Omset Penjualan</title>
    <link rel="stylesheet" href="layout/style.css"/>
    <style>
        .data-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .data-table th, .data-table td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        .data-table th { background-color: #f4f4f4; }
        .btn-delete { color: white; background: #ff4d4d; border: none; padding: 5px 10px; cursor: pointer; border-radius: 3px; }
    </style>
</head>
<body>

    <?php include "layout/header.html"?>

    <div class="content">
        <h2>Data Penjualan - Halo, <?= $_SESSION['username'] ?></h2>

        <div class="form-container">
            <h3>Tambah Data Penjualan</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Tanggal:</label>
                    <input type="date" name="tanggal" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Cireng Isi:</label>
                        <input type="number" name="cireng_isi" value="0" min="0">
                    </div>
                    <div class="form-group">
                        <label>Dimsum Siomay:</label>
                        <input type="number" name="dimsum" value="0" min="0">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Dimsum Mentai:</label>
                        <input type="number" name="dimsum_mentai" value="0" min="0">
                    </div>
                    <div class="form-group">
                        <label>Wonton:</label>
                        <input type="number" name="wonton" value="0" min="0">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Kopi Gula Aren:</label>
                        <input type="number" name="kopi_gula_aren" value="0" min="0">
                    </div>
                    <div class="form-group">
                        <label>Markisa Sprite:</label>
                        <input type="number" name="markisa_sprite" value="0" min="0">
                    </div>
                </div>
                <button type="submit" name="create" class="btn-submit">Simpan Data</button>
                <button type="button" class="btn-submit" onclick="window.open('cetak.php', '_blank')">Cetak Omset</button>
            </form>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Admin</th>
                    <th>Tanggal</th>
                    <th>Cireng</th>
                    <th>Dimsum</th>
                    <th>Mentai</th>
                    <th>Wonton</th>
                    <th>Aren</th>
                    <th>Markisa</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($selling_data)): ?>
                    <?php foreach($selling_data as $data): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($data['username']); ?></strong></td>
                            <td><?php echo htmlspecialchars($data['tanggal']); ?></td>
                            <td><?php echo htmlspecialchars($data['cireng_isi']); ?></td>
                            <td><?php echo htmlspecialchars($data['dimsum']); ?></td>
                            <td><?php echo htmlspecialchars($data['dimsum_mentai']); ?></td>
                            <td><?php echo htmlspecialchars($data['wonton']); ?></td>
                            <td><?php echo htmlspecialchars($data['gula_aren']); ?></td>
                            <td><?php echo htmlspecialchars($data['markisa_sp']); ?></td>
                            <td>
                                <form method="POST" onsubmit="return confirm('Hapus data tanggal <?=$data['tanggal']?>?')">
                                    <input type="hidden" name="tanggal_delete" value="<?php echo $data['tanggal']; ?>">
                                    <button type="submit" name="delete" class="btn-delete">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9">Belum ada data penjualan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php include "layout/footer.html"?>

</body>
</html>
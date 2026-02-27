<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

//mengonfig database
$host = "sql113.byethost33.com"; 
$user = "b33_41017010"; 
$pass = "tulalit123"; 
$db_name = "b33_41017010_sems_db"; 

$db = mysqli_connect($host, $user, $pass, $db_name);

// Cek Koneksi
if(!$db){
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

//Menginisialisasi variabel
$username = "";
$tanggal = "";
$presensi = "";
$error = "";
$sukses = "";

// ambil data member
$result_member = $db->query("SELECT username FROM member");
$member_list = array();
if($result_member && $result_member->num_rows > 0){
    while($row = $result_member->fetch_assoc()){
        $member_list[] = $row['username'];
    }
}

// simpan data
if(isset($_POST['simpan'])){
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $tanggal = isset($_POST['tanggal']) ? trim($_POST['tanggal']) : '';
    $presensi = isset($_POST['presensi']) ? trim($_POST['presensi']) : '';

    if(empty($username) || empty($tanggal) || empty($presensi)){
        $error = "Semua field harus diisi!";
    } else {
        // Mencegah SQL Injection
        $username = $db->real_escape_string($username);
        $presensi = $db->real_escape_string($presensi);
        $tanggal = $db->real_escape_string($tanggal);
        
        // ntuk mengecek apa username ada oada tabel member
        $check_user = $db->query("SELECT username FROM member WHERE username = '$username'");
        
        if($check_user && $check_user->num_rows > 0){
            // mencek apakah tanggal ada di table selling
            $check_tanggal = $db->query("SELECT tanggal FROM selling WHERE tanggal = '$tanggal'");
	      if($check_tanggal && $check_tanggal->num_rows > 0){
                // untuk mengecek absen untuk username dan tanggal yang sama
                $check_absen = $db->query("SELECT id FROM absen WHERE username = '$username' AND tanggal = '$tanggal'");
                
                if($check_absen && $check_absen->num_rows > 0){
                    $error = "Data presensi untuk username '$username' pada tanggal ini sudah ada!";
                } else {
                    $sql = "INSERT INTO absen (username, presensi, tanggal) VALUES ('$username', '$presensi', '$tanggal')";

                    if($db->query($sql) === TRUE){
                        $sukses = "Data presensi berhasil ditambahkan.";
                        // Reset form setelah sukses
                        $username = "";
                        $tanggal = "";
                        $presensi = "";
                    } else {
                        $error = "Gagal simpan: " . $db->error;
                    }
                }
            } else {
                $error = "Tanggal '$tanggal' belum di-setup di tabel penjualan.";
            }
        } else {
            $error = "Username '$username' tidak terdaftar!";
        }
    }
}
?>
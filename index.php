
<?php
session_start();

$jenis = $_GET['jenis'] ?? 'session';

// Default values
$nama = '';
$telefon = '';
$email = '';
$jawatan = '';
$kelayakan = '';

// SESSION
if ($jenis == "session") {

    if (isset($_SESSION['permohonan'])) {

        $data = $_SESSION['permohonan'];

        $nama = $data['nama'] ?? '';
        $telefon = $data['telefon'] ?? '';
        $email = $data['email'] ?? '';
        $jawatan = $data['jawatan'] ?? '';
        $kelayakan = $data['kelayakan'] ?? '';
    }
}

// COOKIES
elseif ($jenis == "cookies") {

    $nama = $_COOKIE['nama'] ?? '';
    $telefon = $_COOKIE['telefon'] ?? '';
    $email = $_COOKIE['email'] ?? '';
    $jawatan = $_COOKIE['jawatan'] ?? '';
    $kelayakan = $_COOKIE['kelayakan'] ?? '';
}

// MYSQL
elseif ($jenis == "mysql") {

    $conn = new mysqli("localhost", "root", "", "borang_kerja");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT * FROM permohonan ORDER BY id DESC LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {

        $data = $result->fetch_assoc();

        $nama = $data['nama'] ?? '';
        $telefon = $data['telefon'] ?? '';
        $email = $data['email'] ?? '';
        $jawatan = $data['jawatan'] ?? '';
        $kelayakan = $data['kelayakan'] ?? '';
    }

    $conn->close();
}

require 'borang.view.php';
?>

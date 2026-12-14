
<?php
session_start();

$error = $_SESSION['error'] ?? [];
unset($_SESSION['error']);

$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);

$jenis = $_GET['jenis'] ?? 'session';

$nama = '';
$telefon = '';
$email = '';
$jawatan = '';
$kelayakan = '';

if ($jenis == "session") {

    if (isset($_SESSION['permohonan'])) {

        $nama = $_SESSION['permohonan']['nama'] ?? '';
        $telefon = $_SESSION['permohonan']['telefon'] ?? '';
        $email = $_SESSION['permohonan']['email'] ?? '';
        $jawatan = $_SESSION['permohonan']['jawatan'] ?? '';
        $kelayakan = $_SESSION['permohonan']['kelayakan'] ?? '';
    }
}

elseif ($jenis == "cookies") {

    $nama = $_COOKIE['nama'] ?? '';
    $telefon = $_COOKIE['telefon'] ?? '';
    $email = $_COOKIE['email'] ?? '';
    $jawatan = $_COOKIE['jawatan'] ?? '';
    $kelayakan = $_COOKIE['kelayakan'] ?? '';
}

elseif ($jenis == "mysql") {

    $conn = new mysqli(
        "localhost",
        "root",
        "",
        "borang_kerja"
    );

    if (!$conn->connect_error) {

        $result = $conn->query(
            "SELECT * FROM permohonan
             ORDER BY id DESC
             LIMIT 1"
        );

        if ($result && $result->num_rows > 0) {

            $row = $result->fetch_assoc();

            $nama = $row['nama'];
            $telefon = $row['telefon'];
            $email = $row['email'];
            $jawatan = $row['jawatan'];
            $kelayakan = $row['kelayakan'];
        }

        $conn->close();
    }
}

// Hantar data kepada borang.view.php melalui JavaScript
// Paparkan interface
ob_start();
require 'borang.view.php';
$html = ob_get_clean();

// Replace HTML placeholders with PHP values
$data = [
    '{{NAMA}}' => htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'),
    '{{TELEFON}}' => htmlspecialchars($telefon, ENT_QUOTES, 'UTF-8'),
    '{{EMAIL}}' => htmlspecialchars($email, ENT_QUOTES, 'UTF-8'),
    '{{JAWATAN}}' => htmlspecialchars($jawatan, ENT_QUOTES, 'UTF-8'),
    '{{SPM}}' => $kelayakan == 'SPM' ? 'selected' : '',
    '{{DIPLOMA}}' => $kelayakan == 'Diploma' ? 'selected' : '',
    '{{IJAZAH}}' => $kelayakan == 'Ijazah' ? 'selected' : '',
    '{{SUCCESS_CLASS}}' => $success == '' ? 'd-none' : '',
    '{{SUCCESS}}' => htmlspecialchars($success, ENT_QUOTES, 'UTF-8'),
    '{{ERROR_NAMA}}' => htmlspecialchars($error['nama'] ?? '', ENT_QUOTES, 'UTF-8'),
    '{{ERROR_TELEFON}}' => htmlspecialchars($error['telefon'] ?? '', ENT_QUOTES, 'UTF-8'),
    '{{ERROR_EMAIL}}' => htmlspecialchars($error['email'] ?? '', ENT_QUOTES, 'UTF-8'),
    '{{ERROR_JAWATAN}}' => htmlspecialchars($error['jawatan'] ?? '', ENT_QUOTES, 'UTF-8'),
    '{{ERROR_KELAYAKAN}}' => htmlspecialchars($error['kelayakan'] ?? '', ENT_QUOTES, 'UTF-8')
];

echo str_replace(array_keys($data), array_values($data), $html);    
?>

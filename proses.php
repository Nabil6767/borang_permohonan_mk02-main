
<?php
session_start();

// =====================================
// LOAD DATA UNTUK PAPARAN
// =====================================

if (isset($_GET['action']) && $_GET['action'] == 'load') {

    header('Content-Type: application/json');

    $jenis = $_GET['jenis'] ?? 'session';

    $data = [
        'nama' => '',
        'telefon' => '',
        'email' => '',
        'jawatan' => '',
        'kelayakan' => ''
    ];

    $error = $_SESSION['error'] ?? [];
    $success = $_SESSION['success'] ?? '';

    // Ambil semula input jika validation gagal
    $old = $_SESSION['old'] ?? [];

    unset($_SESSION['error']);
    unset($_SESSION['success']);
    unset($_SESSION['old']);

    if (!empty($old)) {
        $data = array_merge($data, $old);
    }

    // SESSION
    if ($jenis == 'session') {

        if (isset($_SESSION['permohonan'])) {
            $data = $_SESSION['permohonan'];
        }

    }

    // COOKIES
    elseif ($jenis == 'cookies') {

        foreach ($data as $key => $value) {
            $data[$key] = $_COOKIE[$key] ?? '';
        }

    }

    // MYSQL
    elseif ($jenis == 'mysql') {

        $conn = new mysqli(
            "localhost",
            "root",
            "",
            "borang_kerja"
        );

        if (!$conn->connect_error) {

            $result = $conn->query(
                "SELECT * FROM permohonan
                 ORDER BY id ASC
                 LIMIT 1"
            );

            if ($result && $result->num_rows > 0) {

                $row = $result->fetch_assoc();

                $data = [
                    'nama' => $row['nama'],
                    'telefon' => $row['telefon'],
                    'email' => $row['email'],
                    'jawatan' => $row['jawatan'],
                    'kelayakan' => $row['kelayakan']
                ];
            }

            $conn->close();

        } else {
            $error['database'] = 'Database tidak dapat disambungkan.';
        }
    }

    echo json_encode([
        'data' => $data,
        'error' => $error,
        'success' => $success
    ]);

    exit();
}


// =====================================
// TERIMA DATA BORANG
// =====================================

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama = trim($_POST['nama'] ?? '');
    $telefon = trim($_POST['telefon'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $jawatan = trim($_POST['jawatan'] ?? '');
    $kelayakan = trim($_POST['kelayakan'] ?? '');

    $error = [];

    // VALIDATION

    if (empty($nama)) {
        $error['nama'] = '*Sila masukkan nama.';
    }

    if (empty($telefon)) {
        $error['telefon'] = '*Sila masukkan nombor telefon.';
    }

    if (empty($email)) {
        $error['email'] = '*Sila masukkan email.';
    }

    if (empty($jawatan)) {
        $error['jawatan'] = '*Sila masukkan jawatan.';
    }

    if (empty($kelayakan)) {
        $error['kelayakan'] = '*Sila pilih kelayakan akademik.';
    }

    // JIKA VALIDATION GAGAL

    if (!empty($error)) {

        $_SESSION['error'] = $error;

        $_SESSION['old'] = [
            'nama' => $nama,
            'telefon' => $telefon,
            'email' => $email,
            'jawatan' => $jawatan,
            'kelayakan' => $kelayakan
        ];

        header("Location: index.php?jenis=session");
        exit();
    }

    // SIMPAN DATA

    $data = [
        'nama' => $nama,
        'telefon' => $telefon,
        'email' => $email,
        'jawatan' => $jawatan,
        'kelayakan' => $kelayakan
    ];

    // SESSION

    $_SESSION['permohonan'] = $data;

    // COOKIES - 5 MINIT

    $expiration = time() + (5 * 60);

    foreach ($data as $key => $value) {
        setcookie($key, $value, $expiration, "/");
    }

    // MYSQL

    $conn = new mysqli(
        "localhost",
        "root",
        "",
        "borang_kerja"
    );

    if (!$conn->connect_error) {

        // Semak sama ada rekod sudah wujud

        $result = $conn->query(
            "SELECT id FROM permohonan
             ORDER BY id ASC
             LIMIT 1"
        );

        if ($result && $result->num_rows > 0) {

            // UPDATE rekod sedia ada

            $row = $result->fetch_assoc();
            $id = $row['id'];

            $stmt = $conn->prepare(
                "UPDATE permohonan
                 SET nama = ?,
                     telefon = ?,
                     email = ?,
                     jawatan = ?,
                     kelayakan = ?
                 WHERE id = ?"
            );

            $stmt->bind_param(
                "sssssi",
                $nama,
                $telefon,
                $email,
                $jawatan,
                $kelayakan,
                $id
            );

        } else {

            // INSERT jika belum ada rekod

            $stmt = $conn->prepare(
                "INSERT INTO permohonan
                (nama, telefon, email, jawatan, kelayakan)
                VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssss",
                $nama,
                $telefon,
                $email,
                $jawatan,
                $kelayakan
            );
        }

        if (!$stmt->execute()) {
            $_SESSION['success'] = '';
            $_SESSION['error']['database'] =
                'Gagal menyimpan data MySQL.';

            $stmt->close();
            $conn->close();

            header("Location: index.php");
            exit();
        }

        $stmt->close();
        $conn->close();

    } else {

        $_SESSION['error']['database'] =
            'Database tidak dapat disambungkan.';

        header("Location: index.php");
        exit();
    }

    $_SESSION['success'] =
        "Permohonan berjaya dihantar.";

    header("Location: index.php?jenis=session");
    exit();
}

?>

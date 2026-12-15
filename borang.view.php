
<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Borang Permohonan Kerja</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <!-- Butang Session, Cookies dan MySQL -->
    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="index.php?jenis=session"
           class="btn btn-primary">
            SESSION
        </a>

        <a href="index.php?jenis=cookies"
           class="btn btn-success">
            COOKIES
        </a>

        <a href="index.php?jenis=mysql"
           class="btn btn-warning">
            MYSQL
        </a>

    </div>

    <!-- Borang -->
    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Borang Permohonan Kerja</h4>
        </div>

        <div class="card-body">

            <form action="proses.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">
                        Nama Penuh <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="nama"
                           class="form-control"
                           value="<?= htmlspecialchars($nama ?? '') ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Nombor Telefon <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="telefon"
                           class="form-control"
                           value="<?= htmlspecialchars($telefon ?? '') ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Email <span class="text-danger">*</span>
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="<?= htmlspecialchars($email ?? '') ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Jawatan Dipohon <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="jawatan"
                           class="form-control"
                           value="<?= htmlspecialchars($jawatan ?? '') ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Kelayakan Akademik <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="kelayakan"
                           class="form-control"
                           value="<?= htmlspecialchars($kelayakan ?? '') ?>"
                           required>
                </div>

                <button type="submit"
                        name="hantar"
                        class="btn btn-primary">
                    Hantar Permohonan
                </button>

            </form>

        </div>
    </div>

</div>

</body>
</html>

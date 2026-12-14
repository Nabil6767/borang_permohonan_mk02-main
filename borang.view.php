
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Kerja</title>

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body>

<div class="container mt-5">

    <div class="text-end mb-3">
        <a href="index.php?jenis=session">[Session]</a>
        <a href="index.php?jenis=cookies">[Cookies]</a>
        <a href="index.php?jenis=mysql">[MySQL]</a>
    </div>

    <h2 class="mb-4">Borang Permohonan Kerja</h2>

    <div id="success" class="alert alert-success d-none"></div>

    <div id="databaseError" class="alert alert-danger d-none"></div>

    <form action="proses.php" method="POST">

        <div class="mb-3">
            <label>Nama</label>

            <input type="text"
                   name="nama"
                   id="nama"
                   class="form-control">

            <small class="text-danger" id="errorNama"></small>
        </div>

        <div class="mb-3">
            <label>No Telefon</label>

            <input type="text"
                   name="telefon"
                   id="telefon"
                   class="form-control">

            <small class="text-danger" id="errorTelefon"></small>
        </div>

        <div class="mb-3">
            <label>Email</label>

            <input type="email"
                   name="email"
                   id="email"
                   class="form-control">

            <small class="text-danger" id="errorEmail"></small>
        </div>

        <div class="mb-3">
            <label>Jawatan Yang Dimohon</label>

            <input type="text"
                   name="jawatan"
                   id="jawatan"
                   class="form-control">

            <small class="text-danger" id="errorJawatan"></small>
        </div>

        <div class="mb-3">
            <label>Kelayakan Akademik</label>

            <select name="kelayakan"
                    id="kelayakan"
                    class="form-select">

                <option value="">Pilih</option>
                <option value="SPM">SPM</option>
                <option value="Diploma">Diploma</option>
                <option value="Ijazah">Ijazah</option>

            </select>

            <small class="text-danger" id="errorKelayakan"></small>
        </div>

        <button type="submit"
        class="btn btn-primary w-100">
            Hantar Permohonan
        </button>

    </form>

    <hr>

    <p><b>Session:</b> Data hilang selepas tutup browser.</p>
    <p><b>Cookies:</b> Data hilang selepas 5 minit.</p>
    <p><b>MySQL:</b> Data kekal dalam database.</p>

</div>

<script>

const params = new URLSearchParams(window.location.search);

const jenis = params.get('jenis') || 'session';

fetch('proses.php?action=load&jenis=' + encodeURIComponent(jenis))
.then(response => response.json())
.then(result => {

    const data = result.data;
    const error = result.error;

    // Paparkan data dalam input

    document.getElementById('nama').value = data.nama || '';
    document.getElementById('telefon').value = data.telefon || '';
    document.getElementById('email').value = data.email || '';
    document.getElementById('jawatan').value = data.jawatan || '';
    document.getElementById('kelayakan').value = data.kelayakan || '';

    // Paparkan mesej error

    document.getElementById('errorNama').textContent = error.nama || '';
    document.getElementById('errorTelefon').textContent = error.telefon || '';
    document.getElementById('errorEmail').textContent = error.email || '';
    document.getElementById('errorJawatan').textContent = error.jawatan || '';
    document.getElementById('errorKelayakan').textContent = error.kelayakan || '';

    // Paparkan mesej database error

    if (error.database) {
        const databaseError = document.getElementById('databaseError');
        databaseError.textContent = error.database;
        databaseError.classList.remove('d-none');
    }

    // Paparkan mesej berjaya

    if (result.success) {
        const success = document.getElementById('success');
        success.textContent = result.success;
        success.classList.remove('d-none');
    }

})
.catch(error => {
    console.error('Error:', error);
});

</script>

</body>
</html>

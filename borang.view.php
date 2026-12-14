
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

    <div class="alert alert-success {{SUCCESS_CLASS}}">
    {{SUCCESS}}
</div>

    <div id="databaseError" class="alert alert-danger d-none"></div>

    <form action="proses.php" method="POST">

        <div class="mb-3">
            <label>Nama</label>

            <input type="text"
                   name="nama"
                   id="nama"
                   class="form-control">

            <small class="text-danger">{{ERROR_NAMA}}</small>
        </div>

        <div class="mb-3">
            <label>No Telefon</label>

            <input type="text"
                   name="telefon"
                   id="telefon"
                   class="form-control">

           <small class="text-danger">{{ERROR_TELEFON}}</small>>
        </div>

        <div class="mb-3">
            <label>Email</label>

            <input type="email"
                   name="email"
                   id="email"
                   class="form-control">

            <small class="text-danger" id="errorEmail">{{ERROR_EMAIL}}</small>
        </div>

        <div class="mb-3">
            <label>Jawatan Yang Dimohon</label>

            <input type="text"
                   name="jawatan"
                   id="jawatan"
                   class="form-control">

            <small class="text-danger" id="errorJawatan">{{ERROR_JAWATAN}}</small>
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

            <small class="text-danger" id="errorKelayakan">{{ERROR_KELAYAKAN}}</small>
        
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



</body>
</html>

<?php
$errors = [];
$data = [
    "nama" => "",
    "email" => "",
    "telepon" => "",
    "alamat" => "",
    "jk" => "",
    "tgl_lahir" => "",
    "pekerjaan" => ""
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil data
    foreach ($data as $key => $val) {
        $data[$key] = trim($_POST[$key] ?? '');
    }

    // VALIDASI

    // Nama
    if (empty($data["nama"]) || strlen($data["nama"]) < 3) {
        $errors["nama"] = "Nama minimal 3 karakter";
    }

    // Email
    if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Email tidak valid";
    }

    // Telepon (08xxxxxxxxxx)
    if (!preg_match('/^08[0-9]{8,11}$/', $data["telepon"])) {
        $errors["telepon"] = "Format telepon harus 08xxxxxxxxxx (10-13 digit)";
    }

    // Alamat
    if (strlen($data["alamat"]) < 10) {
        $errors["alamat"] = "Alamat minimal 10 karakter";
    }

    // Jenis kelamin
    if (empty($data["jk"])) {
        $errors["jk"] = "Pilih jenis kelamin";
    }

    // Tanggal lahir & umur min 10 tahun
    if (empty($data["tgl_lahir"])) {
        $errors["tgl_lahir"] = "Tanggal lahir wajib diisi";
    } else {
        $umur = date_diff(date_create($data["tgl_lahir"]), date_create('today'))->y;
        if ($umur < 10) {
            $errors["tgl_lahir"] = "Umur minimal 10 tahun";
        }
    }

    // Pekerjaan
    if (empty($data["pekerjaan"])) {
        $errors["pekerjaan"] = "Pilih pekerjaan";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Registrasi Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Form Registrasi Anggota</h2>

    <?php if ($_POST && empty($errors)): ?>
        <div class="alert alert-success">Registrasi berhasil!</div>

        <div class="card">
            <div class="card-body">
                <h5><?= $data["nama"] ?></h5>
                <p>Email: <?= $data["email"] ?></p>
                <p>Telepon: <?= $data["telepon"] ?></p>
                <p>Alamat: <?= $data["alamat"] ?></p>
                <p>Jenis Kelamin: <?= $data["jk"] ?></p>
                <p>Tanggal Lahir: <?= $data["tgl_lahir"] ?></p>
                <p>Pekerjaan: <?= $data["pekerjaan"] ?></p>
            </div>
        </div>

    <?php else: ?>

    <form method="POST">

        <!-- Nama -->
        <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text" name="nama"
                class="form-control <?= isset($errors["nama"]) ? 'is-invalid' : '' ?>"
                value="<?= $data["nama"] ?>">
            <div class="invalid-feedback"><?= $errors["nama"] ?? '' ?></div>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label>Email</label>
            <input type="text" name="email"
                class="form-control <?= isset($errors["email"]) ? 'is-invalid' : '' ?>"
                value="<?= $data["email"] ?>">
            <div class="invalid-feedback"><?= $errors["email"] ?? '' ?></div>
        </div>

        <!-- Telepon -->
        <div class="mb-3">
            <label>Telepon</label>
            <input type="text" name="telepon"
                class="form-control <?= isset($errors["telepon"]) ? 'is-invalid' : '' ?>"
                value="<?= $data["telepon"] ?>">
            <div class="invalid-feedback"><?= $errors["telepon"] ?? '' ?></div>
        </div>

        <!-- Alamat -->
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat"
                class="form-control <?= isset($errors["alamat"]) ? 'is-invalid' : '' ?>"><?= $data["alamat"] ?></textarea>
            <div class="invalid-feedback"><?= $errors["alamat"] ?? '' ?></div>
        </div>

        <!-- Jenis Kelamin -->
        <div class="mb-3">
            <label>Jenis Kelamin</label><br>
            <input type="radio" name="jk" value="Laki-laki" <?= $data["jk"]=="Laki-laki"?'checked':'' ?>> Laki-laki
            <input type="radio" name="jk" value="Perempuan" <?= $data["jk"]=="Perempuan"?'checked':'' ?>> Perempuan
            <div class="text-danger"><?= $errors["jk"] ?? '' ?></div>
        </div>

        <!-- Tanggal Lahir -->
        <div class="mb-3">
            <label>Tanggal Lahir</label>
            <input type="date" name="tgl_lahir"
                class="form-control <?= isset($errors["tgl_lahir"]) ? 'is-invalid' : '' ?>"
                value="<?= $data["tgl_lahir"] ?>">
            <div class="invalid-feedback"><?= $errors["tgl_lahir"] ?? '' ?></div>
        </div>

        <!-- Pekerjaan -->
        <div class="mb-3">
            <label>Pekerjaan</label>
            <select name="pekerjaan"
                class="form-control <?= isset($errors["pekerjaan"]) ? 'is-invalid' : '' ?>">
                <option value="">-- Pilih --</option>
                <?php
                $opsi = ["Pelajar","Mahasiswa","Pegawai","Lainnya"];
                foreach ($opsi as $o):
                ?>
                    <option <?= $data["pekerjaan"]==$o?'selected':'' ?>><?= $o ?></option>
                <?php endforeach; ?>
            </select>
            <div class="invalid-feedback"><?= $errors["pekerjaan"] ?? '' ?></div>
        </div>

        <button class="btn btn-primary">Daftar</button>
    </form>

    <?php endif; ?>

</div>

</body>
</html>
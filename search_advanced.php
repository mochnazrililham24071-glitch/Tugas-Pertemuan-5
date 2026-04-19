<?php

// ================= DATA BUKU =================
$buku_list = [
    [
        "kode" => "BK-001",
        "judul" => "Pemrograman PHP Dasar",
        "kategori" => "Programming",
        "pengarang" => "Budi Raharjo",
        "penerbit" => "Informatika",
        "tahun" => 2023,
        "harga" => 75000,
        "stok" => 10
    ],
    [
        "kode" => "BK-002",
        "judul" => "Mastering MySQL",
        "kategori" => "Database",
        "pengarang" => "Andi Nugroho",
        "penerbit" => "Graha Ilmu",
        "tahun" => 2022,
        "harga" => 95000,
        "stok" => 5
    ],
    [
        "kode" => "BK-003",
        "judul" => "Laravel Advanced",
        "kategori" => "Programming",
        "pengarang" => "Siti Aminah",
        "penerbit" => "Informatika",
        "tahun" => 2024,
        "harga" => 125000,
        "stok" => 8
    ],
    [
        "kode" => "BK-004",
        "judul" => "Web Design Modern",
        "kategori" => "Web Design",
        "pengarang" => "Dedi Santoso",
        "penerbit" => "Andi",
        "tahun" => 2023,
        "harga" => 85000,
        "stok" => 0
    ],
    [
        "kode" => "BK-005",
        "judul" => "Network Security",
        "kategori" => "Networking",
        "pengarang" => "Rina Wijaya",
        "penerbit" => "Erlangga",
        "tahun" => 2023,
        "harga" => 110000,
        "stok" => 3
    ],
    [
        "kode" => "BK-006",
        "judul" => "JavaScript Modern",
        "kategori" => "Programming",
        "pengarang" => "Siti Aminah",
        "penerbit" => "Informatika",
        "tahun" => 2023,
        "harga" => 80000,
        "stok" => 0
    ],
    [
        "kode" => "BK-007",
        "judul" => "PostgreSQL Advanced",
        "kategori" => "Database",
        "pengarang" => "Ahmad Yani",
        "penerbit" => "Graha Ilmu",
        "tahun" => 2024,
        "harga" => 115000,
        "stok" => 7
    ],
    [
        "kode" => "BK-008",
        "judul" => "UI UX Design",
        "kategori" => "Web Design",
        "pengarang" => "Rina Wijaya",
        "penerbit" => "Andi",
        "tahun" => 2022,
        "harga" => 70000,
        "stok" => 6
    ],
    [
        "kode" => "BK-009",
        "judul" => "Python untuk Data",
        "kategori" => "Programming",
        "pengarang" => "Budi Raharjo",
        "penerbit" => "Informatika",
        "tahun" => 2021,
        "harga" => 90000,
        "stok" => 4
    ],
    [
        "kode" => "BK-010",
        "judul" => "Cloud Computing",
        "kategori" => "Networking",
        "pengarang" => "Andi Nugroho",
        "penerbit" => "Erlangga",
        "tahun" => 2024,
        "harga" => 130000,
        "stok" => 9
    ]
];

// ================= AMBIL GET =================
$keyword    = $_GET['keyword'] ?? '';
$kategori   = $_GET['kategori'] ?? '';
$min_harga  = $_GET['min_harga'] ?? '';
$max_harga  = $_GET['max_harga'] ?? '';
$tahun      = $_GET['tahun'] ?? '';
$status     = $_GET['status'] ?? 'semua';
$sort       = $_GET['sort'] ?? 'judul';
$page       = $_GET['page'] ?? 1;

// ================= VALIDASI =================
$errors = [];

if ($min_harga !== '' && $max_harga !== '') {
    if ($min_harga > $max_harga) {
        $errors[] = "Harga minimum tidak boleh lebih besar dari maksimum";
    }
}

if ($tahun !== '') {
    if ($tahun < 1900 || $tahun > date("Y")) {
        $errors[] = "Tahun tidak valid";
    }
}

// ================= FILTER =================
$hasil = array_filter(
    $buku_list,
    function ($b) use ($keyword, $kategori, $min_harga, $max_harga, $tahun, $status) {

        if ($keyword && stripos($b["judul"] . $b["pengarang"], $keyword) === false) {
            return false;
        }

        if ($kategori && $b["kategori"] != $kategori) {
            return false;
        }

        if ($min_harga !== '' && $b["harga"] < $min_harga) {
            return false;
        }

        if ($max_harga !== '' && $b["harga"] > $max_harga) {
            return false;
        }

        if ($tahun && $b["tahun"] != $tahun) {
            return false;
        }

        if ($status == "tersedia" && $b["stok"] <= 0) {
            return false;
        }

        if ($status == "habis" && $b["stok"] > 0) {
            return false;
        }

        return true;
    }
);

// ================= SORT =================
usort(
    $hasil,
    function ($a, $b) use ($sort) {
        return $a[$sort] <=> $b[$sort];
    }
);

// ================= PAGINATION =================
$perPage   = 5;
$total     = count($hasil);
$start     = ($page - 1) * $perPage;
$hasilPage = array_slice($hasil, $start, $perPage);
$totalPage = ceil($total / $perPage);

// ================= HIGHLIGHT =================
function highlight($text, $keyword)
{
    if (!$keyword) {
        return $text;
    }

    return preg_replace("/($keyword)/i", "<mark>$1</mark>", $text);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Advanced</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2>Pencarian Buku</h2>

    <!-- FORM -->
    <form method="GET" class="row g-2 mb-3">

        <input
            type="text"
            name="keyword"
            class="form-control col"
            placeholder="Keyword"
            value="<?= $keyword ?>"
        >

        <select name="kategori" class="form-control col">
            <option value="">Semua Kategori</option>
            <option <?= $kategori == "Programming" ? "selected" : "" ?>>Programming</option>
            <option <?= $kategori == "Database" ? "selected" : "" ?>>Database</option>
            <option <?= $kategori == "Web Design" ? "selected" : "" ?>>Web Design</option>
            <option <?= $kategori == "Networking" ? "selected" : "" ?>>Networking</option>
        </select>

        <input
            type="number"
            name="min_harga"
            placeholder="Min"
            value="<?= $min_harga ?>"
            class="form-control col"
        >

        <input
            type="number"
            name="max_harga"
            placeholder="Max"
            value="<?= $max_harga ?>"
            class="form-control col"
        >

        <input
            type="number"
            name="tahun"
            placeholder="Tahun"
            value="<?= $tahun ?>"
            class="form-control col"
        >

        <select name="sort" class="form-control col">
            <option value="judul">Sort Judul</option>
            <option value="harga">Sort Harga</option>
            <option value="tahun">Sort Tahun</option>
        </select>

        <select name="status" class="form-control col">
            <option value="semua">Semua</option>
            <option value="tersedia" <?= $status == "tersedia" ? "selected" : "" ?>>Tersedia</option>
            <option value="habis" <?= $status == "habis" ? "selected" : "" ?>>Habis</option>
        </select>

        <button class="btn btn-primary col">Cari</button>

    </form>

    <!-- ERROR -->
    <?php foreach ($errors as $e): ?>
        <div class="alert alert-danger"><?= $e ?></div>
    <?php endforeach; ?>

    <!-- INFO -->
    <p>Ditemukan <b><?= $total ?></b> buku</p>

    <!-- TABLE -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Tahun</th>
                <th>Stok</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($hasilPage as $b): ?>
                <tr>
                    <td><?= $b["kode"] ?></td>
                    <td><?= highlight($b["judul"], $keyword) ?></td>
                    <td><?= $b["kategori"] ?></td>
                    <td>Rp <?= number_format($b["harga"], 0, ",", ".") ?></td>
                    <td><?= $b["tahun"] ?></td>
                    <td><?= $b["stok"] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- PAGINATION -->
    <div>
        <?php for ($i = 1; $i <= $totalPage; $i++): ?>
            <a
                class="btn btn-sm <?= $i == $page ? 'btn-primary' : 'btn-secondary' ?>"
                href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"
            >
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>

</div>

</body>
</html>
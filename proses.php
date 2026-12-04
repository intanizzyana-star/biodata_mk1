<?php
mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect("localhost", "root", "", "biodata_pelajar");

if (!$conn) {
    $status = "danger";
    $title = "Ralat Sambungan Pangkalan Data";
    $message = mysqli_connect_error();
} else {
    $nama = mysqli_real_escape_string($conn, $_POST['nama'] ?? '');
    $no_matrik = mysqli_real_escape_string($conn, $_POST['no_matrik'] ?? '');
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas'] ?? '');
    $telefon = mysqli_real_escape_string($conn, $_POST['telefon'] ?? '');

    $sql = "INSERT INTO pelajar (nama, no_matrik, kelas, telefon)
            VALUES ('$nama', '$no_matrik', '$kelas', '$telefon')";

    if (mysqli_query($conn, $sql)) {
        $last_id = mysqli_insert_id($conn);
        header("Location: papar.php?id=" . $last_id);
        exit();
    } else {
        $status = "danger";
        $title = "Gagal Menyimpan Data";
        $message = mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Proses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <div class="alert alert-<?php echo $status; ?>" role="alert">
                            <h4 class="alert-heading"><?php echo htmlspecialchars($title); ?></h4>
                            <p class="mb-0"><?php echo htmlspecialchars($message); ?></p>
                        </div>
                        <a href="index.php" class="btn btn-secondary">Kembali ke Borang</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
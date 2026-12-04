<?php
mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect("localhost", "root", "", "biodata_pelajar");
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$row = null;

if ($conn && $id > 0) {
    $result = mysqli_query($conn, "SELECT * FROM pelajar WHERE id = $id");
    if ($result) {
        $row = mysqli_fetch_assoc($result);
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Papar Biodata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="h3">Biodata Pelajar</h1>

        <?php if ($row): ?>
            <table class="table table-bordered mt-3">
                <tr>
                    <th>Nama</th>
                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                </tr>
                <tr>
                    <th>No. Matrik</th>
                    <td><?php echo htmlspecialchars($row['no_matrik']); ?></td>
                </tr>
                <tr>
                    <th>Kelas</th>
                    <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                </tr>
                <tr>
                    <th>No. Telefon</th>
                    <td><?php echo htmlspecialchars($row['telefon']); ?></td>
                </tr>
            </table>
        <?php else: ?>
            <p class="alert alert-danger mt-3">Biodata tidak dijumpai.</p>
        <?php endif; ?>

        <a href="index.php" class="btn btn-secondary">Isi Semula</a>
    </div>
</body>
</html>

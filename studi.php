<?php
$folder = "C:/xampp/htdocs/praktikum_web/";
$files  = scandir($folder);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studi - Muzakky</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Web_Muzakky</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav">
                <a class="nav-link" href="test.php">Home</a>
                <a class="nav-link" href="profile.php">Profile</a>
                <a class="nav-link active" href="studi.php">Studi</a>
            </div>
        </div>
    </div>
</nav>

<div class="container py-5">
    <h4 class="fw-bold mb-4">
        <i class="bi bi-folder2-open me-2 text-primary"></i>Daftar Tugas Saya
    </h4>

    <div class="list-group">
        <?php foreach ($files as $file): ?>
            <?php if ($file === '.' || $file === '..') continue; ?>
            <?php
            $path  = $folder . $file;
            $isDir = is_dir($path);
            $icon  = $isDir ? 'bi-folder-fill text-warning' : 'bi-file-earmark-code-fill text-primary';
            $url   = "http://localhost/praktikum_web/" . $file;
            ?>
            <a href="<?= $url ?>" target="_blank" class="list-group-item list-group-item-action d-flex align-items-center gap-3">
                <i class="bi <?= $icon ?> fs-5"></i>
                <span><?= htmlspecialchars($file) ?></span>
                <?php if ($isDir): ?>
                    <span class="badge bg-warning text-dark ms-auto">Folder</span>
                <?php else: ?>
                    <span class="badge bg-primary ms-auto">File</span>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

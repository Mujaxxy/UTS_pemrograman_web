<?php
$nama  = "Muhammad Muzakky";
$nim   = "202457201051";
$prodi = "Sistem Informasi";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Web_Muzakky</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav">
                <a class="nav-link" href="test.php">Home</a>
                <a class="nav-link active" href="profile.php">Profile</a>
                <a class="nav-link" href="studi.php">Studi</a>
            </div>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center g-4">
        
        <div class="col-md-5">
            <div class="card shadow text-center p-4 h-100">
                <div class="mb-3">
                    <img src="img/imgprofile.jpg"
                         alt="Foto"
                         width="100"
                         height="100"
                         class="border border-3 border-primary rounded-circle object-fit-cover">
                </div>

                <h4 class="fw-bold mb-1"><?= htmlspecialchars($nama) ?></h4>

                <p class="mb-2">
                    <span class="badge bg-primary">NIM: <?= htmlspecialchars($nim) ?></span>
                </p>

                <p class="text-muted mb-0">
                    <i class="bi bi-mortarboard-fill me-1"></i>
                    <?= htmlspecialchars($prodi) ?>
                </p>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card shadow h-100">
                <img src="img/imgwa.jpg" class="card-img-top" alt="WhatsApp Image">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h5 class="card-title fw-bold">WhatsApp</h5>
                        <p class="card-text text-muted">Contact Wa mengarahkan ke nomor Whatsapp untuk menghubungi saya secara pribadi.</p>
                    </div>
                    <a href="https://wa.me/6282332703922?text=Halo%20Muzakky,%20saya%20ingin%20menghubungi%20Anda." 
                       target="_blank" 
                       class="btn btn-primary w-100 mt-3">
                        Hubungi
                    </a>
                </div>
            </div>
        </div>
</div> <!-- akhir row sebelumnya -->

    <!-- About Me Card -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow p-4">
                <h5 class="fw-bold mb-3">
                    <i class="bi bi-person-lines-fill me-2 text-primary"></i>About Me
                </h5>
                <p class="text-muted">
                    Halo! Saya <strong><?= htmlspecialchars($nama) ?></strong>, mahasiswa 
                    <strong><?= htmlspecialchars($prodi) ?></strong> dengan NIM 
                    <strong><?= htmlspecialchars($nim) ?></strong>. 
                    Saya memiliki ketertarikan di bidang teknologi informasi, pengembangan web, 
                    dan sistem informasi. Saya selalu berusaha untuk terus belajar dan berkembang 
                    dalam setiap kesempatan yang ada.
                </p>
                <p class="text-muted mb-0">
                    Saat ini saya sedang menempuh pendidikan dan aktif mengerjakan berbagai 
                    tugas praktikum web. Saya terbuka untuk berdiskusi, berkolaborasi, 
                    maupun berbagi ilmu seputar dunia teknologi.
                     <br>
                    <br>
                    <br>
                    
                    <br>
                   <br> <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Optio voluptas mollitia, doloremque incidunt deleniti sed sit quae odio impedit amet inventore voluptate repellendus facilis sunt. Incidunt minima minus ex possimus!</p>

                    Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel reiciendis consequuntur non quod sit, quae distinctio natus animi doloremque odio inventore iste mollitia culpa hic! Consectetur accusamus enim deleniti tenetur.
                    Lorem, ipsum dolor sit amet consectetur adipisicing elit. Tenetur rerum sint dolorum minima quibusdam quidem perferendis, illo architecto, iusto vitae, fuga dolorem provident maiores nisi ipsum est! Ipsa, dolorum animi.
                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. Veritatis sapiente exercitationem atque natus ullam. Rem quos, reprehenderit nesciunt placeat veniam, enim, ipsum quia distinctio itaque quidem magnam quis a suscipit!
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Explicabo eos, veritatis ratione voluptatem illum minus ullam doloremque natus atque debitis repudiandae libero id perferendis, cum ducimus iure voluptate quaerat officiis.
                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Dolorem voluptas illum natus ducimus voluptate sit deleniti molestiae, nemo molestias illo repellendus vitae ea distinctio, impedit dolores ullam deserunt officiis delectus!
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Vero molestias a modi quis repellat at quia quae aperiam dolore eum? Dolor eos quisquam excepturi quaerat, consequatur molestiae velit nobis architecto!
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Totam vitae natus asperiores nulla. Similique cumque ipsa minima, non placeat sed excepturi cum iusto quos tempore in tenetur modi corrupti. Possimus.
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolores facilis maxime, magnam voluptas dolor repellat facere sapiente amet quas incidunt hic nam pariatur recusandae rerum similique delectus vitae cumque. Consequatur.
                    Lorem, ipsum dolor sit amet consectetur adipisicing elit. Fugit consectetur eius quia, eum pariatur aut aperiam assumenda maiores earum sed, tempora debitis atque, numquam recusandae quod. Vitae quod ullam sint?

                </p>
            </div>
        </div>
    </div>

</div> <!-- akhir container -->
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
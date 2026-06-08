<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap Demo - Autoplay Carousel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>

    <nav class="navbar navbar-expand-lg bg-primary">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">Web_Muzakky</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
          <div class="navbar-nav">
            <a class="nav-link active" aria-current="page" href="#">Home</a>
            <a class="nav-link" href="profile.php">Profile</a>
            <a class="nav-link" href="studi.php">Studi</a>
            
          </div>
        </div>
      </div>
    </nav>

    <div id="carouselExampleIndicators" class="carousel slide mb-5" data-bs-ride="carousel" data-bs-interval="3000">
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
      </div>
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="https://picsum.photos/1200/400?random=1" class="d-block w-100" alt="Slide 1">
        </div>
        <div class="carousel-item">
          <img src="https://picsum.photos/1200/400?random=2" class="d-block w-100" alt="Slide 2">
        </div>
        <div class="carousel-item">
          <img src="https://picsum.photos/1200/400?random=3" class="d-block w-100" alt="Slide 3">
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>

    <div class="container text-center py-3">
      <h1>Selamat Datang</h1>
      <h4>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quaerat temporibus praesentium ipsam corporis ipsa? Eligendi laboriosam atque voluptatem, nesciunt explicabo saepe velit enim, tenetur maiores ullam doloremque necessitatibus, officiis nisi?
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Illum nostrum accusantium vero temporibus distinctio voluptatum fugit dolorem consequatur vitae ducimus ipsam inventore quam minus, quo voluptas fuga eos! Tempora, molestiae?
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Porro quaerat exercitationem ducimus nemo! Non dolor beatae vel sint ipsum! Iusto exercitationem ipsam libero qui explicabo nemo nesciunt impedit necessitatibus maxime!
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Quo laboriosam laudantium assumenda dignissimos dolorum sequi corporis autem minima saepe doloremque ut ipsum, quos, illo error nemo commodi voluptas repellendus placeat.
        Lorem ipsum dolor sit amet, consectetur adipisicing elit. Optio dicta nihil nemo eveniet assumenda voluptates hic deserunt temporibus? Possimus reiciendis labore mollitia officia earum optio soluta qui distinctio incidunt aspernatur?
      </h4>
    </div>

    <div class="container text-center">
  <div class="row align-items-start">
    <div class="col">
      <div class="card" style="width: 18rem;">
  <img src="img/images2.jpg" class="card-img-top" alt="...">
  <div class="card-body">
    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
  </div>
</div>
      
    </div>
    <div class="col">
      <div class="card" style="width: 18rem;">
  <img src="img/images.jpg" class="card-img-top" alt="...">
  <div class="card-body">
    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
  </div>
</div>
      
    </div>
    <div class="card" style="width: 18rem;">
  <img src="img/images1.jpg" class="card-img-top" alt="...">
  <div class="card-body">
    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
  </div>
</div>
    <div class="col">
     
    </div>
  </div>
</div>
   

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
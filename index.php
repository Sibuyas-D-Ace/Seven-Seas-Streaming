<?php
include "db.php";
$queryTrending = "SELECT * FROM movies WHERE category='Trending'";
$resultTrending = mysqli_query($conn, $queryTrending);
$queryNew = "SELECT * FROM movies WHERE category='Newly Released'";
$resultNew = mysqli_query($conn, $queryNew);
$queryHero = "SELECT * FROM movies WHERE category='Hero'";
$resultHero = mysqli_query($conn, $queryHero);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seven Seas Streaming | Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top px-4" id="navbar">
        <a class="navbar-brand nav-logo" href="#">Seven Seas Streaming</a>
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 d-flex flex-row gap-3">
            <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#">TV Shows</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Movies</a></li>
        </ul>
    </nav>

    <header class="hero">
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php 
                $active = "active";
                while($movie = mysqli_fetch_assoc($resultHero)) { ?>
                <div class="carousel-item <?php echo $active; ?>">
                    <div class="hero-img-container">
                        <img src="images/<?php echo $movie['poster']; ?>" class="hero-bg-blur">
                        <img src="images/<?php echo $movie['poster']; ?>" class="hero-poster-main">
                        <div class="hero-overlay"></div>
                    </div>
                    <div class="carousel-caption">
                        <h1 class="display-2 fw-bold"><?php echo $movie['title']; ?></h1>
                        <div class="mt-3">
                            <button class="btn btn-light btn-lg px-4 me-2 fw-bold" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#trailerModal" 
                                    data-trailer="<?php echo $movie['trailer']; ?>">▶ Play</button>
                            <button class="btn btn-secondary btn-lg px-4 fw-bold bg-opacity-50">ⓘ More Info</button>
                        </div>
                    </div>
                </div>
                <?php $active = ""; } ?>
            </div>
        </div>
    </header>

    <main class="main-content">
        <section class="movie-row py-4">
            <h2 class="row-title text-center mb-4">Trending Now</h2>
            <div class="row-container">
                <?php while ($movie = mysqli_fetch_assoc($resultTrending)) { ?>
                    <div class="movie-card" data-bs-toggle="modal" data-bs-target="#trailerModal" data-trailer="<?php echo $movie['trailer']; ?>">
                        <img src="images/<?php echo $movie['poster']; ?>" alt="<?php echo $movie['title']; ?>">
                        <div class="movie-card-info"><?php echo $movie['title']; ?></div>
                    </div>
                <?php } ?>
            </div>
        </section>

        <section class="movie-row py-4">
            <h2 class="row-title text-center mb-4">Newly Released</h2>
            <div class="row-container">
                <?php while ($movie = mysqli_fetch_assoc($resultNew)) { ?>
                    <div class="movie-card" data-bs-toggle="modal" data-bs-target="#trailerModal" data-trailer="<?php echo $movie['trailer']; ?>">
                        <img src="images/<?php echo $movie['poster']; ?>" alt="<?php echo $movie['title']; ?>">
                        <div class="movie-card-info"><?php echo $movie['title']; ?></div>
                    </div>
                <?php } ?>
            </div>
        </section>
    </main>

    <div class="modal fade" id="trailerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-black border-0">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0"> 
                <div class="ratio ratio-16x9">
                    <iframe 
    id="trailerFrame" 
    src="" 
    allow="autoplay; encrypted-media; picture-in-picture" 
    allowfullscreen>
</iframe>
                </div>
            </div>
        </div>
    </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
<?php
session_start();
if (!isset($_SESSION['myemail']) && isset($_COOKIE['remember_user'])) {
    $_SESSION['myemail'] = $_COOKIE['remember_user'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Despre noi - AutoRent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container px-4 px-lg-5">
            <a class="navbar-brand" href="index.php">
                <svg height="100" width="100" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                    <circle r="48" cx="50" cy="50" fill="white" stroke="black" stroke-width="1" />
                    
                    <image x="20" y="15" width="60" height="60" href="assets/car-logo.svg" />
                    
                    <text x="50" y="85" 
                        fill="black" 
                        font-family="Arial, sans-serif" 
                        font-size="12" 
                        font-weight="bold" 
                        text-anchor="middle">AutoRent</text>
                 </svg>
            </a>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="despre.php">Despre</a></li>
                </ul>
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <?php if(isset($_SESSION["myemail"])): ?>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <header class="bg-white py-5">
        <div class="container px-4 px-lg-5 my-5">
            <div class="text-center text-white">
                <canvas id="logoCanvas" width="500" height="200" class="mb-3" style="border:1px solid #333;"></canvas>
            </div>
        </div>
    </header>

    <section class="py-5 bg-white">
        <div class="container px-4 px-lg-5">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card border-0 shadow-lg overflow-hidden">
                        <div class="row g-0">
                            <div class="col-md-1 bg-warning d-none d-md-block"></div>
                            <div class="col-md-11">
                                <div class="card-body p-4 p-md-5">
                                    <div class="d-flex align-items-center mb-4">
                                        <i class="bi bi-quote fs-1 text-warning me-3"></i>
                                        <h2 class="fw-bolder mb-0">Cine suntem noi?</h2>
                                    </div>
                                    <p class="fs-5 fw-bold text-dark lh-base mb-4">
                                        AutoRent, proiect fondat in 2026, s-a nascut pentru a oferi masini de top la cele mai accesibile preturi de pe piata.
                                    </p>
                                    <p class="lead text-muted mb-4 fst-italic">
                                        <i class=" text-success me-2"></i>
                                        Flota noastra este una de marime medie unde poti gasi orice masina iti doresti. De la brandurile premium pana la legendarul Logan!
                                    </p>
                                    <div class="d-inline-block bg-dark text-white px-4 py-2 rounded-pill fw-bold shadow-sm">
                                        <i class=" text-warning me-2"></i>
                                        Indiferent de destinatie noi avem cheile potrivite pentru tine.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container px-4 px-lg-5">
            <div class="row gx-5 align-items-center mb-5">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h3 class="fw-bolder mb-3"><i class="bi bi-youtube text-danger me-2"></i>Prezentare YouTube</h3>
                    <div class="ratio ratio-16x9 shadow rounded">
                        <iframe width="940" height="529" src="https://www.youtube.com/embed/xzFqilCbH3A" title="GOLF 4 1.9TDI SOUND" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe> 
                    </div>
                </div>
                <div class="col-lg-6">
                    <h3 class="fw-bolder mb-3"><i class="bi bi-play-circle-fill text-primary me-2"></i>Parc auto (Local MP4)</h3>
                    <video width="100%" controls class="rounded shadow bg-black">
                        <source src="assets/clip.mp4" type="video/mp4">
                        Browserul tau nu suporta tag-ul video.
                    </video>
                </div>
            </div>

            <div class="row gx-5 justify-content-center border-top pt-5">
                <div class="col-lg-8 text-center">
                    <h3 class="fw-bolder mb-3">Sunet Motor (MP3 Local)</h3>
                    <p class="text-muted mb-4">Asculta calitatea motoarelor noastre</p>
                    <audio controls class="w-100 shadow-sm">
                        <source src="assets/pt_proiect.mp3" type="audio/mpeg">
                        Browserul tau nu suporta tag-ul audio.
                    </audio>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container px-4 px-lg-5">
            <h2 class="fw-bolder text-center mb-4">Locatie: Bulevardul Carol I 11, Iași</h2>
            <div class="shadow rounded overflow-hidden">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2712.145892550186!2d27.57149361561563!3d47.1743588791586!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40cafb61af5ef107%3A0x3974495232938422!2sUniversitatea%20%E2%80%9EAlexandru%20Ioan%20Cuza%E2%80%9D%20din%20Ia%C8%99i!5e0!3m2!1sro!2sro!4v1715000000000!5m2!1sro!2sro" 
                    width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy">
                </iframe>
            </div>
        </div>
    </section>

    <button id="btnTop" class="btn btn-dark position-fixed bottom-0 end-0 m-4 shadow" style="display:none; z-index: 1000;">
        <i class="bi-arrow-up"></i>
    </button>

    <footer class="py-5 bg-dark">
        <div class="container"><p class="m-0 text-center text-white">Copyright © AutoRent 2026</p></div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/scripts.js"></script>
</body>
</html>
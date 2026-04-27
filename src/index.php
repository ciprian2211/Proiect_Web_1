<?php 
    session_start();

    if (!isset($_SESSION['myemail']) && isset($_COOKIE['remember_user'])) {
    $_SESSION['myemail'] = $_COOKIE['remember_user'];
}
    require_once("clase/user.php");
    require_once("clase/bazadate.php");
    require_once("clase/masini.php");
    $user=new User();
    $db=new BazaDate();
    $db->connect();
    $masini=new Masina($db);
    
    $termen_cautare=isset($_GET["cauta"])?$_GET["cauta"]:"";
    $lista_masini=$masini->extragereMasini($termen_cautare);

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>AutoRent Iasi</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Bootstrap icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
    </head>
    <body >
        <!-- Navigation-->
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand" href="#!">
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


                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
               
               
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="#!">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="despre.php">Despre</a></li>
                    
                    </ul>
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <?php if(isset($_SESSION["myemail"])): ?>
                        <li class="nav-item">
                            <a class="nav-link text-primary fw-bold" href="admin.php">Admin Panel</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout (<?= htmlspecialchars($_SESSION["myemail"]) ?>)</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
                </div>
            </div>
        </nav>
        <!-- Header-->
        <header class="bg-warning py-5">
            <div class="container px-4 px-lg-5 my-5">
                <div class="text-center text-white">
                    <h1 class="display-4 fw-bolder">Masini disponibile</h1>
                    <p class="lead fw-normal text-white-50 mb-0">Descopera ofertele noastre</p>
                </div>
            </div>
        </header>
        <!-- Section-->
       <section class="py-5 bg-light">
        <div class="container px-4 px-lg-5 mt-5">
            <div class="row justify-content-center mb-5">
                    <div class="col-md-6">
                        <form action="index.php" method="GET" class="input-group shadow-sm">
                            <input type="text" 
                                name="cauta" 
                                class="form-control" 
                                placeholder="Cauta modelul preferat" 
                                value="<?= htmlspecialchars($termen_cautare) ?>">
                            <button class="btn btn-dark" type="submit">
                                <i class="bi bi-search"></i> Cauta
                            </button>
                            <?php if($termen_cautare != ""): ?>
                                <a href="index.php" class="btn btn-outline-secondary">Reset</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                
                <?php 
                // verificare interogare
                if (mysqli_num_rows($lista_masini) > 0): 
                    // Parcurgem fiecare rând din baza de date
                    while ($row = mysqli_fetch_array($lista_masini)): 
                ?>
                    <div class="col mb-5">
                        <div class="card h-100 shadow-sm border-0">
                            <img class="card-img-top" src="<?= $row['imagine'] ?>" alt="<?= $row['titlu'] ?>" style="height: 180px; object-fit: cover;" />
                            
                            <div class="card-body p-4">
                                <div class="text-center">
                                    <h5 class="fw-bolder"><?= $row['titlu'] ?></h5>
                                    <div class="small text-muted mb-2">
                                        <i class="bi-calendar-check me-1"></i> <?= $row['disponibilitate'] ?>
                                    </div>
                                    
                                    <div class="fw-bold text-primary">
                                        <?= $row['pret'] ?> € <span class="text-muted fw-normal">/ zi</span>
                                    </div>
                                    <div class="mb-2">
                                        <button class="btn btn-sm btn-info w-100 text-white" onclick="arataNr(this,'<?= $row['telefon'] ?>')">
                                            <i class="bi-telephone-fill me-1"></i>Afiseaza Telefon
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                <div class="text-center">
                                    
                                    <a class="btn btn-outline-dark mt-auto w-100" href="view.php?id=<?= $row['id'] ?>">
                                        Vezi Detalii
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php 
                    endwhile; 
                else: 
                ?>
                    <div class="col-12 text-center">
                        <p class="lead text-muted">Momentan nu sunt masini disponibile.</p>
                    </div>
                <?php endif; ?>

            </div>
        </div>
</section>
 <button id="btnTop" class="btn btn-dark position-fixed bottom-0 end-0 m-4 shadow" style="display:none; z-index: 1000;">
        <i class="bi-arrow-up"></i>
    </button>
        <!-- Footer-->
        <footer class="py-5 bg-dark">
            <div class="container"><p class="m-0 text-center text-white">Copyright &copy; AutoRent 2026</p></div>
        </footer>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>

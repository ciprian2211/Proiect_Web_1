<?php
    session_start();

    if (!isset($_SESSION['myemail']) && isset($_COOKIE['remember_user'])) 
    {
    $_SESSION['myemail'] = $_COOKIE['remember_user'];
    }

    require_once("clase/bazadate.php");
    require_once("clase/masini.php");
    $db=new BazaDate();
    $db->connect();
    $masini=new Masina($db);
    $row=null;
    if(isset($_GET["id"])) {
        $id=(int)$_GET["id"];
        $row=$masini->preluareMasina($id);
        if(!$row){
            echo"Nu exista masina cu $id.";
            exit();
        }

    }
    else{
            header("Location: index.php");
            exit();
        }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title><?= $row['titlu'] ?> - Detalii AutoRent</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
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
                    <li class="nav-item"><a class="nav-link" href="despre.php">Despre</a></li>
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

    <section class="py-5">
        <div class="container px-4 px-lg-5 my-5">
            <div class="row gx-4 gx-lg-5 align-items-start">
                
                <div class="col-md-7">
                    <img class="card-img-top mb-5 mb-md-0 rounded shadow" src="<?= $row['imagine'] ?>" alt="<?= $row['titlu'] ?>" style="width: 100%; height: auto; max-height: 500px; object-fit: cover;" />
                </div>

                <div class="col-md-5">
                    <div class="card border-0 bg-light p-4 shadow-sm">
                        <div class="fs-5 mb-3">
                            <span class="display-5 fw-bolder text-primary"><?= $row['pret'] ?> €</span> <span class="fs-6 text-muted">/ zi</span>
                        </div>
                        
                        <div class="mb-4">
                            <h5 class="fw-bold"><i class="bi-calendar-check me-2 text-success"></i>Disponibilitate:</h5>
                            <p class="lead"><?= $row['disponibilitate'] ?></p>
                        </div>

                        <div class="d-flex flex-column">
                            <h5 class="fw-bold"><i class="bi-telephone-fill me-2 text-info"></i>Contact închirieri:</h5>
                            <button class="btn btn-dark btn-lg px-4 py-3" onclick="arataNr(this, '<?= $row['telefon'] ?>')">
                                Afișează numărul de telefon
                            </button>
                        </div>
                    </div>
                </div>
            </div>
                 <div class="row mt-5">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between align-items-center border-bottom pb-3">
                        <h1 class="display-5 fw-bolder mb-0"><?= $row['titlu'] ?></h1>
                        
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-danger d-flex align-items-center" onclick="toggleLike(this)">
                                <i class="bi-heart me-2" id="likeIcon"></i> <span id="likeText">Like</span>
                            </button>
                            
                            <button class="btn btn-outline-primary d-flex align-items-center" onclick="sharePage('<?= $row['titlu'] ?>')">
                                <i class="bi-share me-2"></i> Share
                            </button>
                        </div>
                        </div>

                    <div class="mt-4">
                        <h4 class="fw-bold text-muted">Descriere vehicul:</h4>
                        <p class="lead" style="white-space: pre-wrap;"><?= $row['descriere'] ?></p>
                    </div>
                </div>
            </div>
            <div class="mt-5">
                <a href="index.php" class="btn btn-outline-dark">
                    <i class="bi-arrow-left me-1"></i> Înapoi la catalog
                </a>
            </div>
            </div>
        </div>
    </section>
     <button id="btnTop" class="btn btn-dark position-fixed bottom-0 end-0 m-4 shadow" style="display:none; z-index: 1000;">
        <i class="bi-arrow-up"></i>
    </button>
    <footer class="py-5 bg-dark">
        <div class="container"><p class="m-0 text-center text-white">Copyright &copy; AutoRent  2026</p></div>
    </footer>

    <script src="js/scripts.js"></script>
</body>
</html>
<?php
    session_start();

    if (!isset($_SESSION['myemail']) && isset($_COOKIE['remember_user'])) {
    $_SESSION['myemail'] = $_COOKIE['remember_user'];
}

    $nr1=rand(1,10);
    $nr2=rand(1,10);
    $suma=$nr1+$nr2;
    $email_salvat=isset($_COOKIE["remember_user"])? $_COOKIE['remember_user']:'';
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Login</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Bootstrap icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
    </head>
    <body>
        <!-- Navigation-->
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
        <header class="bg-warning py-5">
            <div class="container px-4 px-lg-5 my-5">
                <div class="text-center text-white">
                    <h1 class="display-4 fw-bolder">Autentificare</h1>
                    <p class="lead fw-normal text-white-50 mb-0">Acceseaza contul</p>
                </div>
            </div>
        </header>
        <section class="py-5">
                    <div class="container px-4 px-lg-5 mt-5">
                        <div class="row justify-content-center">
                        <div class="col-lg-5">
                            <div class="card shadow-sm">
                                <div class="card-body p-4">
                                    <form name="form1" action="check_login.php" method="post">
                                        <div class="mb-3">
                                            <label for="myemail" class="form-label">Email</label>
                                            <input name="myemail" type="text" class="form-control" id="myemail" value="<?= $email_salvat ?>" placeholder="nume@exemplu.com" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="mypassword" class="form-label">Parola</label>
                                            <input type="password"  class="form-control" name="mypassword" id="mypassword" required>
                                        </div>
                                        <div class="mb-3 p-3 bg-light border rounded">
                                            <label class="form-label fw-bold">Captcha: <?= "$nr1+$nr2" ?></label>
                                            <input type="hidden" name="sumacorecta" value="<?= $suma?>">
                                            <input type="text" name="captcha" class="form-control" placeholder="Introdu suma" required>
                                        </div>
                                        <div class="mb-3 form-check">
                                            <input type="checkbox" name="remember" class="form-check-input" id="rem">
                                            <label class="form-check-label" for="rem">Remember me</label>
                                        </div>
                                        <div class="d-grid gap-2">
                                            <button type="submit" name="Submit" class="btn btn-outline-dark">Login</button>
                                            <button type="reset" class="btn btn-outline-dark">Reset</button>
                                            <a href="register.php" class="btn btn-outline-dark">Register</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
        </section>

        <footer class="py-5 bg-dark">
        <div class="container"><p class="m-0 text-center text-white">Copyright &copy; AutoRent 2026</p></div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
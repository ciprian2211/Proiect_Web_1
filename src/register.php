<?php
session_start();

if (!isset($_SESSION['myemail']) && isset($_COOKIE['remember_user'])) {
    $_SESSION['myemail'] = $_COOKIE['remember_user'];
}

require_once 'clase/bazadate.php';


$db = new BazaDate();
$db->connect();

 
function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}

$emailErr = $passErr = "";
$email = $password = "";
$err = 0;
$successMsg = "";

if (isset($_POST["submit"])) {
    // Validare Email
    if (empty($_POST["email"])) {
        $emailErr = "Email-ul este obligatoriu";
        $err = 1;
    } else {
        $email = test_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Format email invalid";
            $err = 1;
        }
    }

    if (empty($_POST["password"])) {
        $passErr = "Parola este obligatorie";
        $err = 1;
    } else {
        $password = test_input($_POST["password"]);
        if (strlen($password) < 4) {
            $passErr = "Parola prea scurtă";
            $err = 1;
        }
    }

    if ($err == 0) {
        $hashed_pass = md5($password); 
        $sql = "INSERT INTO user (email, password) VALUES ('$email', '$hashed_pass')";
        
        if ($db->query($sql)) {
            $successMsg = "Cont creat cu succes!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Înregistrare - AutoRent</title>
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <style>.error { color: #dc3545; font-size: 0.875em; }</style>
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

        <header class="bg-warning py-5">
            <div class="container px-4 px-lg-5 my-5">
                <div class="text-center text-white">
                    <h1 class="display-4 fw-bolder">Creează un cont</h1>
                    <p class="lead fw-normal text-white-50 mb-0">Alatura-te comunitatii noastre de inchirieri auto</p>
                </div>
            </div>
        </header>

        <section class="py-5">
            <div class="container px-4 px-lg-5 mt-5">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <?php if($successMsg): ?>
                            <div class="alert alert-success text-center"><?= $successMsg ?> <a href="login.php">Loghează-te aici.</a></div>
                        <?php endif; ?>

                        <form method="post" action="register.php" class="p-4 border rounded shadow-sm bg-light">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Adresa de Email</label>
                                <input type="text" name="email" class="form-control" value="<?php echo $email;?>" placeholder="nume@exemplu.com">
                                <span class="error"><?php echo $emailErr;?></span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Parola</label>
                                <input type="password" name="password" class="form-control" placeholder="Minim 4 caractere">
                                <span class="error"><?php echo $passErr;?></span>
                            </div>

                            <div class="text-center">
                                <input type="submit" name="submit" value="Trimite " class="btn btn-outline-dark w-100 py-2">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
         <button id="btnTop" class="btn btn-dark position-fixed bottom-0 end-0 m-4 shadow" style="display:none; z-index: 1000;">
        <i class="bi-arrow-up"></i>
    </button>
        <footer class="py-5 bg-dark mt-auto">
            <div class="container"><p class="m-0 text-center text-white">Copyright &copy; AutoRent 2026</p></div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="js/scripts.js"></script>
    </body>
</html>
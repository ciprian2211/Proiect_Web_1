<?php
session_start();

if (!isset($_SESSION["myemail"]) || $_SESSION["myemail"] != "admin@autorent.com") {
    // daca nu e admin e trimis inapoi
    header("Location: login.php?error=Acces restrictionat!");
    exit();
}
require_once "clase/bazadate.php";
require_once "clase/masini.php";
$db = new BazaDate();
$db->connect();
$masina = new Masina($db);
if (isset($_GET["delete_id"])) {
    if ($masina->stergeMasina($_GET["delete_id"])) {
        header("Location: admin.php?msg=Masina a fost stearsa");
        exit();
    }
}
function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$titluErr = $pretErr = $dispErr = $descErr = $imgErr = $telefonErr = "";
$titlu = $pret = $disponibilitate = $descriere = $telefon = "";
$msg = "";
$err = 0;

if (isset($_POST["upload"])) {
    //validare titlu
    if (empty($_POST["titlu"])) {
        $titluErr = "Titlu obligatoriu";
        $err = 1;
    } else {
        $titlu = test_input($_POST["titlu"]);
    }
    //validare pret 
    if (empty($_POST["pret"])) {
        $pretErr = "Pret obligatoriu";
        $err = 1;
    } else {
        $pret = test_input($_POST["pret"]);
        if (!is_numeric($pret) || $pret < 0) {
            $pretErr = "Pretul nu este valid";
            $err = 1;
        }
    }
    //validare disponibilitate
    if (empty($_POST["disponibilitate"])) {
        $dispErr = "Specifica perioada";
        $err = 1;
    } else {
        $disponibilitate = test_input($_POST["disponibilitate"]);
    }
    //validare descriere
    if (empty($_POST["descriere"])) {
        $descErr = "Descriere obligatorie";
        $err = 1;
    } else {
        $descriere = test_input($_POST["descriere"]);
    }
    //validare imagine
    if (empty($_FILES["imagine"]["name"])) {
        $imgErr = "Selecteaza imagine";
        $err = 1;
    }
    if (empty($_POST["telefon"])) {
        $telefonErr = "Introdu nr tel";
        $err = 1;
    } else {
        $telefon = test_input($_POST["telefon"]);
    }
    //daca err ramane 0 trecem la upload
    if ($err == 0) {
        $target_dir = "images/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = md5(uniqid(time())) . "_" . basename($_FILES['imagine']['name']);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["imagine"]["tmp_name"], $target_file)) {
            if ($masina->adaugaMasina($titlu, $descriere, $pret, $disponibilitate, $target_file, $telefon)) {
                $msg = "<div class='alert alert-succes'>Masina a fost adaugata cu succes</div>";
                $titlu = $pret = $disponibilitate = $descriere = "";
            } else {
                $msg = "<div class='alert alert-danger'>Eroare </div>";
            }
        }

    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Admin - Autorent</title>
    <link rel="stylesheet" href="css/styles.css" />
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
</head>

<body class="bg-light">
    <nav class="navbar navbar-expend-lg navbar-dark bg-dark shadow">
        <div class="container px-4">
            <a class="navbar-brand fw-bold  " href="index.php">Autorent Admin</a>
            <div class="navbar-nav ms-auto align-items-center ">
                <span class="nav-link text-width-50 small me-3">Admin: <?= $_SESSION['myemail'] ?></span>
                <a class="btn btn-sm btn-outline-danger" href="logout.php">Deconectare</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <?= $msg ?>
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-5">
                        <h2 class="text-center mb-4">
                            Adaugare masina
                        </h2>

                        <form action="admin.php" method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Brand si model</label>
                                <input type="text" name="titlu" class="form-control" value="<?= $titlu ?>"
                                    placeholder="Dacia Spring">
                                <span class="error-text"><?= $titluErr ?></span>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Pret/zi (€)</label>
                                    <input type="text" name="pret" class="form-control" value="<?= $pret ?>"
                                        placeholder="20">
                                    <span class="error-text"><?= $pretErr ?></span>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Disponibilitate</label>
                                    <input type="text" name="disponibilitate" class="form-control"
                                        value="<?= $disponibilitate ?>" placeholder="Imediata">
                                    <span class="error-text"><?= $dispErr ?></span>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Descriere si dotari</label>
                                <textarea name="descriere" class="form-control" rows="3"><?= $descriere ?></textarea>
                                <span class="error-text"><?= $descErr ?></span>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Numar de telefon</label>
                                <input type="text" name="telefon" class="form-control" placeholder="0743883143"
                                    required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">Imagine masina</label>
                                <input type="file" name="imagine" class="form-control">
                                <span class="error-text"><?= $imgErr ?></span>
                            </div>
                            <div class="d-grid">
                                <button type="submit" name="upload" class="btn btn-dark btn-lg">Salveaza in baza de
                                    date</button>
                            </div>
                        </form>
                        <div class="container mt-5 pb-5">
                            <div class="card shadow border-0">
                                <div class="card-header bg-dark text-white">
                                    <h5 class="mb-0">Administrare Flota (Editare / Stergere)</h5>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Imagine</th>
                                                <th>Model</th>
                                                <th>Pret</th>
                                                <th class="text-center">Actiuni</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $toate_masinile = $masina->extragereMasini();
                                            while ($car = mysqli_fetch_array($toate_masinile)):
                                                ?>
                                                <tr>
                                                    <td><img src="<?= $car['imagine'] ?>" width="60"
                                                            class="rounded shadow-sm"></td>
                                                    <td><span class="fw-bold"><?= $car['titlu'] ?></span></td>
                                                    <td><?= $car['pret'] ?> €</td>
                                                    <td class="text-center">
                                                        <a href="editare_masina.php?id=<?= $car['id'] ?>"
                                                            class="btn btn-sm btn-warning">
                                                            <i class="bi-pencil"></i> Edit
                                                        </a>
                                                        <a href="admin.php?delete_id=<?= $car['id'] ?>"
                                                            class="btn btn-sm btn-danger"
                                                            onclick="return confirm('Sigur vrei să ștergi această mașină?')">
                                                            <i class="bi-trash"></i> Sterge
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
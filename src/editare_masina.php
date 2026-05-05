<?php
session_start();
// verificare drept acces
if (!isset($_SESSION["myemail"]) || $_SESSION["myemail"] != "admin@autorent.com") {
    header("Location: login.php"); 
    exit();
}

require_once 'clase/bazadate.php';
require_once 'clase/masini.php';

$db = new BazaDate();
$db->connect();
$masina = new Masina($db);
$id=isset($_GET['id']) ? (int)$_GET['id'] :0;
$car = $masina->preluareMasina($id);
if(!$car){
    header("Location:admin.php");
    exit();
}
if (isset($_POST['update'])) {
    $id=(int)$_POST['id'];  
    $title = $_POST['titlu'];
    $price = $_POST['pret'];
    $availability = $_POST['disponibilitate'];
    $description = $_POST['descriere'];
    $phone = $_POST['telefon'];
    $target_file = $car['imagine']; // se pastreaza imaginea by default

    // asta pt incarcare img noua
    if (!empty($_FILES['imagine']['name'])) {
        if (file_exists($car['imagine'])) 
            { 
                unlink($car['imagine']); //sterge img veche
            } 
        $nume_fisier=md5(uniqid(time())) . "_" . $_FILES['imagine']['name'];
        $target_file = "images/" . $nume_fisier;
        if(!move_uploaded_file($_FILES['imagine']['tmp_name'], $target_file)){
            echo "eroare incarcare imagine";
            exit();
        }
        
    }

    if ($masina->actualizareMasina($id, $title, $description, $price, $availability, $target_file, $phone)) {
        header("Location: admin.php?msg=Actualizare reusita");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Editare Mașină - Admin</title>
    <link href="css/styles.css" rel="stylesheet" />
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container px-4">
            <a class="navbar-brand fw-bold" href="admin.php">ADMIN PANEL</a>
            <a class="btn btn-sm btn-outline-light" href="admin.php">Înapoi la Listă</a>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-5">
                        <h2 class="text-center mb-4">Editare: <?= $car['titlu'] ?></h2>
                        
                        <form method="post" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?= $car['id'] ?>">

                            <div class="mb-3">
                                <label class="form-label fw-bold">Marca si model</label>
                                <input type="text" name="titlu" class="form-control" value="<?= htmlspecialchars($car['titlu']) ?>" required>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Preț pe zi (€)</label>
                                    <input type="number" name="pret" class="form-control" value="<?= $car['pret'] ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Disponibilitate</label>
                                    <input type="text" name="disponibilitate" class="form-control" value="<?= htmlspecialchars($car['disponibilitate']) ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Telefon Contact</label>
                                <input type="text" name="telefon" class="form-control" value="<?= htmlspecialchars($car['telefon']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Descriere</label>
                                <textarea name="descriere" class="form-control" rows="4" required><?= htmlspecialchars($car['descriere']) ?></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Imagine Actuală</label>
                                <div class="mb-2 text-center">
                                    <img src="<?= $car['imagine'] ?>" class="rounded shadow-sm" style="max-width: 200px;">
                                </div>
                                <label class="form-label small text-muted">Incarca alta img doar daca vrei</label>
                                <input type="file" name="imagine" class="form-control">
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="update" class="btn btn-warning btn-lg fw-bold">Salvează Modificările</button>
                                <a href="admin.php" class="btn btn-light">Anulează</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
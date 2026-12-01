<?php 
require "database/con_db.php";
// require "database/diagramma.php";
session_start();

if (!isset($_SESSION['lietotajvardsTam'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Insurance - administrēšana</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="shortcut icon" href="../Images/logo.png" type="image/x-icon">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" defer></script>
    <script src="../assets/script-admin.js" defer></script>
    <script src="../assets/diagramma.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <header>
    <img src="../Images/logo.png">
        <nav class="navbar">
            <div class="navigacija">
            <a href="index.php" class="<?php echo ($page == 'galvena' ? 'current' : ''); ?>">Sākums</a>
            <a href="pieteikumi.php" class="<?php echo ($page == 'pieteikumi' ? 'current' : ''); ?>">Pieteikumi</a>
            <a href="polises.php" class="<?php echo ($page == 'polises' ? 'current' : ''); ?>">Polises</a>
            <a href="atlidziba.php" class="<?php echo ($page == 'atlidziba' ? 'current' : ''); ?>">Atlīdzība</a>
            </div>
            <p><?php echo $_SESSION['lietotajvardsTam']; ?><a href="logout.php" class="btn"><i class="fas fa-power-off"></i></a></p>
        </nav>
    </header>

    <p class="svariga-info">Šī sadaļa satur īpaši svarīgus datus, kas būtiski ietekmē sistēmas darbību un drošību. <br> Saglabājiet datus rūpīgi un izvairieties no nevajadzīgām izmaiņām vai dzēšanas. </p>
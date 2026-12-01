<?php
require "con_db.php";


if(isset($_POST['ielogoties'])){
    session_start();

    $lietotajs = htmlspecialchars($_POST['lietotajs']);
    $parole = $_POST['parole'];

    // Sagatavots SQL vaicājums, lai iegūtu lietotāju pēc vārda
    $vaicajums = $savienojums->prepare("SELECT * FROM Apdrosinasana_lietotaji WHERE lietotajvards = ?");
    $vaicajums->bind_param("s", $lietotajs);
    $vaicajums->execute();
    $rezultats = $vaicajums->get_result();
    $lietotajs_info = $rezultats->fetch_assoc();

    if($lietotajs_info && password_verify($parole, $lietotajs_info['parole'])){
        // Uzstādām sesiju veiksmīgas autorizācijas gadījumā
        $_SESSION['lietotajvardsTam'] = $lietotajs_info['lietotajvards'];
        header("Location: ../index.php");
        exit(); // Pārtraucam kodu
    } else {
        // Nepareizs lietotājvārds vai parole
        $_SESSION['pazinojumss'] = "Nepareizs lietotājvārds vai parole";
        header("Location: ../login.php");
        exit();
    }

    $vaicajums->close();
    $savienojums->close();
}
?>
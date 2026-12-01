<?php
require 'con_db.php';

if(isset($_POST['id'])){
    $p_vards = htmlspecialchars($_POST['vards']);
    $p_uzvards = htmlspecialchars($_POST['uzvards']);
    $p_epasts = htmlspecialchars($_POST['epasts']);
    $p_talrunis = htmlspecialchars($_POST['talrunis']);
    $p_statuss = htmlspecialchars($_POST['statuss']);
    $p_pol_id = htmlspecialchars($_POST['id_polise']);
    $id = intval($_POST['id']);
    

    $sql = "UPDATE Apdrosinasana_pieteikumi SET vards = ?, uzvards = ?, epasts = ?, talrunis = ?, statuss = ?, id_polise = ?, izm_datums = NOW() WHERE pieteikums_id = ?";
    $vaicajums = $savienojums->prepare($sql);
    $vaicajums -> bind_param("sssssii", $p_vards, $p_uzvards, $p_epasts, $p_talrunis, $p_statuss, $p_pol_id, $id);

    if($vaicajums->execute()){
        // echo "Veiksmgi dzēsts!";
    }else{
        // echo "Kļūda! ".$savienojums->error;
    }

    $vaicajums->close();
    $savienojums->close();
}
?>
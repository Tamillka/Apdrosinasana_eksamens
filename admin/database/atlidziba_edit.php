<?php
require 'con_db.php';

if(isset($_POST['id'])){
    $p_vards = htmlspecialchars($_POST['vards']);
    $p_uzvards = htmlspecialchars($_POST['uzvards']);
    $p_epasts = htmlspecialchars($_POST['epasts']);
    $p_talrunis = htmlspecialchars($_POST['talrunis']);
    $p_celonis = htmlspecialchars($_POST['celonis']);
    $p_statuss = htmlspecialchars($_POST['statuss']);
    $id = intval($_POST['id']);
    

    $sql = "UPDATE Apdrosinasana_atlidziba SET vards = ?, uzvards = ?, epasts = ?, talrunis = ?, celonis = ?, statuss = ?, izm_datums = NOW() WHERE atlidziba_id = ?";
    $vaicajums = $savienojums->prepare($sql);
    $vaicajums -> bind_param("ssssssi", $p_vards, $p_uzvards, $p_epasts, $p_talrunis, $p_celonis, $p_statuss, $id);

    if($vaicajums->execute()){
        // echo "Veiksmgi dzēsts!";
    }else{
        // echo "Kļūda! ".$savienojums->error;
    }

    $vaicajums->close();
    $savienojums->close();
}
?>
<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Insurance – ielogošana</title>
    <link rel="stylesheet" href="../assets/style_login.css">
    <link rel="shortcut icon" href="../Images/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

    <div class="modal modal-active">
        <div class="modal-box">
                <h2 >Ielogojies sistēmā</h2>
                <?php
                if(isset($_SESSION['pazinojumss'])){
                    echo "<p class='login-notif'>".$_SESSION['pazinojumss']."</p>";
                    unset($_SESSION['pazinojumss']);
                }
 
                ?>
                <form action="database/login_function.php" method="post">
                    
                    <label >Lietotājvārds:</label>
                    <input type="text" name="lietotajs" required>
                    <label>Parole:</label>
                    <input type="password" name="parole" required>
                    
                    <div class="boxbtn">
                    <button type="submit" name="ielogoties"class="btn active">Ielogoties</button>
                    <a href="../index.php">Sākums <i class="fa fa-arrow-right"></i></a>
                    </div>
                </form>
                
        </div>
    </div>
    

</body>
</html>
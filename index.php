<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="shortcut icon" href="Images/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" defer></script>
<script src="assets/script.js" defer></script>
<!-- <script src="assets/script_modals.js" defer></script> -->
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <title>Your insurance</title>
    
</head>
<body>
    
<header>
    <img src="Images/logo.png" alt="Logo">
    <nav class="navbar">
        <div class="navigacija">
            <a href="#sakums">Sākums</a>
            <a href="#parmums">Par mums</a>
            <a href="#polises">Polises</a>
            <a href="#atlidziba">Atlīdzība</a>
            <a href="#kontakti">Kontakti</a>
        </div>
        <button class="dark-mode"><i class="fas fa-moon"></i></button>
        <a href="admin/login.php"><i class="fas fa-user"></i></a>
    </nav>
    <div id="menu-btn" class="fas fa-bars"></div>
   
</header> 

    <section id="sakums">
        <div class="main-container">
                <div class="text">
            <h1> <i class="fa-solid fa-lock big"></i> TAVA APDROŠINĀŠANA</h1>
            <p id="special">Apdrošini sevi un savu ģimeni kopā ar mūsu <span>Tava Apdrošināšana</span> pakalpojumiem!</p>
            <p><i class="fa-solid fa-arrow-down right"></i>Izvēlies kādu no mūsu piedāvātajām polisēm un saņem to pēc iespējas ātrāk!</p>
            <div class="divider"></div>
            <a href="#polises"><button class="btn">Apskatīt polises</button></a>
            </div>
        </div>
    </section>

    <section id="parmums">
    <div class="main-container">
        <div class="block">
            <div class="images">
                <img src="Images/insurance.jpg">
            </div>
            <div class="text">
                <h1>KAS MĒS ESAM?</h1>
                <p id="special"><span>Tava Apdrošināšana</span> ir komanda, kura ņem atbildību par Tavu dzīvi un veselību. <br> Mēs piedāvājām vairākas polises, no kurām vismaz viena varētu būt noderīga tieši Tev.</p>
                <div class="divider"></div>
                <h1>Mūsu mērķi:</h1>
            <p><i class="fa-solid fa-check right"></i> Informēt par jauniem pakalpojumiem, sniedzot konkrēto un aktuālo informāciju</p>
            <p><i class="fa-solid fa-check right"></i> Piedāvāt plašu apdrošināšanas polišu klāstu</p>
            <p><i class="fa-solid fa-check right"></i> Palielināt klientu uzticību, piedāvājot drošas un noderīgas polisas</p>
            </div>
        </div>
    </div>
</section>
<section id="polises">
    <div class="main-container">
        <h1>MŪSU PIEDĀVĀTĀS POLISES</h1>
        <div id="polises-container" class="box-container">
        </div>
    </div>
</section>
    <section id="atlidziba">
    <div class="main-container">
            <div class="block">
                <div class="text">
            <h1> <i class="fa-solid fa-lock"></i> PIETEIC ATLĪDZĪBU</h1>
            <div class="textInfo">
            <i class="fa-solid fa-arrow-down right"></i>
            <p id="special">Pieteicies un saņem atlīdzību par medicīniskajiem pakalpojumiem, automašīnas avārijām vai jebko citu.</p>
            </div>
            <div class="divider"></div>
            <button><a class="btn active" data-target="#modal-atl" >Pieteikt atlīdzību</a></button>
            </div>
            <div class="images">
            <img src="Images/img2.png">
            </div>
            </div>
        </div>
    </section>
    
    <footer id="kontakti">
        <div class="container">
            <div class="box">
                <img src="Images/logo.png">
            </div>
            <div class="box">
                <h2>Kontakti</h2>
                <p><i class="fas fa-phone"></i> +371 29 777 999</p>
                <p><i class="fas fa-envelope"></i> your.insurance@lv</p>
                <p><i class="fa-solid fa-location-dot"></i> Bāriņu iela 16, Liepāja</p>
            </div>

            <div class="box">
                <h2>Sadaļas</h2>
                <a href="#sakums">Sākums</a>
                <a href="#parmums">Par mums</a>
                <a href="#polises">Polises</a>
                <a href="#atlidziba">Atlīdzība</a>
                <a href="admin/login.php">Ielogoties</a>
            </div>
            
            <div class="box">
                <h2>Seko mums</h2>
                <a><i class="fa-brands fa-facebook"></i> Facebook</a>
                <a><i class="fa-brands fa-instagram"></i> Instagram</a>
                <a><i class="fa-brands fa-twitter"></i> Twitter</a>
            </div>
        </div>
        <div class="divider"></div>
        <p>Your Insurance &copy; 2024</p>
    </footer>


    <div class="modal" id="modal-ticket">
    <div class="modal-box">
        <div class="close-modal" data-target="#modal-ticket">
            <i class="fas fa-times"></i>
        </div>
        <div id="polises-info">
            <h2></h2>
            <h3>Ar šo polisi Tu saņemsi sekojošos bonusus:</h3>
            <p id="p1"></p>
            <p id="p2"></p>
            <p id="p3"></p>
        </div>

        <form action="pieteikumi.php" method="POST">
            <div class="formElements">
    <input type="hidden" name="id_polise" id="id_polise">
    <label>Vārds *</label>
    <input type="text" name="vards" required>
    <label>Uzvārds *</label>
    <input type="text" name="uzvards" required>
    <label>E-pasts *</label>
    <input type="email" name="epasts" required>
    <label>Tālrunis *</label>
    <input type="tel" pattern="[0-9]{8}" name="talrunis" required>
    </div>
    <button type="submit" name="nosutit" class="btn active">Iegādāties polisi</button>
</form>
    </div>
</div>


<div class="modal" id="modal-atl">
    <div class="modal-box">
        <div class="close-modal" data-target="#modal-atl">
            <i class="fas fa-times"></i>
        </div>
       <h2>Pieteikt atlīdzību</h2>

        <form action="atlidzibas_piet.php" method="POST">
    <label>Vārds *</label>
    <input type="text" name="vards" required>
    <label>Uzvārds *</label>
    <input type="text" name="uzvards" required>
    <label>E-pasts *</label>
    <input type="email" name="epasts" required>
    <label>Tālrunis *</label>
    <input type="tel" pattern="[0-9]{8}" name="talrunis" required>
    <label>Cēlonis *</label>
    <textarea name="celonis"></textarea>
    <button type="submit" name="confirm" class="btn active">Nosūtīt pieteikumu</button>
</form>
    </div>
</div>

<?php
    if(isset($_SESSION['pazinojums'])):
    ?>
    <div class="modal modal-active" id="modal-message">
        <div class="modal-box">
            <div class="close-modal" data-target="#modal-message">
                <i class="fas fa-times"></i>
            </div>
                <div class="notif">
                    <?php
                   echo $_SESSION['pazinojums'];
                   unset($_SESSION['pazinojums']);
                    ?>
                </div>
        </div>
    </div>
    <?php
    endif;
    ?>


</body>
</html>
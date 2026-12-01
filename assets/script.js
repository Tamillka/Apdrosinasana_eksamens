const dark = document.querySelector(".dark-mode");

// Funkcija tēmas iestatīšanai
function setTheme(textColor, lightTextColor, bg) {
    // Iestatām tekstu krāsas
    document.documentElement.style.setProperty('--text', textColor);
    document.documentElement.style.setProperty('--lightText', lightTextColor);
    document.documentElement.style.setProperty('--bgg', bg);

    // Saglabājam tēmu localStorage
    localStorage.setItem(
        'theme',
        JSON.stringify({ textColor, lightTextColor, bg })
    );
}

// Tumšās un gaišās tēmas dati
const darkTheme = {
    textColor: '#fefefe',
    lightTextColor: '#292929',
    bg: '#292929',
};

const lightTheme = {
    textColor: '#292929',
    lightTextColor: '#fefefe',
    bg: '#fefefe',
};

// Mainīgais, lai uzglabātu pašreizējo tēmu
let isDarkMode = false;

// Pārslēgšanas loģika
dark.addEventListener('click', function () {
    if (isDarkMode) {
        setTheme(lightTheme.textColor, lightTheme.lightTextColor, lightTheme.bg); // Gaišā tēma
    } else {
        setTheme(darkTheme.textColor, darkTheme.lightTextColor, darkTheme.bg); // Tumšā tēma
    }
    isDarkMode = !isDarkMode; // Apgriežam tēmas statusu
});

// Ielādējam saglabāto tēmu, kad lapa ielādējas
document.addEventListener('DOMContentLoaded', function () {
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme) {
        const { textColor, lightTextColor, bg } = JSON.parse(savedTheme);
        setTheme(textColor, lightTextColor, bg);

        // Nosaka, vai pašreizējā tēma ir tumšā
        isDarkMode = textColor === darkTheme.textColor;
    } else {
        // Iestatām sākotnējo tēmu
        setTheme(lightTheme.textColor, lightTheme.lightTextColor, lightTheme.bg);
    }
});


document.addEventListener('DOMContentLoaded', function () {
    // Delegācija, izmantojot closest, lai identificētu klikšķa mērķi
    document.querySelector('#polises-container').addEventListener('click', function (event) {
        if (event.target.classList.contains('fa-plus')) {
            const content = event.target.closest('.box').querySelector('.info');
            content.classList.toggle('visible');
        }
    });
});




$(document).ready(function () {

    function attachModalEvents() {
        let modalBtns = document.querySelectorAll('[data-target]');
        let closeModal = document.querySelectorAll('.close-modal');

        modalBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const modalTarget = document.querySelector(btn.dataset.target);
                modalTarget.classList.add('modal-active');
        
                // Iegūst izvelētas polises id un citus datus
                const poliseId = btn.dataset.id;
                const poliseNosaukums = btn.dataset.nosaukums;
                const poliseBonusi = btn.dataset.bonusi;
                const poliseBonusi1 = btn.dataset.bonusi1;
                const poliseBonusi2 = btn.dataset.bonusi2;
        
                // Aizpilda modāļa informāciju
                const modalInfo = modalTarget.querySelector('#polises-info');
                modalInfo.querySelector('h2').textContent = `Tava izvēlētā polise: ${poliseNosaukums}`;
                modalInfo.querySelector('#p1').textContent = poliseBonusi;
                modalInfo.querySelector('#p2').textContent = poliseBonusi1;
                modalInfo.querySelector('#p3').textContent = poliseBonusi2;
        
                // Iegūst formu un aizpilda slēpto lauku
                document.querySelector('#id_polise').value = poliseId;
            });
        });

        closeModal.forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.querySelector(btn.dataset.target).classList.remove('modal-active');
            });
        });
    }

    fetchPolises();

    function fetchPolises() {
        $.ajax({
            url: 'polises.php',
            type: 'GET',
            success: function (response) {
                const polises = JSON.parse(response);
                let template = "";
                polises.forEach(polise => {
                    template += `
                    <div class='box'>
                        <div class="image">
                            <img src="${polise.bilde}">
                            <div class="info">
                                <p>${polise.apraksts}</p>
                                <h2>${polise.cena} EUR</h2>
                            </div>
                        </div>
                        <div class="content">
                            <h2>${polise.nosaukums}</h2>
                            <button>
                                <a 
                                    class="btn active" 
                                    data-target="#modal-ticket" 
                                    data-id="${polise.id}" 
                                    data-nosaukums="${polise.nosaukums}" 
                                    data-bonusi="${polise.bonusi}"
                                    data-bonusi1="${polise.bonusi1}"
                                    data-bonusi2="${polise.bonusi2}">
                                    Iegādāties polisi
                                </a>
                            </button><br>              
                        </div> 
                        <i class='fas fa-plus'></i>
                    </div>
                    `;
                });
                $('#polises-container').html(template);
                attachModalEvents(); // Reģistrē notikumus dinamiski pievienotajiem elementiem
            },
            error: function () {
                alert("Neizdevās ielādēt datus!");
            }
        });
    }

});


    const menuBtn = document.getElementById('menu-btn');
    const navbar = document.querySelector('.navbar'); 

    menuBtn.onclick = () => {
        navbar.classList.toggle('active'); 
        menuBtn.classList.toggle('fa-times'); 
    }

    window.onscroll = () => {
        navbar.classList.remove('active'); 
        menuBtn.classList.remove('fa-times'); 
    }
  


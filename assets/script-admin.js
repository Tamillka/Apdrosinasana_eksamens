$(document).ready(function(){
    // console.log("jQuery darbojas!");
    let edit = false;

    //PIETEIKUMI POLISĒM
    fetchPieteikumi()

    function fetchPieteikumi() {
        $.ajax({
            url: 'database/pieteikumi_list.php',
            type: 'GET',
            success: function(response) {
                const pieteikumi = JSON.parse(response);
                let template = "";
                pieteikumi.forEach(pieteikums => {
                    template += `
                       <tr piet_ID="${pieteikums.id}">
                           <td>${pieteikums.id}</td>
                           <td>${pieteikums.vards}</td>
                           <td>${pieteikums.uzvards}</td>
                           <td>${pieteikums.epasts}</td>
                           <td>${pieteikums.talrunis}</td>
                           <td>${pieteikums.polise}</td> <!-- Polises nosaukums -->
                           <td>${pieteikums.datums}</td>
                           <td>${pieteikums.statuss}</td>
                           <td>
                               <a class="pieteikums-item btn"> <i class="fa fa-edit"></i></a>
                               <a class="pieteikums-delete btn"> <i class="fa fa-trash"></i></a>
                           </td>
                       </tr>
                    `;
                });
                $('#pieteikumi').html(template);
            },
            error: function() {
                alert("Neizdevās ielādēt datus!");
            }
        });
    }

    function loadPolises(selectedId = null) {
        $.ajax({
            url: 'database/polises_list.php',
            type: 'GET',
            success: function(response) {
                const polises = JSON.parse(response);
                let options = '<option value="" disabled selected>Izvēlieties polisi</option>'; // Pamatopcijas
                polises.forEach(polise => {
                    options += `<option value="${polise.id}">${polise.nosaukums}</option>`;
                });
                $('#polises-select').html(options); // Aizpilda select ar opcijām
                
                // Ja ir nodots izvēlētais ID, uzstāda to
                if (selectedId) {
                    $('#polises-select').val(selectedId);
                }
            },
            error: function() {
                alert("Neizdevās ielādēt polises sarakstu!");
            }
        });
    }
    
    $(document).on('click', '.pieteikums-item', (e) => {
        $(".modal").css('display', 'flex');
    
        const element = $(e.currentTarget).closest('tr');
        const id = $(element).attr('piet_ID');
        console.log(id);
    
        $.post('database/pieteikums_single.php', { id }, (response) => {
            const pieteikums = JSON.parse(response);
            $('#vards').val(pieteikums.vards);
            $('#uzvards').val(pieteikums.uzvards);
            $('#epasts').val(pieteikums.epasts);
            $('#talrunis').val(pieteikums.talrunis);
            $('#statuss').val(pieteikums.statuss);
            $('#piet_ID').val(pieteikums.id);
    
            // Ielādē polises un uzstāda izvēlēto
            loadPolises(pieteikums.id_polise);
    
            edit = true;
    
            // Papildu informācija tikai rediģēšanas režīmā
            if (edit) {
                const footer = `
                    <p>Pieteikums izveidots: ${pieteikums.datums}</p>
                    <p>Pēdējās izmaiņas: ${pieteikums.redigesanas_datums}</p>
                `;
                $('#pieteikuma-informacija').html(footer); // Aizvieto saturu
            }
        });
    });
    
    $(document).on('click', '.close-modal', (e) => {
        $(".modal").hide();
        $('#pieteikumaForma').trigger('reset');
        $('#pieteikuma-informacija').empty();
        edit = false;
    });
    
    $(document).on('click', '#new-btn', (e) => {
        $(".modal").css('display', 'flex');
        loadPolises();
    });
    
    $('#pieteikumaForma').submit(e => {
        e.preventDefault();
        const postData = {
            vards: $('#vards').val(),
            uzvards: $('#uzvards').val(),
            epasts: $('#epasts').val(),
            talrunis: $('#talrunis').val(),
            id_polise: $('#polises-select').val(),
            statuss: $('#statuss').val(),
            id: $('#piet_ID').val(),
        };
    
        const url = !edit ? 'database/pieteikums_add.php' : 'database/pieteikums_edit.php';
        console.log(postData, url);
        $.post(url, postData, () => {
            $(".modal").hide();
            $("#pieteikumaForma").trigger('reset');
            fetchPieteikumi();
            edit = false;
        });
    });


    $(document).on('click', '.pieteikums-delete', (e) =>{
        if(confirm("Vai tiešām vēlies dzēst?")){
            const element = $(e.currentTarget).closest('tr')
            const id = $(element).attr('piet_ID')
            // console.log(id)
            $.post('database/pieteikums_delete.php', {id}, (response) => {
                fetchPieteikumi()

            })
        }

    })


    //POLISES
    
    fetchPolises()

    function fetchPolises() {
        $.ajax({
            url: 'database/polises_list.php',
            type: 'GET',
            success: function(response) {
                const polisees = JSON.parse(response);
                let template = "";
                polisees.forEach(polisee => {
                    template += `
                       <tr pol_ID="${polisee.id}">
                           <td>${polisee.id}</td>
                           <td>${polisee.nosaukums}</td>
                           <td>${polisee.cena} EUR</td>
                          <td> <img src="${polisee.bilde}"> </td>
                           <td>${polisee.datums}</td>
                           
                          <td>
                               <a class="polise-item btn"> <i class="fa fa-edit"></i></a>
                               <a class="polise-delete btn"> <i class="fa fa-trash"></i></a>
                           </td>
                       </tr>
                    `;
                });
                $('#polisess').html(template);
            },
            error: function() {
                alert("Neizdevās ielādēt datus!");
            }
        });
    }

    $(document).on('click', '.polise-item', (e) =>{
        $(".modal").css('display', 'flex')

        const element = $(e.currentTarget).closest('tr')
        const id = $(element).attr('pol_ID')
        // console.log(id)

        $.post('database/polise_single.php', {id}, (response) => {
            const polise = JSON.parse(response);
            $('#nosaukums').val(polise.nosaukums)
            $('#apraksts').val(polise.apraksts)
            $('#bonus1').val(polise.bonus1)
            $('#bonus2').val(polise.bonus2)
            $('#bonus3').val(polise.bonus3)
            $('#cena').val(polise.cena)
            $('#pol_ID').val(polise.id)
            edit = true

            if (edit) {
                const footer = `
                    <p>Polise izveidota: ${polise.datums}</p>
                    <p>Pēdējās izmaiņas: ${polise.redigesanas_datums}</p>
                `;
                $('#polises-informacija').html(footer); // Aizvieto saturu
            }
        })
    })
    $(document).on('click', '#new-btn', (e) =>{
        $(".modal").css('display', 'flex')

    })
    $(document).on('click', '.close-modal', (e) =>{
        $(".modal").hide()
        $('#polisesForma').trigger('reset')
        edit = false

    })

    $('#polisesForma').submit(e => {
        e.preventDefault();
    
        // Izveidojam FormData objektu, lai iekļautu failu
        const formData = new FormData(document.getElementById('polisesForma'));
    
        const url = !edit ? 'database/polise_add.php' : 'database/polise_edit.php';
    
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false, // Nepārveido datus
            contentType: false, // Neuzstāda satura tipu, ļaujot pārlūkam ģenerēt robežas
            success: () => {
                $(".modal").hide();
                $("#polisesForma").trigger('reset');
                fetchPolises();
                edit = false;
            },
            error: (xhr, status, error) => {
                console.error("Kļūda:", error);
            }
        });
    });

    $(document).on('click', '.polise-delete', (e) =>{
        if(confirm("Vai tiešām vēlies dzēst?")){
            const element = $(e.currentTarget).closest('tr')
            const id = $(element).attr('pol_ID')
            // console.log(id)
            $.post('database/polise_delete.php', {id}, (response) => {
                fetchPolises()

            })
        }
    })


    //ATLIDZIBAS PIETEIKUMI

    fetchAtlidzibas()

    function fetchAtlidzibas(){
        $.ajax({
            url: 'database/atlidzibas_list.php',
            type: 'GET',
            success: function(response){
                const atlidzibas = JSON.parse(response)
                let template = ""
                atlidzibas.forEach(atlidziba => {
                    template += `
                       <tr atl_ID="${atlidziba.id}">
                       <td>${atlidziba.id}</td>
                       <td>${atlidziba.vards}</td>
                       <td>${atlidziba.uzvards}</td>
                       <td>${atlidziba.epasts}</td>
                       <td>${atlidziba.talrunis}</td>
                       <td>${atlidziba.celonis}</td>
                       <td>${atlidziba.statuss}</td>
                       <td>${atlidziba.datums}</td>
                       <td>
                       <a class="atlidziba-item btn"> <i class="fa fa-edit"></i></a>
                       <a class="atlidziba-delete btn"> <i class="fa fa-trash"></i></a>
                       </td>
                       </tr>
                    `
                })
                $('#atlidzibas').html(template)

            },
            error: function(){
                alert("Neizdevās ielādēt datus!")
            }
        })
    }

    $(document).on('click', '.atlidziba-item', (e) => {
        $(".modal").css('display', 'flex');
    
        const element = $(e.currentTarget).closest('tr');
        const id = $(element).attr('atl_ID');
        console.log(id);
    
        $.post('database/atlidziba_single.php', { id }, (response) => {
            const atlidziba = JSON.parse(response);
            $('#vards').val(atlidziba.vards);
            $('#uzvards').val(atlidziba.uzvards);
            $('#epasts').val(atlidziba.epasts);
            $('#talrunis').val(atlidziba.talrunis);
            $('#celonis').val(atlidziba.celonis);
            $('#statuss').val(atlidziba.statuss);
            $('#atl_ID').val(atlidziba.id); 
            edit = true;
    
            // Papildu informācija tikai rediģēšanas režīmā
            if (edit) {
                const footer = `
                    <p>Pieteikums izveidots: ${atlidziba.datums}</p>
                    <p>Pēdējās izmaiņas: ${atlidziba.redigesanas_datums}</p>
                `;
                $('#atlidzibas-informacija').html(footer); // Aizvieto saturu
            }
        });
    });
    
    $(document).on('click', '.close-modal', (e) => {
        $(".modal").hide();
        $('#atlidzibasForma').trigger('reset');
        $('#atlidzibas-informacija').empty();
        edit = false;
    });
    
    $(document).on('click', '#new-btn', (e) => {
        $(".modal").css('display', 'flex');
        loadPolises();
    });
    
    $('#atlidzibasForma').submit(e => {
        e.preventDefault();
        const postData = {
            vards: $('#vards').val(),
            uzvards: $('#uzvards').val(),
            epasts: $('#epasts').val(),
            talrunis: $('#talrunis').val(),
            celonis: $('#celonis').val(),
            statuss: $('#statuss').val(),
            id: $('#atl_ID').val(),
        };
    
        const url = !edit ? 'database/atlidziba_add.php' : 'database/atlidziba_edit.php';
        console.log(postData, url);
        $.post(url, postData, () => {
            $(".modal").hide();
            $("#atlidzibasForma").trigger('reset');
            fetchAtlidzibas();
            edit = false;
        });
    });


    $(document).on('click', '.atlidziba-delete', (e) =>{
        if(confirm("Vai tiešām vēlies dzēst?")){
            const element = $(e.currentTarget).closest('tr')
            const id = $(element).attr('atl_ID')
            $.post('database/atlidziba_delete.php', {id}, (response) => {
                fetchAtlidzibas()

            })
        }

    })


 })








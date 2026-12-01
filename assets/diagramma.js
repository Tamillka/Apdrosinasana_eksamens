 //diagrammaaaaaaa
 const labels = chartData.map(row => row.datuma_diena); 
 const values = chartData.map(row => row.pieteikumu_skaits); 
 
 // Diagrammas konfigurācija
 const ctx = document.getElementById('pieteikumuDiagramma').getContext('2d');
 const myChart = new Chart(ctx, {
     type: 'line', 
     data: {
         labels: labels, // Ass "x" vērtības (datumi)
         datasets: [{
             label: ' Pieteikumu skaits', 
             data: values, // Ass "y" vērtības (skaits)
             backgroundColor: '#cbfac0dd', 
             borderColor: '#109212', 
             borderWidth: 2,
             fill: true, 
             tension: 0.2 
         }]
     },
     options: {
         responsive: true,
         plugins: {
             legend: {
                 display: false 
             },
             tooltip: {
                 enabled: true 
             }
         },
         scales: {
             x: {
                 grid: {
                     display: false 
                 }
             },
             y: {
                 beginAtZero: true, 
                 ticks: {
                     stepSize: 1, 
                     callback: function(value) {
                         return Number.isInteger(value) ? value : ''; 
                     }
                 }
             }
         }
     }
 
 });
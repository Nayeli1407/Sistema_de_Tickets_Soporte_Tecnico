        // Gráfico Doughnut
        const ctxDoughnut = document.getElementById('doughnutChart').getContext('2d');
        new Chart(ctxDoughnut, {
            type: 'doughnut',
            data: {
                labels: ['Administradores', 'Clientes', 'Invitados'],
                datasets: [{
                    data: [12, 65, 23],
                    backgroundColor: ['#D98324', '#443627', '#f5c6a5']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });

        // Gráfico de Barras
        const ctxBar = document.getElementById('barChart').getContext('2d');
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
                datasets: [{
                    label: 'Ventas',
                    data: [5000, 8000, 6500, 9000, 7000, 8500],
                    backgroundColor: '#D98324'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

               // Calendario con FullCalendar
        document.addEventListener('DOMContentLoaded', function () {
            const calendarEl = document.getElementById('calendar');
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'es',
                height: 500,
                events: [
                    { title: 'Reunión', start: '2025-05-25' },
                    { title: 'Lanzamiento', start: '2025-05-28' }
                ]
            });
            calendar.render();
        });
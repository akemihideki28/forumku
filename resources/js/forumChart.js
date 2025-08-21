import Chart from 'chart.js/auto';

document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('threadChart');
    
    new Chart(ctx, {
        type: 'bar', // Jenis chart
        data: {
            labels: ['Diskusi 1', 'Diskusi 2', 'Diskusi 3', 'Diskusi 4'],
            datasets: [{
                label: 'Jumlah Komentar',
                data: [15, 20, 10, 25], // Data contoh
                backgroundColor: [
                    '#FF6384',
                    '#36A2EB',
                    '#FFCE56',
                    '#4BC0C0'
                ],
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Thread Populer'
                }
            }
        }
    });
});
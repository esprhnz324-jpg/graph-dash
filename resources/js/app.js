import './bootstrap';

import Alpine from 'alpinejs';

import './bootstrap';
import Chart from 'chart.js/auto';

document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('testChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Red', 'Blue', 'Yellow'],
            datasets: [{
                label: 'Status Check',
                data: [12, 19, 3],
            }]
        },
    });
});

// Make Chart globally available
window.Chart = Chart;


window.Alpine = Alpine;

Alpine.start();

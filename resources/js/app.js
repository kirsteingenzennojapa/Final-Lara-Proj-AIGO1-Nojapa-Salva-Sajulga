import './bootstrap';

import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.querySelector('#appointmentChart');
    if (!canvas || !window.appointmentChartData) {
        return;
    }

    const data = window.appointmentChartData;
    const values = [data.pending, data.confirmed, data.completed, data.cancelled];

    new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Confirmed', 'Completed', 'Cancelled'],
            datasets: [{
                data: values,
                backgroundColor: ['#F59E0B', '#2563EB', '#10B981', '#EF4444'],
                borderWidth: 0,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' },
            },
        },
    });
});

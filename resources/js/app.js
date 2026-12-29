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
    const total = values.reduce((sum, value) => sum + value, 0);

    new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Confirmed', 'Completed', 'Cancelled'],
            datasets: [{
                data: values,
                backgroundColor: ['#F59E0B', '#2563EB', '#22C55E', '#EF4444'],
                borderWidth: 2,
                borderColor: '#FFFFFF',
            }],
        },
        plugins: [{
            id: 'appointmentCenterLabel',
            beforeDraw(chart) {
                const { ctx, chartArea } = chart;
                if (!chartArea) {
                    return;
                }

                const centerX = (chartArea.left + chartArea.right) / 2;
                const centerY = (chartArea.top + chartArea.bottom) / 2;
                ctx.save();
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillStyle = '#1E293B';
                ctx.font = '700 24px Figtree, sans-serif';
                ctx.fillText(String(total), centerX, centerY - 7);
                ctx.fillStyle = '#64748B';
                ctx.font = '12px Figtree, sans-serif';
                ctx.fillText('Appointments', centerX, centerY + 15);
                ctx.restore();
            },
        }],
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '72%',
            plugins: {
                legend: { display: false },
                tooltip: { enabled: total > 0 },
            },
        },
    });
});

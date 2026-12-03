import Chart from 'chart.js/auto';

const canvas = document.querySelector('#borrowing-activity-chart');
const chartData = document.querySelector('#borrowing-activity-data');

if (canvas && chartData) {
    const activity = JSON.parse(chartData.textContent);
    const lastIndex = activity.length - 1;

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: activity.map((month) => month.label),
            datasets: [{
                label: 'Jumlah pengajuan',
                data: activity.map((month) => month.count),
                backgroundColor: activity.map((month, index) => (
                    index === lastIndex ? '#f3b54b' : 'rgba(243, 181, 75, 0.28)'
                )),
                borderRadius: 6,
                borderSkipped: false,
                maxBarThickness: 44,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
                },
            },
            scales: {
                x: {
                    grid: {
                        display: false,
                    },
                    ticks: {
                        color: '#696f6b',
                    },
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#e0e3e4',
                    },
                    ticks: {
                        color: '#696f6b',
                        precision: 0,
                        stepSize: 1,
                    },
                },
            },
        },
    });
}

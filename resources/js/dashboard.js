import {
    ArcElement,
    BarController,
    BarElement,
    CategoryScale,
    Chart,
    DoughnutController,
    Legend,
    LinearScale,
    Tooltip,
} from 'chart.js';

Chart.register(ArcElement, BarController, BarElement, CategoryScale, DoughnutController, Legend, LinearScale, Tooltip);
Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
Chart.defaults.color = '#6b7280';
Chart.defaults.maintainAspectRatio = false;

const orange = '#ea580c';
const paleOrange = '#fdba74';
const facultyColors = ['#257de0', '#f47230', '#00b894', '#f2a600', '#ee7fac', '#008a17', '#6a4ce2', '#ec4647'];
const countAxis = { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f3f4f6' }, border: { display: false } };
const labelAxis = { grid: { display: false } };

function drawChart(id, buildConfig) {
    const canvas = document.getElementById(id);

    if (canvas) {
        const labels = JSON.parse(canvas.dataset.labels).map(String);
        const counts = JSON.parse(canvas.dataset.counts);
        new Chart(canvas, buildConfig(labels, counts, canvas.dataset.selected));
    }
}

function barConfig(labels, counts, colors, isHorizontal) {
    return {
        type: 'bar',
        data: {
            labels,
            datasets: [{ label: 'Jumlah prestasi', data: counts, backgroundColor: colors, borderRadius: 4, maxBarThickness: 56 }],
        },
        options: {
            indexAxis: isHorizontal ? 'y' : 'x',
            plugins: { legend: { display: false } },
            scales: isHorizontal ? { x: countAxis, y: labelAxis } : { x: labelAxis, y: countAxis },
        },
    };
}

drawChart('chart-year', (labels, counts, selectedYear) => {
    const colors = labels.map((year) => (!selectedYear || year === selectedYear ? orange : paleOrange));

    return barConfig(labels, counts, colors, false);
});

drawChart('chart-level', (labels, counts) => barConfig(labels, counts, orange, true));

drawChart('chart-faculty', (labels, counts) => ({
    type: 'doughnut',
    data: {
        labels: labels.map((label, index) => `${label} (${counts[index]})`),
        datasets: [{ data: counts, backgroundColor: facultyColors, borderColor: '#ffffff', borderWidth: 2 }],
    },
    options: {
        cutout: '60%',
        plugins: {
            legend: { position: window.innerWidth < 640 ? 'bottom' : 'right', labels: { boxWidth: 12 } },
            tooltip: { callbacks: { label: (item) => ` ${item.label}` } },
        },
    },
}));

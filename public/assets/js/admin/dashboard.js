const data = JSON.parse(document.querySelector('[data-chart-data]')?.textContent || '{}');

const formatStatusLabel = (key) => {
    const map = {
        selesai: 'Selesai',
        diproses: 'Diproses',
        diterima: 'Diterima',
        baru: 'Baru',
    };
    const cleaned = String(key).replaceAll('_', ' ').trim();
    return map[cleaned.toLowerCase()] || (cleaned.charAt(0).toUpperCase() + cleaned.slice(1));
};

const canvas = document.getElementById('trend-chart');

if (canvas && window.Chart && Array.isArray(data.trend)) {
    new Chart(canvas, {
        type: 'line',
        data: {
            labels: data.trend.map((p) => p.label),
            datasets: [
                {
                    label: 'Laporan masuk',
                    data: data.trend.map((p) => p.masuk),
                    borderColor: '#059669',
                    backgroundColor: '#05966918',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                    pointBackgroundColor: '#059669',
                },
                {
                    label: 'Laporan selesai',
                    data: data.trend.map((p) => p.selesai),
                    borderColor: '#2563eb',
                    backgroundColor: '#2563eb14',
                    borderWidth: 2.5,
                    fill: false,
                    tension: 0.35,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                    pointBackgroundColor: '#2563eb',
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'nearest',
                axis: 'xy',
                intersect: true,
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                    },
                },
            },
            plugins: {
                legend: {
                    position: 'bottom',
                },
                tooltip: {
                    mode: 'nearest',
                    intersect: true,
                    backgroundColor: '#0f172a',
                    titleColor: '#f8fafc',
                    bodyColor: '#f8fafc',
                    padding: 10,
                    cornerRadius: 8,
                },
            },
        },
    });
}

const donut = document.getElementById('category-chart');

if (donut && window.Chart && data.statuses && typeof data.statuses === 'object' && Object.keys(data.statuses).length) {
    new Chart(donut, {
        type: 'doughnut',
        data: {
            labels: Object.keys(data.statuses).map(formatStatusLabel),
            datasets: [
                {
                    data: Object.values(data.statuses),
                    backgroundColor: ['#059669', '#2563eb', '#d97706', '#64748b'],
                    borderColor: '#ffffff',
                    borderWidth: 2,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: {
                    position: 'bottom',
                },
                tooltip: {
                    backgroundColor: '#0f172a',
                    titleColor: '#f8fafc',
                    bodyColor: '#f8fafc',
                    padding: 10,
                    cornerRadius: 8,
                },
            },
        },
    });
}

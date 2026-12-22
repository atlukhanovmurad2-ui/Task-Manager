'use strict';
if (typeof Chart !== 'undefined') {
    const colors = ['#8e7da5', '#8651c5', '#23845b', '#b85850', '#b492dc', '#50218a'];
    for (const canvas of document.querySelectorAll('canvas[data-chart]')) {
        const frame = canvas.parentElement;
        try {
            const rows = JSON.parse(canvas.dataset.chart);
            const doughnut = canvas.dataset.kind === 'status';
            frame.hidden = false;
            new Chart(canvas, {
                type: doughnut ? 'doughnut' : 'bar',
                data: {
                    labels: rows.map(row => row.name),
                    datasets: [{
                        label: 'Tasks',
                        data: rows.map(row => row.count),
                        backgroundColor: doughnut ? rows.map((_, i) => colors[i % colors.length]) : '#8651c5',
                        borderRadius: doughnut ? 0 : 4,
                        borderWidth: doughnut ? 2 : 0,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    color: '#645675',
                    maintainAspectRatio: false,
                    animation: false,
                    indexAxis: canvas.dataset.kind === 'tag' ? 'y' : 'x',
                    plugins: { legend: { display: doughnut, position: 'bottom' } },
                    ...(doughnut ? {} : {
                        scales: canvas.dataset.kind === 'tag'
                            ? { x: { beginAtZero: true, ticks: { precision: 0 } } }
                            : { y: { beginAtZero: true, ticks: { precision: 0 } } }
                    })
                }
            });
        } catch (error) {
            frame.hidden = true;
            console.warn('Chart unavailable.');
        }
    }
}

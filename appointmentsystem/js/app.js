document.addEventListener('DOMContentLoaded', () => {
    const root = document.documentElement;
    const savedTheme = localStorage.getItem('cdg-theme') || 'light';
    root.dataset.theme = savedTheme;

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
            localStorage.setItem('cdg-theme', root.dataset.theme);
        });
    });

    document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            document.querySelector('.app-sidebar')?.classList.toggle('open');
        });
    });

    const clock = document.querySelector('[data-live-clock]');
    if (clock) {
        const tick = () => {
            clock.textContent = new Intl.DateTimeFormat('en-PH', {
                dateStyle: 'medium',
                timeStyle: 'short',
                hour12: true,
            }).format(new Date());
        };
        tick();
        setInterval(tick, 1000);
    }

    document.querySelectorAll('[data-live-search]').forEach((input) => {
        const target = document.querySelector(input.dataset.liveSearch);
        input.addEventListener('input', () => {
            const query = input.value.toLowerCase();
            target?.querySelectorAll('tbody tr').forEach((row) => {
                row.style.display = row.innerText.toLowerCase().includes(query) ? '' : 'none';
            });
        });
    });

    document.querySelectorAll('[data-print]').forEach((button) => {
        button.addEventListener('click', () => window.print());
    });

    document.querySelectorAll('[data-counter]').forEach((el) => {
        const target = Number(el.dataset.counter || el.textContent);
        let current = 0;
        const step = Math.max(1, Math.ceil(target / 32));
        const timer = setInterval(() => {
            current += step;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            el.textContent = current.toLocaleString();
        }, 22);
    });

    document.querySelectorAll('[data-chart]').forEach((canvas) => {
        if (!window.Chart) return;
        const labels = JSON.parse(canvas.dataset.labels || '[]');
        const values = JSON.parse(canvas.dataset.values || '[]');
        new Chart(canvas, {
            type: canvas.dataset.chart,
            data: {
                labels,
                datasets: [{
                    label: canvas.dataset.title || 'Appointments',
                    data: values,
                    borderColor: '#335cff',
                    backgroundColor: ['#335cff', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4'],
                    tension: .36,
                    fill: canvas.dataset.chart === 'line',
                }],
            },
            options: {
                responsive: true,
                plugins: { legend: { display: canvas.dataset.chart !== 'line' } },
                scales: canvas.dataset.chart === 'doughnut' ? {} : { y: { beginAtZero: true } },
            },
        });
    });
});

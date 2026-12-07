window.__analyticsSwitchTable = function (tableName, key) {
    document.querySelectorAll('[data-analytics-table="' + tableName + '"]')
        .forEach(el => {
            el.style.display =
                el.getAttribute('data-analytics-key') === key
                    ? ''
                    : 'none';
        });
};

(function initSalesChart() {
    if (!window.__analyticsSalesPayload || !window.Chart) {
        return;
    }

    const payload = window.__analyticsSalesPayload;
    const currencies = payload.currencies || {};

    const select = document.getElementById('salesCurrencySelect');
    const canvas = document.getElementById('salesChart');

    if (!select || !canvas) return;

    let chart = null;

    function render(key) {
        const row = currencies[key];
        if (!row) return;

        const series = row.series || [];

        const labels = series.map(p => p.label);
        const totals = series.map(p => Number(p.total || 0));
        const orders = series.map(p => Number(p.orders || 0));

        if (chart) {
            chart.destroy();
        }

        chart = new Chart(canvas.getContext('2d'), {
            type: 'line',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Оборот',
                        data: totals,
                        tension: 0.3,
                    },
                    {
                        label: 'Заказы',
                        data: orders,
                        tension: 0.3,
                    }
                ]
            },
            options: {
                responsive: true,
                interaction: {
                    mode: 'index',
                    intersect: false,
                }
            }
        });
    }

    select.addEventListener('change', () => render(select.value));
    render(select.value);
})();

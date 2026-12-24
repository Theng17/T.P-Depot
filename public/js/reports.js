if (window.Chart) { Chart.defaults.font.size = 14; Chart.defaults.font.family = "'Kantumruy Pro', sans-serif"; }
document.addEventListener("DOMContentLoaded", function () {
    const data = window.REPORT_DATA;
    const money = (n) => "$" + Number(n || 0).toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    // ===== Revenue Overview: Sales vs Profit (area) =====
    const trendCtx = document.getElementById("trendChart");
    if (trendCtx && data.trend) {
        const ctx = trendCtx.getContext("2d");
        const salesGradient = ctx.createLinearGradient(0, 0, 0, 300);
        salesGradient.addColorStop(0, "rgba(99,102,241,0.35)");
        salesGradient.addColorStop(1, "rgba(99,102,241,0)");
        const profitGradient = ctx.createLinearGradient(0, 0, 0, 300);
        profitGradient.addColorStop(0, "rgba(16,185,129,0.3)");
        profitGradient.addColorStop(1, "rgba(16,185,129,0)");

        new Chart(trendCtx, {
            type: "line",
            data: {
                labels: data.trend.labels,
                datasets: [
                    {
                        label: "ការលក់",
                        data: data.trend.revenue,
                        borderColor: "#6366f1",
                        backgroundColor: salesGradient,
                        pointBackgroundColor: "#6366f1",
                        pointBorderColor: "#fff",
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.35,
                    },
                    {
                        label: "ប្រាក់ចំណេញ",
                        data: data.trend.profit,
                        borderColor: "#10b981",
                        backgroundColor: profitGradient,
                        pointBackgroundColor: "#10b981",
                        pointBorderColor: "#fff",
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.35,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: "index", intersect: false },
                plugins: {
                    legend: {
                        position: "top",
                        align: "end",
                        labels: { color: "#94a3b8", boxWidth: 10, boxHeight: 10, usePointStyle: true },
                    },
                    tooltip: {
                        callbacks: {
                            label: (c) => ` ${c.dataset.label}: ${money(c.raw)}`,
                        },
                    },
                },
                scales: {
                    x: {
                        ticks: { color: "#64748b" },
                        grid: { color: "#2a3647" },
                    },
                    y: {
                        ticks: { color: "#64748b", callback: (v) => "$" + v.toLocaleString() },
                        grid: { color: "#2a3647" },
                        beginAtZero: true,
                    },
                },
            },
        });
    }

    // ===== Split of Revenue by Category (donut + center total) =====
    const catCtx = document.getElementById("categoryChart");
    if (catCtx && data.category && data.category.labels.length) {
        const colors = ["#6366f1", "#10b981", "#f43f5e", "#f59e0b", "#475569"];
        const total = data.category.total || data.category.values.reduce((a, b) => a + b, 0);

        const centerTextPlugin = {
            id: "centerText",
            beforeDraw(chart) {
                const { ctx, chartArea } = chart;
                if (!chartArea) return;
                const x = (chartArea.left + chartArea.right) / 2;
                const y = (chartArea.top + chartArea.bottom) / 2;
                ctx.save();
                ctx.textAlign = "center";
                ctx.textBaseline = "middle";
                ctx.fillStyle = "#64748b";
                ctx.font = "11px 'Kantumruy Pro', sans-serif";
                ctx.fillText("ចំណូលសរុប", x, y - 10);
                ctx.fillStyle = "#e2e8f0";
                ctx.font = "bold 16px 'Kantumruy Pro', sans-serif";
                ctx.fillText(money(total), x, y + 10);
                ctx.restore();
            },
        };

        new Chart(catCtx, {
            type: "doughnut",
            data: {
                labels: data.category.labels,
                datasets: [
                    {
                        data: data.category.values,
                        backgroundColor: colors,
                        borderWidth: 0,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: "70%",
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (c) => {
                                const pct = total > 0 ? Math.round((c.raw / total) * 100) : 0;
                                return ` ${c.label}: ${money(c.raw)} (${pct}%)`;
                            },
                        },
                    },
                },
            },
            plugins: [centerTextPlugin],
        });

        // Custom legend with percentages
        const legend = document.getElementById("donutLegend");
        if (legend) {
            legend.innerHTML = data.category.labels
                .map((label, i) => {
                    const pct = total > 0 ? Math.round((data.category.values[i] / total) * 100) : 0;
                    return `<div class="legend-item">
                        <span class="legend-dot" style="background:${colors[i % colors.length]}"></span>
                        <span class="legend-label">${label}</span>
                        <span class="legend-pct">${pct}%</span>
                    </div>`;
                })
                .join("");
        }
    }
});

if (window.Chart) { Chart.defaults.font.size = 14; Chart.defaults.font.family = "'Kantumruy Pro', sans-serif"; }
document.addEventListener("DOMContentLoaded", function () {
    const chartData = window.dashboardChartData || { outflow: {}, stockAllocation: {} };
    const weekly = chartData.outflow?.weekly || { labels: [], data: [] };
    const monthly = chartData.outflow?.monthly || { labels: [], data: [] };
    const weeklyData = weekly.data;
    const monthlyData = monthly.data;
    const labels = weekly.labels;
    const monthLabels = monthly.labels;

    const outflowCtx = document.getElementById("outflowChart");
    let outflowChart;

    if (outflowCtx) {
        const ctx = outflowCtx.getContext("2d");
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, "rgba(249,115,22,0.3)");
        gradient.addColorStop(1, "rgba(249,115,22,0)");

        outflowChart = new Chart(outflowCtx, {
            type: "line",
            data: {
                labels: labels,
                datasets: [
                    {
                        label: "ចំនួនបានលក់",
                        data: weeklyData,
                        borderColor: "#f97316",
                        backgroundColor: gradient,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: "#f97316",
                        pointBorderColor: "#fff",
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: "index", intersect: false },
                plugins: {
                    legend: {
                        display: true,
                        position: "top",
                        align: "end",
                        labels: { color: "#94a3b8", boxWidth: 10, boxHeight: 10 },
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ` Quantity Sold: ${ctx.formattedValue}`,
                        },
                    },
                },
                scales: {
                    y: {
                        grid: { color: "rgba(42,54,71,0.5)" },
                        ticks: { color: "#64748b" },
                        beginAtZero: true,
                        title: { display: true, text: "Qty", color: "#64748b" },
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: "#64748b" },
                    },
                },
            },
        });
    }

    document.querySelectorAll(".toggle-btn").forEach(function (btn) {
        btn.addEventListener("click", function () {
            document
                .querySelectorAll(".toggle-btn")
                .forEach((b) => b.classList.remove("active"));
            btn.classList.add("active");
            if (!outflowChart) return;
            if (btn.dataset.period === "monthly") {
                outflowChart.data.labels = monthLabels;
                outflowChart.data.datasets[0].data = monthlyData;
            } else {
                outflowChart.data.labels = labels;
                outflowChart.data.datasets[0].data = weeklyData;
            }
            outflowChart.update();
        });
    });

    const allocationCtx = document.getElementById("allocationChart");
    if (allocationCtx) {
        const allocation = chartData.stockAllocation || { labels: [], data: [] };
        const palette = ["#f97316", "#1e3a5f", "#10b981", "#475569", "#a855f7", "#0ea5e9"];
        new Chart(allocationCtx, {
            type: "doughnut",
            data: {
                labels: allocation.labels,
                datasets: [
                    {
                        data: allocation.data,
                        backgroundColor: allocation.labels.map((_, i) => palette[i % palette.length]),
                        borderWidth: 0,
                    },
                ],
            },
            options: {
                responsive: true,
                cutout: "70%",
                plugins: { legend: { display: false } },
            },
        });
    }

    const trackBtn = document.querySelector(".track-btn");
    if (trackBtn) {
        trackBtn.addEventListener("click", function () {
            window.location.href = "/shipments";
        });
    }

    // ===== Notification bell dropdown =====
    const bellBtn = document.getElementById("bellBtn");
    const notifDropdown = document.getElementById("notifDropdown");
    if (bellBtn && notifDropdown) {
        bellBtn.addEventListener("click", function (e) {
            e.stopPropagation();
            notifDropdown.classList.toggle("open");
        });
        document.addEventListener("click", function (e) {
            if (!notifDropdown.contains(e.target) && e.target !== bellBtn) {
                notifDropdown.classList.remove("open");
            }
        });
    }
});

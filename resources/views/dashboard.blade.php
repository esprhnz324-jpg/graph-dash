<!DOCTYPE html>
<html>
<head>
    <title>Graph Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-900 to-slate-700 min-h-screen p-10">

    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8 text-center">
            <h1 class="text-4xl font-extrabold text-white tracking-wide">📊 Sales Dashboard</h1>
            <p class="text-slate-400 mt-2">Monthly Revenue Overview</p>
        </div>

        <!-- Chart Card -->
        <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-8 shadow-2xl">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-white">Total Sales ($)</h2>
                <span class="bg-teal-500 text-white text-xs px-3 py-1 rounded-full">2025</span>
            </div>
            <canvas id="salesChart"></canvas>
        </div>

        <!-- Footer -->
        <p class="text-center text-slate-500 mt-6 text-sm">Graph Dash &copy; 2025</p>
    </div>

    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');
        const labels = @json($labels);
        const data = @json($data);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Sales ($)',
                    data: data,
                    borderColor: 'rgb(45, 212, 191)',
                    backgroundColor: 'rgba(45, 212, 191, 0.15)',
                    pointBackgroundColor: 'rgb(45, 212, 191)',
                    pointRadius: 6,
                    pointHoverRadius: 9,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: { color: 'white' }
                    }
                },
                scales: {
                    x: {
                        ticks: { color: 'rgba(255,255,255,0.7)' },
                        grid: { color: 'rgba(255,255,255,0.05)' }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { color: 'rgba(255,255,255,0.7)' },
                        grid: { color: 'rgba(255,255,255,0.05)' }
                    }
                }
            }
        });
    </script>
</body>
</html>
<?php
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik</title>
    <!-- Panggil file CSS -->
    <link rel="stylesheet" href="stylee.css">
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="card">
        <h3>Statistik Pendaftar (7 Hari Terakhir)</h3>
        <div id="chart-container">
            <canvas id="chartPendaftar"></canvas>
        </div>
    </div>

    <script>
        async function loadStats(){
            const res = await fetch('get_stats.php');
            const data = await res.json();
            const ctx = document.getElementById('chartPendaftar').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Jumlah Pendaftar',
                        data: data.data,
                        backgroundColor: 'rgba(54,162,235,0.6)'
                    }]
                },
                options: { responsive:true, maintainAspectRatio:false }
            });
        }
        loadStats();
    </script>
</body>
</html>

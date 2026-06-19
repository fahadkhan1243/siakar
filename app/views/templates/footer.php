</div> <!-- Tutup Container Fluid p-4 dari sidebar.php -->
</div> <!-- Tutup Div ID Content dari sidebar.php -->
</div> <!-- Tutup Div ID Wrapper dari header.php -->

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js Engine -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- SweetAlert2 Utility -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // JS: Animasi Toggle Sidebar
    const sidebarCollapse = document.getElementById('sidebarCollapse');
    if (sidebarCollapse) {
        sidebarCollapse.addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('active');
        });
    }

    // Validasi Jika Terdapat Elemen Grafik Mingguan Sebelum Memuat Chart.js
    const ctxWeekly = document.getElementById('weeklyChart');
    if (ctxWeekly) {
        const chartLabels = <?= json_encode($data['grafik_mingguan']['labels'] ?? []); ?>;
        const chartData = <?= json_encode($data['grafik_mingguan']['data'] ?? []); ?>;

        new Chart(ctxWeekly, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Jumlah Karyawan Hadir',
                    data: chartData,
                    borderColor: '#10b981', // Emerald Green
                    backgroundColor: 'rgba(16, 185, 129, 0.08)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#10b981',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#64748b',
                            font: {
                                family: 'Poppins',
                                size: 11
                            }
                        },
                        grid: {
                            color: 'rgba(148, 163, 184, 0.08)'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#64748b',
                            font: {
                                family: 'Poppins',
                                size: 11
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
</script>
</body>
</html>
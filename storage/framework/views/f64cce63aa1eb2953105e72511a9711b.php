<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | SI-RITA</title>
    <link rel="icon" href="<?php echo e(asset('img/logo.png')); ?>" type="image/png">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="<?php echo e(asset('css/statisik.css')); ?>">
</head>

<body>
    <?php $__env->startSection('content'); ?>
        <h1>Statistik <?php echo e(ucfirst($lokasi)); ?></h1>

        <div class="chart-container">
            <!-- Grafik Bulanan -->
            <div class="chart-box">
                <h2>Grafik Berdasarkan Bulan</h2>
                <canvas id="monthlyChart"></canvas>
                <table id="monthlyTable">
                    <thead>
                        <tr>
                            <th>Bulan</th>
                            <th>Jumlah</th>
                            <th>Persentase</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
            <!-- Grafik Mingguan -->
            <div class="chart-box">
                <h2>Grafik Berdasarkan Hari</h2>
                <canvas id="weeklyChart"></canvas>
                <table id="weeklyTable">
                    <thead>
                        <tr>
                            <th>Hari</th>
                            <th>Jumlah</th>
                            <th>Persentase</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        <div class="chart-container">
            <!-- Grafik Berdasarkan Tujuan -->
            <div class="chart-box">
                <h2>Grafik Berdasarkan Tujuan</h2>
                <canvas id="meetingsChart"></canvas>
                <table id="meetingsTable">
                    <thead>
                        <tr>
                            <th>Tujuan</th>
                            <th>Jumlah</th>
                            <th>Persentase</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
            <!-- Grafik Berdasarkan Keperluan -->
            <div class="chart-box">
                <h2>Grafik Berdasarkan Keperluan</h2>
                <canvas id="purposesChart"></canvas>
                <table id="purposesTable">
                    <thead>
                        <tr>
                            <th>Keperluan</th>
                            <th>Jumlah</th>
                            <th>Persentase</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        <div class="chart-container">
            <!-- Grafik Berdasarkan Gender -->
            <div class="chart-box">
                <h2>Grafik Berdasarkan Gender</h2>
                <canvas id="gendersChart"></canvas>
                <table id="gendersTable">
                    <thead>
                        <tr>
                            <th>Gender</th>
                            <th>Jumlah</th>
                            <th>Persentase</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                function calculatePercentage(value, total) {
                    return ((value / total) * 100).toFixed(2) + '%';
                }

                function updateTable(tableId, labels, data) {
                    const total = data.reduce((sum, val) => sum + val, 0);
                    const tableBody = document.querySelector(`${tableId} tbody`);
                    tableBody.innerHTML = '';
                    labels.forEach((label, index) => {
                        const value = data[index];
                        const percentage = calculatePercentage(value, total);
                        const row = `<tr><td>${label}</td><td>${value}</td><td>${percentage}</td></tr>`;
                        tableBody.insertAdjacentHTML('beforeend', row);
                    });
                }

                const monthlyColors = [
                    'rgba(255, 99, 132, 1)', // Merah Terang
                    'rgba(255, 159, 64, 1)', // Oranye Terang
                    'rgba(255, 205, 86, 1)', // Kuning Terang
                    'rgba(75, 192, 192, 1)', // Cyan Terang
                    'rgba(54, 162, 235, 1)', // Biru Terang
                    'rgba(153, 102, 255, 1)', // Ungu Terang
                    'rgba(255, 20, 147, 1)', // Pink Terang
                    'rgba(34, 139, 34, 1)', // Hijau Terang
                    'rgba(255, 0, 255, 1)', // Magenta Terang
                    'rgba(0, 191, 255, 1)', // Biru Langit Terang
                    'rgba(255, 69, 0, 1)', // Oranye Merah Terang
                    'rgba(210, 105, 30, 1)' // Coklat Terang
                ];

                const weeklyColors = [
                    'rgba(255, 99, 132, 1)',
                    'rgba(255, 159, 64, 1)',
                    'rgba(255, 205, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 0, 255, 1)', // Magenta
                    'rgba(0, 255, 255, 1)' // Cyan
                ];

                const GenderColors = [
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 20, 147, 1)'
                ]

                // Grafik Bulanan
                const ctxMonthly = document.getElementById('monthlyChart').getContext('2d');
                const monthlyData = <?php echo json_encode(array_values($monthlyData), 15, 512) ?>;
                const monthlyLabels = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus',
                    'September', 'Oktober', 'November', 'Desember'
                ];
                new Chart(ctxMonthly, {
                    type: 'bar',
                    data: {
                        labels: monthlyLabels,
                        datasets: [{
                            label: 'Jumlah Kunjungan Bulanan',
                            data: monthlyData,
                            backgroundColor: monthlyColors,
                            borderColor: monthlyColors.map(color => color.replace('1',
                            '1')), // Opasitas penuh untuk border
                            borderWidth: 2
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    font: {
                                        size: 14
                                    }
                                }
                            },
                            x: {
                                ticks: {
                                    font: {
                                        size: 14
                                    }
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    font: {
                                        size: 16
                                    }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const total = context.dataset.data.reduce((sum, val) => sum + val,
                                            0);
                                        const value = context.raw;
                                        const percentage = calculatePercentage(value, total);
                                        return `${context.label}: ${value} (${percentage})`;
                                    }
                                }
                            }
                        }
                    }
                });
                updateTable('#monthlyTable', monthlyLabels, monthlyData);

                // Grafik Mingguan
                const ctxWeekly = document.getElementById('weeklyChart').getContext('2d');
                const weeklyData = <?php echo json_encode(array_values($weeklyData), 15, 512) ?>;
                const weeklyLabels = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

                // Pastikan weeklyData memiliki 7 elemen untuk setiap hari dalam seminggu
                const completeWeeklyData = Array(7).fill(0).map((_, index) => weeklyData[index] || 0);

                new Chart(ctxWeekly, {
                    type: 'bar',
                    data: {
                        labels: weeklyLabels,
                        datasets: [{
                            label: 'Jumlah Kunjungan Harian',
                            data: completeWeeklyData,
                            backgroundColor: weeklyColors,
                            borderColor: weeklyColors.map(color => color.replace('1',
                            '1')), // Opasitas penuh untuk border
                            borderWidth: 2
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    font: {
                                        size: 14
                                    }
                                }
                            },
                            x: {
                                ticks: {
                                    font: {
                                        size: 14
                                    }
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    font: {
                                        size: 16
                                    }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const total = context.dataset.data.reduce((sum, val) => sum + val,
                                            0);
                                        const value = context.raw;
                                        const percentage = calculatePercentage(value, total);
                                        return `${context.label}: ${value} (${percentage})`;
                                    }
                                }
                            }
                        }
                    }
                });
                updateTable('#weeklyTable', weeklyLabels, completeWeeklyData);

                // Grafik Berdasarkan Tujuan
                const ctxMeetings = document.getElementById('meetingsChart').getContext('2d');
                const meetingsData = <?php echo json_encode(array_values($meetingsData), 15, 512) ?>;
                const meetingsLabels = <?php echo json_encode(array_keys($meetingsData), 15, 512) ?>;
                new Chart(ctxMeetings, {
                    type: 'pie',
                    data: {
                        labels: meetingsLabels,
                        datasets: [{
                            label: 'Jumlah Kunjungan Berdasarkan Tujuan',
                            data: meetingsData,
                            backgroundColor: monthlyColors,
                            borderColor: monthlyColors.map(color => color.replace('1',
                            '1')), // Opasitas penuh untuk border
                            borderWidth: 2
                        }]
                    },
                    options: {
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    font: {
                                        size: 16
                                    }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const total = context.dataset.data.reduce((sum, val) => sum + val,
                                            0);
                                        const value = context.raw;
                                        const percentage = calculatePercentage(value, total);
                                        return `${context.label}: ${value} (${percentage})`;
                                    }
                                }
                            }
                        }
                    }
                });
                updateTable('#meetingsTable', meetingsLabels, meetingsData);

                // Grafik Berdasarkan Keperluan
                const ctxPurposes = document.getElementById('purposesChart').getContext('2d');
                const purposesData = <?php echo json_encode(array_values($purposesData), 15, 512) ?>;
                const purposesLabels = <?php echo json_encode(array_keys($purposesData), 15, 512) ?>;
                new Chart(ctxPurposes, {
                    type: 'pie',
                    data: {
                        labels: purposesLabels,
                        datasets: [{
                            label: 'Jumlah Kunjungan Berdasarkan Keperluan',
                            data: purposesData,
                            backgroundColor: monthlyColors,
                            borderColor: monthlyColors.map(color => color.replace('1',
                            '1')), // Opasitas penuh untuk border
                            borderWidth: 2
                        }]
                    },
                    options: {
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    font: {
                                        size: 16
                                    }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const total = context.dataset.data.reduce((sum, val) => sum + val,
                                            0);
                                        const value = context.raw;
                                        const percentage = calculatePercentage(value, total);
                                        return `${context.label}: ${value} (${percentage})`;
                                    }
                                }
                            }
                        }
                    }
                });
                updateTable('#purposesTable', purposesLabels, purposesData);

                // Grafik Berdasarkan Gender
                const ctxGenders = document.getElementById('gendersChart').getContext('2d');
                const gendersData = <?php echo json_encode(array_values($gendersData), 15, 512) ?>;
                const gendersLabels = <?php echo json_encode(array_keys($gendersData), 15, 512) ?>;
                new Chart(ctxGenders, {
                    type: 'pie',
                    data: {
                        labels: gendersLabels,
                        datasets: [{
                            label: 'Jumlah Kunjungan Berdasarkan Gender',
                            data: gendersData,
                            backgroundColor: GenderColors,
                            borderColor: GenderColors.map(color => color.replace('1',
                            '1')), // Opasitas penuh untuk border
                            borderWidth: 2
                        }]
                    },
                    options: {
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    font: {
                                        size: 16
                                    }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const total = context.dataset.data.reduce((sum, val) => sum + val,
                                            0);
                                        const value = context.raw;
                                        const percentage = calculatePercentage(value, total);
                                        return `${context.label}: ${value} (${percentage})`;
                                    }
                                }
                            }
                        }
                    }
                });
                updateTable('#gendersTable', gendersLabels, gendersData);
            });
        </script>
    <?php $__env->stopSection(); ?>
</body>

</html>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Sitamu\resources\views/admin/statistics.blade.php ENDPATH**/ ?>
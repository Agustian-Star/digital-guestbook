// document.addEventListener('DOMContentLoaded', function () {
//     // Data untuk grafik
//     const weeklyData = window.LaravelData.weeklyData;
//     const monthlyData = window.LaravelData.monthlyData;
//     const genderData = window.LaravelData.genderData;

//     // Grafik Mingguan
//     new Chart(document.getElementById('weeklyChart').getContext('2d'), {
//         type: 'bar',
//         data: {
//             labels: weeklyData.map(data => `Minggu ${data.week}`),
//             datasets: [{
//                 label: 'Jumlah Kunjungan Mingguan',
//                 data: weeklyData.map(data => data.count),
//                 borderWidth: 1
//             }]
//         },
//         options: {
//             scales: {
//                 y: {
//                     beginAtZero: true
//                 }
//             }
//         }
//     });

//     // Grafik Bulanan
//     new Chart(document.getElementById('monthlyChart').getContext('2d'), {
//         type: 'bar',
//         data: {
//             labels: monthlyData.map(data => data.month),
//             datasets: [{
//                 label: 'Jumlah Kunjungan Bulanan',
//                 data: monthlyData.map(data => data.count),
//                 borderWidth: 1
//             }]
//         },
//         options: {
//             scales: {
//                 y: {
//                     beginAtZero: true
//                 }
//             }
//         }
//     });

//     // Grafik Pie Gender
//     new Chart(document.getElementById('genderPieChart').getContext('2d'), {
//         type: 'pie',
//         data: {
//             labels: genderData.map(data => data.gender),
//             datasets: [{
//                 label: 'Distribusi Gender',
//                 data: genderData.map(data => data.count),
//                 backgroundColor: ['#FF6384', '#36A2EB'],
//                 borderWidth: 1
//             }]
//         }
//     });
// });

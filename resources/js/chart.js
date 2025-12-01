import * as echarts from 'echarts';

// Fungsi untuk inisialisasi grafik
function initializeCharts(weeklyData, monthlyData, genderData) {
    // Grafik Mingguan
    if (weeklyData.length > 0) {
        const weeklyChart = echarts.init(document.getElementById('weeklyChart'));
        const weeklyOption = {
            title: { text: 'Jumlah Kunjungan Mingguan' },
            tooltip: { trigger: 'axis' },
            xAxis: {
                type: 'category',
                data: weeklyData.map(data => `Minggu ${data.week}`),
                name: 'Minggu'
            },
            yAxis: { type: 'value', name: 'Jumlah' },
            series: [{
                data: weeklyData.map(data => data.count),
                type: 'line',
                areaStyle: {}
            }]
        };
        weeklyChart.setOption(weeklyOption);
    }

    // Grafik Bulanan
    if (monthlyData.length > 0) {
        const monthlyChart = echarts.init(document.getElementById('monthlyChart'));
        const monthlyOption = {
            title: { text: 'Jumlah Kunjungan Bulanan' },
            tooltip: { trigger: 'axis' },
            xAxis: {
                type: 'category',
                data: monthlyData.map(data => data.month),
                name: 'Bulan'
            },
            yAxis: { type: 'value', name: 'Jumlah' },
            series: [{ data: monthlyData.map(data => data.count), type: 'bar' }]
        };
        monthlyChart.setOption(monthlyOption);
    }

    // Grafik Pie Gender
    if (genderData.length > 0) {
        const genderPieChart = echarts.init(document.getElementById('genderPieChart'));
        const genderOption = {
            title: { text: 'Distribusi Gender', left: 'center' },
            tooltip: { trigger: 'item' },
            series: [{
                name: 'Jumlah',
                type: 'pie',
                radius: '50%',
                data: genderData.map(data => ({ name: data.gender, value: data.count })),
                emphasis: {
                    itemStyle: {
                        shadowBlur: 10,
                        shadowOffsetX: 0,
                        shadowColor: 'rgba(0, 0, 0, 0.5)'
                    }
                }
            }]
        };
        genderPieChart.setOption(genderOption);
    }
}

// Tunggu hingga DOM siap
document.addEventListener('DOMContentLoaded', function () {
    // Ambil data dari variabel global
    const weeklyData = window.LaravelData ? window.LaravelData.weeklyData : [];
    const monthlyData = window.LaravelData ? window.LaravelData.monthlyData : [];
    const genderData = window.LaravelData ? window.LaravelData.genderData : [];

    // Inisialisasi grafik
    initializeCharts(weeklyData, monthlyData, genderData);
});

@extends('layouts.app')
@section('content')
<div class="container">
    <h2>{{ $product->name }}</h2>
    <p>Tồn kho hiện tại: <b>{{ $product->current_stock }}</b> | Ngưỡng an toàn: {{ $product->min_stock_threshold }}</p>
    
    <div class="card mt-4">
        <div class="card-header">
            <i class="fas fa-chart-line"></i> Lịch sử bán hàng (90 ngày gần nhất)
            <button class="btn btn-primary btn-sm float-end" id="btnForecast" onclick="callForecast()">
                ⚡ Dự báo 30 ngày tới (ML)
            </button>
        </div>
        <div class="card-body">
            <canvas id="salesChart" height="100"></canvas>
        </div>
    </div>
    
    <div id="forecastResult" class="mt-3 alert alert-info" style="display:none;">
        ⚠️ Dự báo: Ngày <span id="dangerDate"></span> sẽ hết hàng, hãy nhập thêm!
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    let ctx = document.getElementById('salesChart').getContext('2d');
    let salesChart = null;

    function fetchHistory() {
        axios.get('/api/products/{{ $product->id }}/sales')
            .then(response => {
                const data = response.data;
                const labels = data.map(item => item.date);
                const values = data.map(item => item.quantity);

                if (salesChart) salesChart.destroy();

                salesChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Số lượng bán thực tế',
                            data: values,
                            borderColor: 'blue',
                            backgroundColor: 'rgba(0,0,255,0.1)',
                            tension: 0.1,
                            fill: true,
                            pointRadius: 1,
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { display: true } }
                    }
                });
            });
    }

    // Hàm này sẽ được dùng cho Giai đoạn 2 (gọi sang Python)
function callForecast() {
    const btn = document.getElementById('btnForecast');
    btn.disabled = true;
    btn.innerHTML = '⏳ Đang dự báo...';

    axios.post('/api/forecast', {
        product_id: {{ $product->id }},
        days: 30
    })
    .then(response => {
        const forecastData = response.data.forecast;
        const labels = forecastData.map(item => item.ds);
        const values = forecastData.map(item => item.yhat);

        // Thêm dataset mới vào biểu đồ
        if (salesChart) {
            salesChart.data.datasets.push({
                label: 'Dự báo 30 ngày',
                data: values,
                borderColor: 'red',
                backgroundColor: 'rgba(255,0,0,0.1)',
                borderDash: [5, 5],
                fill: true,
                pointRadius: 2,
            });
            salesChart.update();
        }

        // Kiểm tra cảnh báo tồn kho
        const minStock = {{ $product->min_stock_threshold }};
        const lastDay = forecastData[forecastData.length - 1];
        if (lastDay.yhat < minStock) {
            document.getElementById('dangerDate').innerText = lastDay.ds;
            document.getElementById('forecastResult').style.display = 'block';
        }

        btn.disabled = false;
        btn.innerHTML = '⚡ Dự báo 30 ngày tới (ML)';
    })
    .catch(error => {
        alert('Lỗi khi gọi dự báo: ' + (error.response?.data?.error || error.message));
        btn.disabled = false;
        btn.innerHTML = '⚡ Dự báo 30 ngày tới (ML)';
    });
}

    fetchHistory();
</script>
@endsection
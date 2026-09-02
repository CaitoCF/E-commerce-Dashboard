<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-commerce Dashboard</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 32px;
            background: #f5f5f5;
            font-family: Arial, sans-serif;
            color: #222;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        h1 {
            margin: 0 0 24px;
        }

        .metrics {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .card-title {
            margin-bottom: 8px;
            color: #666;
            font-size: 14px;
        }

        .card-value {
            font-size: 28px;
            font-weight: bold;
        }

        .content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .chart-container {
            height: 350px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px 8px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            font-size: 13px;
            color: #666;
        }

        @media (max-width: 768px) {
            .metrics,
            .content {
                grid-template-columns: 1fr;
            }

            body {
                padding: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>E-commerce Dashboard</h1>

        <div class="metrics">
            <div class="card">
                <div class="card-title">Products</div>
                <div class="card-value">{{ $totalProducts }}</div>
            </div>

            <div class="card">
                <div class="card-title">Total Revenue</div>
                <div class="card-value">${{ number_format($totalRevenue, 2) }}</div>
            </div>

            <div class="card">
                <div class="card-title">Average Price</div>
                <div class="card-value">${{ number_format($averagePrice, 2) }}</div>
            </div>
        </div>

        <div class="content">
            <div class="card">
                <h2>Products by Category</h2>

                <div class="chart-container">
                    <canvas id="categoriesChart"></canvas>
                </div>
            </div>

            <div class="card">
                <h2>Top Rated Products</h2>

                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Rating</th>
                            <th>Price</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($topProducts as $product)
                            <tr>
                                <td>{{ $product['title'] }}</td>
                                <td>{{ $product['rating']['rate'] }}</td>
                                <td>${{ number_format($product['price'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const categories = @json($categories);

        new Chart(document.getElementById('categoriesChart'), {
            type: 'doughnut',
            data: {
                labels: Object.keys(categories),
                datasets: [{
                    data: Object.values(categories)
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    </script>
</body>
</html>
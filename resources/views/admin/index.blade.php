<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- Montserrat Font -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Custom CSS -->
    @include('admin.css')
    <style>
        .loader_bg {
            position: fixed;
            z-index: 9999999;
            background: #fff;
            width: 100%;
            height: 100%;
        }
        .loader {
            height: 100%;
            width: 100%;
            position: absolute;
            left: 0;
            top: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .loader img {
            width: 280px;
        }
        .card-stats {
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .card-icon {
            font-size: 30px;
            margin-bottom: 10px;
        }
        .card-category {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .card-title {
            font-size: 24px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="grid-container">
        <!-- Header -->
        @include('admin.header')
        <!-- End Header -->
        <!-- Sidebar -->
        @include('admin.sidebar')
        <!-- End Sidebar -->
        <!-- Main -->
        <main class="main-container">
            <div class="main-title">
                <p class="font-weight-bold h3">DASHBOARD</p>
            </div>
            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <div class="card card-stats bg-success text-white shadow-sm border border-light">
                        <div class="card-body p-2">
                            <div class="card-icon mb-1">
                                <i class="fa fa-calendar-check fa-lg"></i>
                            </div>
                            <p class="card-category h6">Reservation chambre</p>
                            <h4 class="card-title">{{ \App\Models\Booking::where('statut', 'Approuver')->count() }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card card-stats bg-info text-white shadow-sm border border-light">
                        <div class="card-body p-2">
                            <div class="card-icon mb-1">
                                <i class="fa fa-envelope fa-lg"></i>
                            </div>
                            <p class="card-category h6">Message</p>
                            <h4 class="card-title">{{ \App\Models\Contact::count() }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card card-stats bg-primary text-white shadow-sm border border-light">
                        <div class="card-body p-2">
                            <div class="card-icon mb-1">
                                <i class="fas fa-dollar-sign fa-lg"></i>
                            </div>
                            <p class="card-category h6">Montant chambres</p>
                            <h4 class="card-title">{{ number_format(\App\Models\Booking::where('statut', 'Approuver')->sum('Total'), 0, ',', ' ') }} FCFA</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card card-stats bg-secondary text-white shadow-sm border border-light">
                        <div class="card-body p-2">
                            <div class="card-icon mb-1">
                                <i class="fas fa-dollar-sign fa-lg"></i>
                            </div>
                            <p class="card-category h6">Montant salle</p>
                            <h4 class="card-title">{{ number_format(\App\Models\Bookingsalle::where('statut', 'Payée')->sum('Total'), 0, ',', ' ') }} FCFA</h4>
                        </div>
                    </div>
                </div>
            </div>
<div class="row mt-5">
    <div class="col-md-12">
        <div class="card shadow-sm border border-light">
            <div class="card-body">
                <canvas id="barChart" height="200"; width="900"></canvas>
            </div>
        </div>
    </div>
</div>
</main>
<!-- End Main -->
</div>
<script>
    var ctx = document.getElementById('barChart').getContext('2d');
    var barChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'],
            datasets: [{
                label: 'Réservations',
                data: [
                    {{ \App\Models\Booking::whereMonth('created_at', 1)->count() }},
                    {{ \App\Models\Booking::whereMonth('created_at', 2)->count() }},
                    {{ \App\Models\Booking::whereMonth('created_at', 3)->count() }},
                    {{ \App\Models\Booking::whereMonth('created_at', 4)->count() }},
                    {{ \App\Models\Booking::whereMonth('created_at', 5)->count() }},
                    {{ \App\Models\Booking::whereMonth('created_at', 6)->count() }},
                    {{ \App\Models\Booking::whereMonth('created_at', 7)->count() }},
                    {{ \App\Models\Booking::whereMonth('created_at', 8)->count() }},
                    {{ \App\Models\Booking::whereMonth('created_at', 9)->count() }},
                    {{ \App\Models\Booking::whereMonth('created_at', 10)->count() }},
                    {{ \App\Models\Booking::whereMonth('created_at', 11)->count() }},
                    {{ \App\Models\Booking::whereMonth('created_at', 12)->count() }},
                ],
                backgroundColor: [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(255, 206, 86, 0.2)',
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(153, 102, 255, 0.2)',
                    'rgba(255, 159, 64, 0.2)',
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(255, 206, 86, 0.2)',
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(153, 102, 255, 0.2)',
                    'rgba(255, 159, 64, 0.2)',
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 159, 64, 1)',
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 159, 64, 1)',
                ],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
<!-- Scripts -->
<!-- ApexCharts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.35.3/apexcharts.min.js"></script>
<!-- Custom JS -->
<script src="js/scripts.js"></script>
</body>
</html>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sidebar</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        #sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px;
            background-color: #2f4f7f; /* Couleur de fond */
            color: #fff;
        }
        .profile-container {
            padding: 20px;
            border-bottom: 1px solid #fff;
        }
        .profile-picture {
            width: 80px; /* Réduire la taille du logo */
            height: 80px;
            margin: 0 auto;
            background-color: #fff;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }
        .profile-picture img {
            width: 80px; /* Réduire la taille de l'image */
            height: 80px;
            object-fit: contain;
        }
        .online-status {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 10px;
        }
        .status-dot {
            width: 10px;
            height: 10px;
            background-color: #34C759; /* Couleur verte */
            border-radius: 50%;
            display: inline-block;
            margin-right: 5px;
        }
        .status-text {
            font-size: 14px;
            color: #fff;
        }
        .nav-link {
            color: #fff;
            font-size: 16px;
            font-weight: 500;
            padding: 10px;
            transition: background-color 0.3s ease;
        }
        .nav-link:hover {
            background-color: #4f6f9f;
            border-radius: 5px;
        }
        .nav-link i {
            margin-right: 10px;
        }
        .dropdown-menu {
            background-color: #2f4f7f;
            border: none;
            padding: 0;
        }
        .dropdown-item {
            color: #fff;
            padding: 10px;
            transition: background-color 0.3s ease;
        }
        .dropdown-item:hover {
            background-color: #4f6f9f;
        }
    </style>
</head>
<body>
    <aside id="sidebar">
        <div class="profile-container text-center">
            <div class="profile-picture">
                <img src="{{ asset('images/Logo1.png') }}" alt="Logo" class="rounded-circle">
            </div>
            <div class="online-status">
                <span class="status-dot"></span>
                <span class="status-text">En ligne</span>
            </div>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item {{ Request::segment(1) == 'home' ? 'active' : '' }}">
                <a href="{{ url('/home') }}" class="nav-link">
                    <i class="fa fa-tachometer-alt"></i> Tableau de bord
                </a>
            </li>
            @php use App\Models\Booking; @endphp
            <li class="nav-item {{ Request::segment(1) == 'bookings' ? 'active' : '' }}">
                <a href="{{ url('bookings') }}" class="nav-link">
                    <i class="fa fa-calendar-check"></i> Réservations <span class="badge badge-danger">{{ Booking::where('statut', 'En attente')->count() }}</span>
                </a>
            </li>
            <li class="nav-item {{ Request::segment(1) == 'view_message' ? 'active' : '' }}">
                <a href="{{ url('view_message') }}" class="nav-link">
                    <i class="fa fa-envelope"></i> Messages
                </a>
            </li>
           
<li class="nav-item {{ Request::segment(1) == 'view_room' ? 'active' : '' }}">

                <a href="{{ url('view_room') }}" class="nav-link">
                    <i class="fa fa-bed"></i> Chambres
                </a>
            </li>
             @php use App\Models\Bookingsalle; @endphp
            <li class="nav-item {{ Request::segment(1) == 'view_bookingsalle' ? 'active' : '' }}">
                <a href="{{ url('view_bookingsalle') }}" class="nav-link">
                    <i class="fa fa-building"></i> Salle <span class="badge badge-danger">{{ Bookingsalle::where('statut', 'En attente')->count() }}</span>

                </a>
            </li>
        
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-cog"></i> Paramètre
                </a>
                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <li>
                        <a class="dropdown-item" href="{{ route('view_salle') }}"><i class="fa fa-sliders-h"></i> Paramètres de la salle</a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('view_user') }}"><i class="fa fa-users"></i> Utilisateurs</a>
                    </li>
                </ul>
            </li>
        </ul>
    </aside>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function(){
            $('.nav-link').on('click', function(){
                $(this).find('i.fa-angle-down').toggleClass('fa-angle-up');
            });
        });
    </script>
    <script>
        $(document).ready(function(){
            $('.nav-link').on('click', function(){
                $('.nav-link').removeClass('active');
                $(this).addClass('active');
            });
        });
    </script>
</body>
</html>
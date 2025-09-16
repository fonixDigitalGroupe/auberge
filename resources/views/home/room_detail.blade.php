

<!DOCTYPE html>
<html lang="fr">
<head>
    <base href="/public">
    @include('home.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css" media="screen">
    <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        .room-details {
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background-color: #f9f9f9;
        }
        
        .room-image {
            width: 100%;
            height: 300px;
            overflow: hidden;
            border-radius: 10px 10px 0 0;
        }
        
        .room-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .room-image img:hover {
            transform: scale(1.1);
        }
        
        .booking-form {
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background-color: #f9f9f9;
        }
        
     .booking-form h2 {
    margin-top: 0;
    color: #fe0000;
}



        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            font-weight: bold;
            margin-bottom: 10px;
            display: block;
        }
        
        .form-group input[type="text"], .form-group input[type="email"], .form-group input[type="number"], .form-group input[type="date"] {
            width: 100%;
            height: 40px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        
    .form-group input[type="submit"] {
    width: 100%;
    height: 40px;
    padding: 10px;
    background-color: #fe0000;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

      
.form-group input[type="submit"]:hover {
    background-color: #ff5555;
}


    </style>
</head>
<body class="main-layout">
    <!-- loader -->
    <div class="loader_bg">
        <div class="loader"><img src="images/loading.gif" alt="#"/></div>
    </div>
    <!-- end loader -->
    <!-- header -->
    @include('home.header')
    <!-- end header -->
    <div class="back_re">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title">
                        <h2>Détail de la chambre</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if(session()->has('error'))
    <div class="alert alert-danger">
        {{ session()->get('error') }}
    </div>
@endif
   @if(session()->has('message'))
        <div class="alert alert-success" style="background-color: #dff0d8; border-color: #8bc34a; color: #3e8e41;">
            <button type="button" class="close" data-bs-dismiss="alert">x</button>
            {{ session()->get('message') }}
        </div>
    @endif
<div class="container" style="padding: 30px;">
    <div class="row">
        <div class="col-lg-8 col-md-7">
            <div class="room-details" style="background-color: #f9f9f9; padding: 20px; border: 1px solid #ddd; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
                <div class="room-image" style="border-radius: 10px 10px 0 0;">
                    <img src="/room/{{$room->image}}" alt="#" class="w-100" style="height: auto; border-radius: 10px 10px 0 0;">
                </div>
                <div class="room-info" style="padding: 20px;">
                    <h4 style="font-weight: bold; margin-top: 0; color: #fe0000;">{{ $room->room_title }}</h4>
                    <p style="font-size: 14px; color: #666;">{{ $room->description }}</p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item" style="font-weight: bold; font-size: 12px; border-bottom: 1px solid #ddd;">
                            <i class="fa fa-wifi" style="color: #fe0000;"></i> Wi-Fi gratuit : {{ $room->wifi }}
                        </li>
                        <li class="list-group-item" style="font-weight: bold; font-size: 12px; border-bottom: 1px solid #ddd;">
                            <i class="fa fa-bed" style="color: #fe0000;"></i> Type de chambre : {{ $room->room_type }}
                        </li>
                        <li class="list-group-item" style="font-weight: bold; font-size: 12px;">
                            <i class="fa fa-money" style="color: #fe0000;"></i> Prix : 
                            @if($room->old_price)
                                <span class="old-price" style="text-decoration: line-through; color: #666;">{{ number_format($room->old_price, 0, ',', ' ') }} FCFA</span>
                                <span class="new-price" style="color: #fe0000;">{{ number_format($room->price, 0, ',', ' ') }} FCFA</span>
                                <span class="discount" style="color: green;">(-{{ number_format((($room->old_price - $room->price) / $room->old_price) * 100, 0) }}% remise)</span>
                            @else
                                <span class="price">{{ number_format($room->price, 0, ',', ' ') }} FCFA</span>
                            @endif
                        </li>
                         <li class="list-group-item" style="font-weight: bold; font-size: 12px; border-bottom: 1px solid #ddd;">
                            <i class="fa fa-bed" style="color: #fe0000;"></i> Chambre avec ventilateur : {{ number_format($room->ventilateur_price, 0, ',', ' ') }} FCFA
                        </li>
                        <li class="list-group-item" style="font-weight: bold; font-size: 12px; border-bottom: 1px solid #ddd;">
                            <i class="fa fa-bed" style="color: #fe0000;"></i> Chambre avec climatisation : {{ number_format($room->air_conditioner_price, 0, ',', ' ') }} FCFA
                        </li>
                       
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-5">
            <div class="booking-form" style="background-color: #f9f9f9; padding: 20px; border: 1px solid #ddd; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
                <h2 style="color: #fe0000; margin-top: 0;">Réserver la chambre</h2>
    <form action="{{ url('add_booking', $room->id) }}" method="Post">
        @csrf
        <div class="form-group" style="margin-bottom: 20px;">
            <label style="font-weight: bold; margin-bottom: 10px; display: block;">Nom <span style="color: red">*</span></label>
            <input type="text" name="name" @if (Auth::id()) value="{{Auth::user()->name }}" @endif placeholder="Entrez votre nom complet" class="form-control" style="width: 100%; height: 40px; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
            @error('name')
                <div class="alert alert-danger" style="background-color: #f2dede; border-color: #ebccd1; color: #a94442;">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group" style="margin-bottom: 20px;">
            <label style="font-weight: bold; margin-bottom: 10px; display: block;">Email</label>
            <input type="email" name="email" @if (Auth::id()) value="{{Auth::user()->email }}" @endif placeholder="Entrez votre adresse mail" class="form-control" style="width: 100%; height: 40px; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
        </div>
        <div class="form-group" style="margin-bottom: 20px;">
            <label style="font-weight: bold; margin-bottom: 10px; display: block;">Téléphone <span style="color: red">*</span></label>
            <input type="number" name="phone" @if (Auth::id()) value="{{Auth::user()->phone }}" @endif placeholder="Entrez votre numéro" class="form-control" style="width: 100%; height: 40px; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
            @error('phone')
                <div class="alert alert-danger" style="background-color: #f2dede; border-color: #ebccd1; color: #a94442;">{{ $message }}</div>
            @enderror
        </div>
                        <div class="form-group">
                            <label>Date Arrivée <span style="color: red">*</span></label>
                            <input type="date" name="startDate" id="startDate" class="form-control">
                            @error('startDate')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Date Départ <span style="color: red">*</span></label>
                            <input type="date" name="endDate" id="endDate" class="form-control">
                            @error('endDate')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
   <div class="form-group">
    <label>Nombre de personnes</label>
    <select id="nombre_personnes" name="nombre_personnes" class="form-control">
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
        <option value="5">5</option>
   
    </select>
</div>




                        <div class="form-group">
                            <label>Options de préférences</label>
                                <div>
                                <input type="radio" id="aucun" name="option" value="aucun"  checked style="accent-color: #fe0000;" >
                                <label for="aucun">Aucune</label>
                            </div>
                            <div>
                               <input type="radio" id="ventilateur" name="option" value="ventilateur" style="accent-color: #fe0000;">
                                <label for="ventilateur">Ventilateur</label>
                            </div>

                            <div>
                               <input type="radio" id="air_conditioner" name="option" value="air_conditioner" style="accent-color: #fe0000;">
                                <label for="air_conditioner">Climatisation</label>
                            </div>
                            
                        
                        </div>
                        <div class="form-group">
                            <label>Total</label>
                            <input type="hidden" id="total_value" name="total" value="{{ $room->price }}">
<input type="text" id="total" value="{{ $room->price }}" class="form-control" readonly>

                        </div>
                                <button type="submit" class="btn btn-primary" style="background-color: #fe0000; color: #fff; border: none; border-radius: 5px; padding: 10px 20px; cursor: pointer;">Réserver</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
   


$(document).ready(function() {
    var price = parseInt({{ $room->price }});
    var airConditionerPrice = parseInt({{ $room->air_conditioner_price }});
    var ventilateurPrice = parseInt({{ $room->ventilateur_price }});
    var supplementBase = parseInt({{ $room->supplement_base }});
    var climatiseurSupplement = parseInt({{ $room->climatiseur_supplement }});
    var ventilateurSupplement = parseInt({{ $room->ventilateur_supplement }});
    var totalInitial = price;

    function calculateDays(startDate, endDate) {
        if (!startDate || !endDate) return 1; // Si une date est vide, on considère 1 jour
        var oneDay = 24 * 60 * 60 * 1000; // heures * minutes * secondes * millisecondes
        var diffDays = Math.round(Math.abs((endDate - startDate) / oneDay)) + 1; // Ajouter 1 pour inclure la date de fin
        return diffDays;
    }

    function calculateTotal() {
        var startDate = $('#startDate').val() ? new Date($('#startDate').val()) : null;
        var endDate = $('#endDate').val() ? new Date($('#endDate').val()) : null;
        var nombreJours = calculateDays(startDate, endDate);
        var nombrePersonnes = parseInt($('#nombre_personnes').val());
        var option = $('input[name="option"]:checked').val();

        var basePrice = price;
        if (option == 'air_conditioner') {
            basePrice = airConditionerPrice;
        } else if (option == 'ventilateur') {
            basePrice = ventilateurPrice;
        }

        var totalPersonnes = basePrice + (nombrePersonnes - 1) * (option == 'air_conditioner' ? climatiseurSupplement : option == 'ventilateur' ? ventilateurSupplement : supplementBase);

        var total = nombreJours * totalPersonnes;

        if (nombreJours == 1) {
            total = totalPersonnes;
        }

        $('#total').val(total.toLocaleString('fr-FR'));
        $('#total_value').val(total);
    }

    $('input[name="option"]').change(function() {
        calculateTotal();
    });

    $('#nombre_personnes, #startDate, #endDate').on('input change', function() {
        calculateTotal();
    });

    // Pour éviter les valeurs négatives pour le nombre de personnes
    $('#nombre_personnes').on('input', function() {
        if ($(this).val() < 1) {
            $(this).val(1);
        }
    });
});




    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
    <!-- footer -->
    @include('home.footer')
    <!-- end footer -->
    <!-- Javascript files-->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery-3.0.0.min.js"></script>
    <!-- sidebar -->
    <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
    <script src="js/custom.js"></script>
</body>
</html>



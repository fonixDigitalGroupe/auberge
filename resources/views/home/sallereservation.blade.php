<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation</title>
    <base href="/public">
    @include('home.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css" media="screen">
    <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>

    <style>
        .form-container {
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background-color: #f9f9f9;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            font-weight: bold;
            margin-bottom: 10px;
            display: block;
        }
        .form-group input[type="text"], .form-group input[type="email"], .form-group input[type="date"] {
            width: 100%;
            height: 40px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn-primary {
            background-color: #fe0000;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-primary:hover {
            background-color: #ff5555;
        }
        .btn-secondary {
            background-color: #ccc;
            color: #333;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .form-header {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .radio-inline {
            display: inline-block;
            margin-right: 20px;
        }
        .d-flex {
            display: flex;
        }
 input[type="radio"] {
        accent-color: #fe0000;
        width: 15px;
        height: 15px;
        margin-right: 10px;
    }


.alert-dismissible {
    padding-right: 35px;
}

.close {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    right: 10px;
    font-size: 20px;
    cursor: pointer;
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
                        <h2>Réserver une salle</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container" style="padding: 30px;">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="form-container">
                    <div class="form-header">
                        <h2 style="color: #fe0000; margin-top: 0;">Information</h2>
                    </div>
@if(session()->has('message'))
    <div class="alert alert-success" style="position: relative; padding: 15px; border: 1px solid #c6e2b5; border-radius: 5px; background-color: #dff0d8; color: #3e8e41;" id="alert-message">
        <span style="font-size: 16px; font-weight: bold;">Succès !</span>
        <p style="margin-bottom: 10px;">{{ session()->get('message') }}</p>
        <button type="button" class="close" style="position: absolute; top: 10px; right: 10px; font-size: 20px; cursor: pointer;" onclick="document.getElementById('alert-message').style.display = 'none';">&times;</button>
    </div>
@endif

                    <form action="{{ url('add_bookingsalleuser') }}" method="POST" enctype="multipart/form-data">                        @csrf

                        <div class="form-group">
                            <label for="date">Date événement <span style="color: red">*</span></label>
                            <input type="date" id="date" name="date" value="{{ $date }}" required>
                        </div>
<div class="form-group">
    <label for="periode">Période <span style="color: #fe0000">*</span></label>
    <div class="d-flex">
        <label class="radio-inline mr-3">
            <input type="radio" id="journee" name="periode" value="Journée" {{ $periode == 'Journée' ? 'checked' : '' }} required>
            <span>Journée</span>
        </label>
        <label class="radio-inline">
            <input type="radio" id="soiree" name="periode" value="Soirée" {{ $periode == 'soiree' ? 'checked' : '' }} required>
            <span>Soirée</span>
        </label>
    </div>
</div>


                        <div class="form-group">
                             <label for="name">Structure <span style="color: red">*</span></label>
                            <input type="text" id="structure" name="structure" required>
                        </div>
                           <div class="form-group">
                             <label for="name">Evénement <span style="color: red">*</span></label>
                            <input type="text" id="description" name="description" required>
                        </div>
                     
<div class="form-group">
    <label for="name">Nom complet <span style="color: red">*</span></label>
    <input type="text" id="name" name="name" required>
</div>
<div class="form-group">
    <label for="email">Email <span style="color: red">*</span></label>
    <input type="email" id="email" name="email" required>
</div>
<div class="form-group">
    <label for="phone">Téléphone <span style="color: red">*</span></label>
    <input type="text" id="phone" name="phone" required>
</div>
<div class="form-group">
    <label for="cni">CNI <span style="color: red">*</span></label>
    <input type="text" id="cni" name="cni" required>
</div>
<div class="form-group">
    <button type="submit" class="btn-primary">Réserver</button>
   <a href="{{ url('/') }}" type="reset" class="btn-secondary" style="padding: 10px 20px;">Retour</a>
</div>

</form>
</div>
</div>
</div>
</div>
<!-- footer -->
@include('home.footer')
<!-- end footer -->
<script>
    window.addEventListener("load", function () {
        document.querySelector(".loader_bg").style.display = "none";
    });
</script>
</body>
</html>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-image: linear-gradient(to bottom, #f7f7f7, #fff);
        }
        .login-form {
            width: 350px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .login-form .form-control {
            border-radius: 10px;
        }
        .login-form .btn {
            border-radius: 10px;
            background-color: #fe0000;
            border-color: #fe0000;
            color: #fff;
        }
        .login-form .btn:hover {
            background-color: #e60000;
            border-color: #e60000;
        }
        .logo {
            text-align: center;
            margin-bottom: 20px;
        }
        .logo img {
            width: 80px;
            height: auto;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="login-form">
        <div class="logo">
            <img src="images/Logo1.png" alt="Logo">
        </div>
        <h2 class="text-center">Connexion</h2>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input id="password" type="password" class="form-control" name="password" required autocomplete="current-password">
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-block">Se connecter</button>
            </div>
        </form>
    </div>
</body>
</html>

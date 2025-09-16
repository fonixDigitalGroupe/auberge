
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
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <!-- Custom CSS -->
    @include('admin.css')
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
            <div class="card mb-grid">
                <div class="card-header bg-light text-dark">
                    <h4>Ajouter un utilisateur</h4>
                </div>
                <div class="card-body">
                   <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data">

                        @csrf
                        <div class="form-group row">
                            <label for="name" class="col-md-2 col-form-label">Nom</label>
                            <div class="col-md-10">
                                <input type="text" id="name" name="name" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="email" class="col-md-2 col-form-label">Email</label>
                            <div class="col-md-10">
                                <input type="email" id="email" name="email" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="usertype" class="col-md-2 col-form-label">Type d'utilisateur</label>
                            <div class="col-md-10">
                                <select id="usertype" class="form-control" name="usertype" required>
                                    <option value="">Sélectionner un type</option>
                                    <option value="admin">Admin</option>
                                    <option value="user">Utilisateur</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="password" class="col-md-2 col-form-label">Mot de passe</label>
                            <div class="col-md-10">
                                <input type="password" id="password" name="password" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="password_confirmation" class="col-md-2 col-form-label">Confirmer le mot de passe</label>
                            <div class="col-md-10">
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary">Enregistrer</button>
                        <a href="{{ url('view_user') }}" class="btn btn-sm btn-danger">Annuler</a>
                    </form>
                </div>
            </div>
        </main>
        <!-- End Main -->
    </div>
    <!-- Scripts -->
</body>
</html>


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
                <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-primary text-white rounded shadow-sm border border-2 border-light">
                    <div class="card-header-title">Modifier la salle</div>
                </div>
                <div class="card-body">
                  <form action="{{ url('salle_edit', $salle->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                                 <div class="form-group row">
                            <label for="nom" class="col-md-2 col-form-label">nom </label>
                            <div class="col-md-10">
                                <input type="text" id="nom" name="nom" class="form-control" value="{{ $salle->nom }}" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="price" class="col-md-2 col-form-label">Prix </label>
                            <div class="col-md-10">
                                <input type="text" id="price" name="price" class="form-control"  value="{{ $salle->price }}" required>
                            </div>
                        </div>

                         <div class="form-group row">
                            <label for="title" class="col-md-2 col-form-label">Avance </label>
                            <div class="col-md-10">
                                <input type="text" id="avance_price" name="avance_price" class="form-control" value="{{ $salle->avance_price }}" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="description" class="col-md-2 col-form-label">Description</label>
                            <div class="col-md-10">
                               <textarea id="description" name="description" class="form-control" required>{{ $salle->description }}</textarea>
                            </div>
                        </div>
                    
                     
                              
                                
                                   
                      
                              
                       
                        <button type="submit" class="btn btn-sm btn-primary">Enregistrer</button>
                        <a href="{{ url('view_salle') }}" class="btn btn-sm btn-danger">Annuler</a>
                    </form>
                </div>
            </div>
        </main>
    
        <!-- End Main -->
    </div>
    <!-- Scripts -->
</body>
</html>
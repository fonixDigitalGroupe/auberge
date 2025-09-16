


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
                    <h4>Ajouter une réservation</h4>
                </div>

                  @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
                <div class="card-body">
                    <form action="{{ url('bookingsalle_edit', $booking->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                       
                        <h5>Informations personnelles</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Nom complet</label>
                                    <input type="text" id="name" name="name" class="form-control" value="{{ $booking->name }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" name="email" class="form-control" value="{{ $booking->email }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Téléphone</label>
                                    <input type="text" id="phone" name="phone" class="form-control" value="{{ $booking->phone }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cni">CNI</label>
                                    <input type="text" id="cni" name="cni" class="form-control" value="{{ $booking->cni }}" required>
                                </div>
                            </div>
                        </div>
                        <h5 class="mt-5">Détails de la réservation</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="structure">Structure</label>
                                    <input type="text" id="structure" name="structure" class="form-control"  value="{{ $booking->Structure }}" required>
                                </div>
                            </div>
                                <div class="col-md-6">
                                <div class="form-group">
                                    <label for="structure">Evénement</label>
                                    <input type="text" id="description" name="description" class="form-control"  value="{{ $booking->description }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date">Date évenement</label>
                                    <input type="date" id="date" name="date" class="form-control" value="{{ $booking->date }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                         <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date_paiement">Date paiement</label>
                                    <input type="date" id="date_paiement" name="date_paiement" class="form-control" value="{{ $booking->date_paiement }}" required>
                                </div>
                            </div>
                        </div>
   
<div class="row">
    <div class="col-md-6">
        <div class="form-group">
            <label for="reglement">Réglement </label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="reglement" id="avance" value="Avance" required onchange="updateTotal()" checked>
                <label class="form-check-label" for="avance">Avance</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="reglement" id="paye" value="Payé" required onchange="updateTotal()">
                <label class="form-check-label" for="paye">Payé</label>
            </div>
        </div>
    </div>


<div class="form-group">
    <label for="periode">Période </label>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="periode" id="journee" value="Journée" {{ $booking->periode == 'Journée' ? 'checked' : '' }} required>
        <label class="form-check-label" for="journee">Journée</label>
    </div>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="periode" id="soiree" value="Soirée" {{ $booking->periode == 'Soirée' ? 'checked' : '' }} required>
        <label class="form-check-label" for="soiree">Soirée</label>
    </div>
</div>
    <div class="col-md-6">
        <div class="form-group">
            <label for="total">Total</label>
            <input type="text" id="total" name="total" class="form-control" value="{{ $salle->avance_price }}" readonly>
        </div>
    </div>
</div>
                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                                <a href="{{ url('view_bookingsalle') }}" class="btn btn-danger">Annuler</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </main>
        <!-- End Main -->
    </div>
    <script>
   


   function updateTotal() {
        var reglement = document.querySelector('input[name="reglement"]:checked').value;
        var totalInput = document.getElementById('total');

        if (reglement == 'Avance') {
            totalInput.value = '{{ $salle->avance_price }}';
        } else if (reglement == 'Payé') {
            totalInput.value = '{{ $salle->price }}';
        }
    }



</script>

</body>
</html>




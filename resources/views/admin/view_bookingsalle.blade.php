
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    @include('admin.css')
     @use('Carbon\Carbon')
    <script>
 
window.addEventListener("load", function () {
    document.querySelector(".loader_bg").style.display = "none";
});

    </script>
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
  </style>
</head>
<body>
  <div class="loader_bg">
    <div class="loader"><img src="images/loading.gif" alt="#"/></div>
  </div>
  <div class="grid-container">
    <!-- Header -->
    @include('admin.header')
    <!-- End Header -->
    <!-- Sidebar -->
    @include('admin.sidebar')
    <main class="main-container">
    <div class="container mt-2">
          <form   action="/filter_bookingsalle" method="GET"    id="filter_form" class="row g-3 align-items-end">
        <div class="col-md-2">
                <label for="start_date" class="form-label">Période début :</label>
                <input type="date" id="start_date" name="start_date" value="{{ request('start_date') ?? date('Y-m-01') }}" class="form-control form-control-sm" >
        </div>
        <div class="col-md-2">
                <label for="end_date" class="form-label">Période fin :</label>
                <input type="date" id="end_date" name="end_date" value="{{ request('end_date') ?? date('Y-m-t') }}" class="form-control form-control-sm" >
        </div>

<div class="col-md-4 d-flex justify-content-between" style="gap: 10px;">
    <button class="btn btn-sm" id="filter_button" style="background-color: #4CAF50; color: #fff; border-color: #4CAF50;">Filtrer</button>
    <a href="{{ route('generatepdf_salleAttente') }}?start_date={{ request('start_date') }}&end_date={{ request('end_date') }}" class="btn btn-sm" style="background-color: #2196F3; color: #fff; border-color: #2196F3;">
        <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Réservations en attente
    </a>
<a href="{{ route('generatePdf_bookingsalle') }}?start_date={{ request('start_date') ?? date('Y-m-01') }}&end_date={{ request('end_date') ?? date('Y-m-t') }}" class="btn btn-sm" style="background-color: #2196F3; color: #fff; border-color: #2196F3;">
    <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Etat des réglements
</a>






  
    

@php
    $salle = App\Models\Salle::first();
@endphp

@if($salle)
    <a href="{{ route('bookingsalle_detail', ['id' => $salle->id]) }}" class="btn btn-sm" style="background-color: #4CAF50; color: #fff; border-color: #4CAF50;">
        <i class="fa fa-plus" aria-hidden="true"></i> Nouvelle réservation
    </a>
@endif



</div>
    </form>
   
</div>
    <div class="mt-5">
  
@php
    $total = $bookingsalle->whereIn('statut', ['Payée', 'Avance'])->sum('Total');

@endphp





<div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-primary text-white rounded shadow-sm border border-2 border-light">
    <h2 class="text-white">Réservations salle</h2>
    <div class="ms-auto d-flex align-items-center">
        <span class="fs-3 fw-bold me-2">Total :</span>
        <span class="fs-3 fw-bold">{{ number_format($total, 0, ',', ' ') }} FCFA
    </div>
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

 <div class="mt-5">
<table class="table table-borderless w-75 mx-auto" id="reservation_table">
    <thead class="border-bottom">
        <tr>
            <th class="text-center">Nom</th>
            <th class="text-center">Télephone</th>
            <th class="text-center">Date</th>
            <th class="text-center">Periode</th>
            <th class="text-center">structure</th>
            <th class="text-center">CNI</th>
            <th class="text-center">Total</th>
            <th class="text-center">Statut</th>
            <th class="text-center">encaissement</th>
            <th scope="col">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($bookingsalle as $index => $booking)
        <tr class="border-bottom">
            <td>{{ $booking->name}}</td>
            <td>{{ $booking->phone }}</td>
            <td>
                @if(in_array($booking->statut, ['Payée', 'Avance']))
                    <span style="color: green">{{ $booking->date }}</span>
                @else
                    <span style="color: orange">{{ $booking->date }}</span>
                @endif
            </td>
            <td>{{ $booking->periode }}</td>
            <td>{{ $booking->Structure }}</td>
            <td>{{ $booking->cni }}</td>
            <td>{{ $booking->Total }}</td>
            <td>
                @if($booking->statut == 'Payée')
                    <span class="badge badge-success">{{ $booking->statut }}</span>
                @elseif($booking->statut == 'Avance')
                    <span class="badge badge-info">{{ $booking->statut }}</span>
                @elseif($booking->statut == 'En attente')
                    <span class="badge badge-warning">{{ $booking->statut }}</span>
                @else
                   <span class="badge badge-danger">{{ $booking->statut }}</span>

                @endif
            </td>
            <td>
                @if($booking->statut == 'Payée')
                    <span style="color: green">{{ $booking->date_paiement }}</span>
                @elseif($booking->statut == 'Avance')
                    @if(\Carbon\Carbon::parse($booking->date_paiement)->lt(\Carbon\Carbon::today()))
                        <span style="color: red">{{ $booking->date_paiement }}</span>
                    @else
                        <span style="color: green">{{ $booking->date_paiement }}</span>
                    @endif
                @elseif($booking->statut == 'En attente')
                    <span style="color: orange">{{ $booking->date_paiement }}</span>
                @else
                    {{ $booking->date_paiement }}
                @endif
            </td>
            <td>
           <div class="btn-group" role="group">
<button class="btn btn-sm btn-primary" onclick="bookreglement('{{ $booking->id }}')" {{ $booking->statut == 'Payée' || $booking->statut == 'Rejeter' ? 'disabled' : '' }}>Reglement</button>
<button class="btn btn-sm btn-warning" onclick="bookingsallereject('{{ $booking->id }}')" {{ $booking->statut == 'Payée' || $booking->statut == 'Rejeter' || $booking->statut == 'Avance' ? 'disabled' : '' }}>Rejected</button>
<button class="btn btn-sm" style="background-color: #fe0000; border-color: #fe0000; color: #fff;" onclick="bookingsalleDelete('{{ $booking->id }}')">Delete</button>   
<a href="{{ route('facture', ['id' => $booking->id]) }}" class="btn btn-sm btn-secondary {{ $booking->statut == 'En attente' || $booking->statut == 'Rejeter' ? 'disabled' : '' }}" {{ $booking->statut == 'En attente' || $booking->statut == 'Rejeter' ? 'style=pointer-events:none; cursor:not-allowed;' : '' }}>Voir la facture</a>

     </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
</div>
      </main>
    </div>
       <script>
function bookingsalleDelete(id) {
    Swal.fire({
        title: 'Êtes-vous sûr ?',
        text: "Voulez-vous vraiment supprimer la réservation ?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui, supprimer !',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href =  "{{ url('bookingsalle_delete') }}/"  + id;
        }
    });
}

function bookingsallereject(id) {
    Swal.fire({
        title: 'Êtes-vous sûr ?',
        text: "Voulez-vous vraiment rejeter la réservation ?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui, rejeter !',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href =  "{{ url('reject_bookingsalle') }}/" + id;
        }
    });
}


function bookreglement(id) {
    window.location.href = "{{ url('bookingsalle_update') }}/"  + id;
}

</script>
</body>

</html>
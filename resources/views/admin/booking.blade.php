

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


  <script>
 
window.addEventListener("load", function () {
    document.querySelector(".loader_bg").style.display = "none";
});

    </script>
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
    <form   action="/filter_booking" method="GET"    id="filter_form" class="row g-3 align-items-end">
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
    <a href="{{ route('generate_pdf') }}?start_date={{ request('start_date') }}&end_date={{ request('end_date') }}" class="btn btn-sm" style="background-color: #2196F3; color: #fff; border-color: #2196F3;">
        <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Réservations en attente
    </a>
    <a href="{{ route('generate_pdf1') }}?start_date={{ request('start_date') }}&end_date={{ request('end_date') }}" class="btn btn-sm" style="background-color: #FF9800; color: #fff; border-color: #FF9800;">
        <i class="fa fa-file-pdf-o" aria-hidden="true"></i> Réservations approuvée
    </a>
</div>
    </form>
   
</div>
<div class="mt-5">


<div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-primary text-white rounded shadow-sm border border-2 border-light">
    <h2 class="text-white">Réservations chambre</h2>
    <div class="d-flex align-items-center">
        <span class="fs-3 fw-bold me-2">Total :</span>
        <span class="fs-3 fw-bold">{{ number_format($totalApprouver, 0, ',', ' ') }} FCFA</span>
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
              <th class="text-center">Début</th>
              <th class="text-center">Fin</th>
              <th class="text-center">Chambre</th>
              <th class="text-center">Type</th>
              <th class="text-center">Personnes</th>
              <th class="text-center">Total</th>

              <th class="text-center">Statut</th>
              <th scope="col">Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($data as $index => $data)
            <tr class="border-bottom">
              <td>{{ $data->name}}</td>
              <td>{{ $data->phone }}</td>
             <td>
                @if($data->statut == 'Approuver')
                    <span style="color: green">{{ $data->start_date }}</span>
                @elseif($data->statut == 'En attente')
                    <span style="color: orange">{{ $data->start_date }}</span>
                @else
                    <span style="color: red">{{ $data->start_date }}</span>
                @endif
            </td>
               <td>
                @if($data->statut == 'Approuver')
                    <span style="color: green">{{ $data->end_date }}</span>
                @elseif($data->statut == 'En attente')
                    <span style="color: orange">{{ $data->end_date }}</span>
                @else
                    <span style="color: red">{{ $data->end_date }}</span>
                @endif
            </td>
              
                <td>{{ $data->room->room_title}}</td>
               
                 <td>{{ $data->room->room_type}}</td>
                <td>{{ $data->nombre_personnes }}</td>
                 <td>{{ $data->total }}</td>
                  
 <td>
                @if($data->statut == 'Approuver')
                    <span class="badge badge-success">{{ $data->statut }}</span>
             
                @elseif($data->statut == 'En attente')
                    <span class="badge badge-warning">{{ $data->statut }}</span>
                       
                @else
                   <span class="badge badge-danger">{{ $data->statut }}</span>
                   
                @endif
               
            </td>

   
                <td>
                   <div class="btn-group" role="group">
  <button class="btn btn-sm btn-primary" onclick="bookapprove('{{ $data->id }}')"   {{ $data->statut == 'Approuver' || $data->statut == 'Rejeter' ? 'disabled' : '' }}>Approve</button>
  <button class="btn btn-sm btn-warning" onclick="roomreject('{{ $data->id }}')"{{ $data->statut == 'Approuver' || $data->statut == 'Rejeter' ? 'disabled' : '' }}>Rejected</button>
  <button class="btn btn-sm" style="background-color: #fe0000; border-color: #fe0000; color: #fff;" onclick="roomDelete('{{ $data->id }}')">Delete</button>
</div>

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
function roomreject(id) {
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
            window.location.href =  "{{ url('reject_book') }}/" + id;
        }
    });
}

</script>
<script>


$(document).ready(function() {
    $('#select_all_checkbox').click(function() {
        var checked = $(this).prop('checked');
        $('.row_checkbox').prop('checked', checked);
    });
 
    $('.row_checkbox').click(function() {
        if ($('.row_checkbox:checked').length !== $('.row_checkbox').length) {
            $('#select_all_checkbox').prop('checked', false);
        } else {
            $('#select_all_checkbox').prop('checked', true);
        }
    });
});



function bookapprove(id) {
    Swal.fire({
        title: 'Êtes-vous sûr ?',
        text: "Voulez-vous vraiment approuver la réservation ?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui, approuver !',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href =  "{{ url('approve_book') }}/" + id;
        }
    });
}


function roomDelete(id) {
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
            window.location.href =  "{{ url('booking_delete') }}/"  + id;
        }
    });
}






</script>








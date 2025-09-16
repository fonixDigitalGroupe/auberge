
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres de la salle</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @include('admin.css')
    
<script>
    function editSalle(id) {
        window.location.href = "{{ url('salle_update') }}/" + id;
    }
    </script>
    
</head>
<body>
    <div class="grid-container">
        <!-- Header -->
        @include('admin.header')
        <!-- End Header -->
        <!-- Sidebar -->
        @include('admin.sidebar')
        <main class="main-container">
            <div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-primary text-white rounded shadow-sm border border-2 border-light">
        <h2 class="text-white">Parametre Salle</h2>
           @if($salles->isEmpty())
        <a href="{{ url('create_salle') }}" class="btn btn-light">Ajouter une salle</a>
    @endif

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
    @foreach($salles as $salle)
        <div class="card mb-3 shadow-sm border-light" style="background-color: #f7f7f7;">
            <div class="card-body">
                <h5 class="card-title text-primary" style="font-weight: bold; font-size: 18px;">{{ $salle->nom }}</h5>
                <div class="border p-3 mb-3" style="background-color: #fff; border-radius: 5px; border: 1px solid #ddd;">
                    <strong style="color: #666;">Prix :</strong>
                    {{ number_format($salle->price) }} F
                </div>
                <div class="border p-3 mb-3" style="background-color: #fff; border-radius: 5px; border: 1px solid #ddd;">
                    <strong style="color: #666;">Avance :</strong>
                    {{ number_format($salle->avance_price) }} F
                </div>
                <div class="border p-3 mb-3" style="background-color: #fff; border-radius: 5px; border: 1px solid #ddd;">
                    <strong style="color: #666;">Description :</strong>
                    {{ $salle->description }}
                </div>
                <div class="btn-group" role="group">
                    <button class="btn btn-sm btn-primary me-2" style="background-color: #337ab7; border-color: #337ab7;" onclick="editSalle('{{ $salle->id }}')"><i class="fas fa-edit"></i> Edit</button>
                    <button class="btn btn-sm btn-danger" style="background-color: #d9534f; border-color: #d9534f;" onclick="deleteSalle('{{ $salle->id }}')"><i class="fas fa-trash-alt"></i> Delete</button>
                </div>
            </div>
        </div>
    @endforeach
</div>
        
        </main>
        <script>
function deleteSalle(id) {
    Swal.fire({
        title: 'Êtes-vous sûr ?',
        text: "Voulez-vous vraiment supprimer la salle ?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Oui, supprimer !',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "{{ url('salle_delete') }}/" + id;
        }
    });
}


</script>  
    
    
</body>
</html>


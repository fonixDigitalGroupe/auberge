<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>users</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    @include('admin.css')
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
        @include('admin.header')
        @include('admin.sidebar')
        <main class="main-container">
            <div class="container mt-5">
                <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-primary text-white rounded shadow-sm border border-2 border-light">
                    <h2 class="text-white">Parametre utilisateurs</h2>
                    <a href="{{ url('create_user') }}" class="btn btn-light">Ajouter un utilisateur</a>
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
          <div class="table-responsive">
    <table class="table table-borderless">
        @foreach($data as $index => $data)
            <tr>
                <th>Nom complet</th>
                <td>{{ $data->name }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $data->email }}</td>
            </tr>
            <tr>
                <th>Téléphone</th>
                <td>{{ $data->phone }}</td>
            </tr>
            <tr>
                <th>Type</th>
                <td>{{ $data->usertype }}</td>
            </tr>
            <tr>
                <th>Actions</th>
              
<td>
    <div class="btn-group" role="group">
        <button class="btn btn-sm btn-primary me-2" onclick="roomEditForm('{{ $data->id }}')">
            <i class="fas fa-edit"></i> Edit
        </button>
        <button class="btn btn-sm" style="background-color: #fe0000; border-color: #fe0000; color: #fff;" onclick="roomDelete('{{ $data->id }}')">
            <i class="fas fa-trash-alt"></i> Delete
        </button>
    </div>
</td>


            </tr>
            <tr>
                <td colspan="2"><hr></td>
            </tr>
        @endforeach
    </table>
</div>        
                    
            </div>
        </main>
    </div>
    <script>
        function roomDelete(id) {
            Swal.fire({
                title: 'Êtes-vous sûr ?',
                text: "Voulez-vous vraiment supprimer la chambre ?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Oui, supprimer !',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ url('user_delete') }}/" + id;
                }
            });
        }

        function roomEditForm(id) {
            window.location.href = "{{ url('user_update') }}/" + id;
        }
    </script>
</body>
</html>


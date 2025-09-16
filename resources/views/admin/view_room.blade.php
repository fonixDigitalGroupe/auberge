<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chambres</title>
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
                    <h2 class="text-white">Parametre chambre</h2>
                    <a href="{{ url('create_room') }}" class="btn btn-light">Ajouter une chambre</a>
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
                                <th class="text-center">Image</th>
                                <th class="text-center">Description</th>
                                <th class="text-center">Ancienprix</th>
                                <th class="text-center">Prix</th>
                                <th class="text-center">Supplément</th>
                                <th class="text-center">Ventilateur</th>
                                <th class="text-center">Climatisateur</th>
                                <th class="text-center">Wifi</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $index => $data)
                            <tr class="border-bottom">
                                <td>{{ $data->room_title }}</td>
                                <td>
                                    <img src="{{ asset('room/' . $data->image) }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                </td>
                                <td>{{ Str::limit($data->description, 50) }}</td>
                                <td class="text-end">{{ number_format($data->old_price) }} Fcfa</td>
                                <td class="text-end">{{ number_format($data->price) }} Fcfa</td>
                                <td class="text-end">{{ number_format($data->supplement_base) }} Fcfa</td>
                                <td class="text-end">{{ number_format($data->ventilateur_price) }} Fcfa</td>
                                <td class="text-end">{{ number_format($data->air_conditioner_price) }} Fcfa</td>
                                 <td>{{ $data->wifi }}</td>
                                <td>
 
<div class="btn-group" role="group">
    <button class="btn btn-sm btn-primary me-2" onclick="roomEditForm('{{ $data->id }}')">
        <i class="fas fa-edit"></i> Edit
    </button>
    <button class="btn btn-sm btn-danger" onclick="roomDelete('{{ $data->id }}')">
        <i class="fas fa-trash-alt"></i> Delete
    </button>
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
                    window.location.href = "{{ url('room_delete') }}/" + id;
                }
            });
        }

        function roomEditForm(id) {
            window.location.href = "{{ url('room_update') }}/" + id;
        }
    </script>
</body>
</html>


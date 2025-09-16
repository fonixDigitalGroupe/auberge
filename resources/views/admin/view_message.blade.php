<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages reçus</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    @include('admin.css')
    <style>
        .message {
            background-color: #f7f7f7;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .message img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 15px;
        }
        .message-content {
            flex-grow: 1;
        }
        .message-actions {
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="grid-container">
        @include('admin.header')
        @include('admin.sidebar')
        <main class="main-container">
            <div class="container mt-5">
                <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-primary text-white rounded shadow-sm border border-2 border-light">
                    <h2 class="text-white">Messages reçus</h2>
                </div>
                @if(session()->has('success'))
                    <div class="alert alert-success">
                        {{ session()->get('success') }}
                    </div>
                @endif
                @if(session()->has('error'))
                    <div class="alert alert-danger">
                        {{ session()->get('error') }}
                    </div>
                @endif
                <div class="mt-5">
                    @foreach($contact as $item)
                        <div class="message d-flex">
                            <img src="{{ asset('images/profil.png') }}" alt="Photo de profil">
                            <div class="message-content">
                                <p>{{ $item->message }}</p>
                                <p class="text-muted">{{ $item->name }} - {{ $item->email }} - {{ $item->phone }} - {{ $item->created_at }}</p>
                                <div class="message-actions">
                                    <button type="submit" class="btn btn-danger" onclick="roomDelete('{{ $item->id }}')">
                                        <i class="fa-solid fa-trash-can"></i>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </main>
    </div>
    <script>
        function roomDelete(id) {
            Swal.fire({
                title: 'Êtes-vous sûr ?',
                text: "Voulez-vous vraiment supprimer le message ?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Oui, supprimer !',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ url('message_delete') }}/" + id;
                }
            });
        }
    </script>
</body>
</html>

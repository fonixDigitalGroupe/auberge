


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
                    <h4>Modifier la chambre</h4>
                </div>
                <div class="card-body">



                 <form action="{{ url('room_edit', $room->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group row">
                            <label for="title" class="col-md-2 col-form-label">Nom </label>
                            <div class="col-md-10">
                                <input type="text" id="title" name="title" class="form-control" value="{{ $room->room_title }}" required>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="description" class="col-md-2 col-form-label">Description</label>
                            <div class="col-md-10">
                                <textarea id="description" name="description" class="form-control" required>{{ $room->description }}</textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="type" class="col-md-2 col-form-label">Type</label>
                            <div class="col-md-10">
                                <div class="d-flex flex-wrap">
                                  
<div class="custom-control custom-checkbox mr-3">
    <input type="checkbox" id="type_regular" name="type[]" value="Régulier" class="custom-control-input" {{ in_array('Régulier', explode(',', $room->room_type)) ? 'checked' : '' }}>
    <label class="custom-control-label" for="type_regular">Passage</label>
</div>
<div class="custom-control custom-checkbox mr-3">
    <input type="checkbox" id="type_suite" name="type[]" value="Suite" class="custom-control-input" {{ in_array('Suite', explode(',', $room->room_type)) ? 'checked' : '' }}>
    <label class="custom-control-label" for="type_suite">Suite</label>
</div>
<div class="custom-control custom-checkbox mr-3">
    <input type="checkbox" id="type_premium" name="type[]" value="Prémium" class="custom-control-input" {{ in_array('Prémium', explode(',', $room->room_type)) ? 'checked' : '' }}>
    <label class="custom-control-label" for="type_premium">VIP</label>
</div>

                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label for="price" class="col-md-4 col-form-label">Prix de base</label>
                                    <div class="col-md-8">
                                        <input type="text" id="price" name="price" class="form-control" value="{{ $room->price }}" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="old_price" class="col-md-4 col-form-label">Ancien prix</label>
                                    <div class="col-md-8">
                                        <input type="text" id="old_price" name="old_price" class="form-control" value="{{ $room->old_price }}">
                                    </div>
                                </div>
                                
<div class="form-group row">
    <label for="supplement_base" class="col-md-4 col-form-label">Supplément de base</label>
    <div class="col-md-8">
        <input type="text" id="supplement_base" name="supplement_base" class="form-control" value="{{ $room->supplement_base }}">
    </div>
</div>

                                <div class="form-group row">
                                    <label for="wifi" class="col-md-4 col-form-label">Wifi</label>
                                    <div class="col-md-8">
                                        <div class="d-flex flex-wrap">
                                            <div class="custom-control custom-radio mr-3">
                                                <input type="radio" id="wifi_oui" name="wifi" value="Oui" class="custom-control-input" {{ $room->wifi == 'Oui' ? 'checked' : '' }} required>
                                                <label class="custom-control-label" for="wifi_oui">Oui</label>
                                            </div>
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="wifi_non" name="wifi" value="Non" class="custom-control-input" {{ $room->wifi == 'Non' ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="wifi_non">Non</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h5>Climatiseur</h5>
                                <div class="form-group row">
                                    <label for="air_conditioner_price" class="col-md-4 col-form-label">Prix</label>
                                    <div class="col-md-8">
                                        <input type="text" id="air_conditioner_price" name="air_conditioner_price" class="form-control" value="{{ $room->air_conditioner_price }}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="climatiseur_supplement" class="col-md-4 col-form-label">Supplément</label>
                                    <div class="col-md-8">
                                        <input type="text" id="climatiseur_supplement" name="climatiseur_supplement" class="form-control" value="{{ $room->climatiseur_supplement }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Ventilateur</h5>
                                <div class="form-group row">
                                    <label for="ventilateur_price" class="col-md-4 col-form-label">Prix</label>
                                    <div class="col-md-8">
                                        <input type="text" id="ventilateur_price" name="ventilateur_price" class="form-control" value="{{ $room->ventilateur_price }}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="ventilateur_supplement" class="col-md-4 col-form-label">Supplément</label>
                                    <div class="col-md-8">
                                        <input type="text" id="ventilateur_supplement" name="ventilateur_supplement" class="form-control" value="{{ $room->ventilateur_supplement }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="image" class="col-md-2 col-form-label">Image</label>
                            <div class="col-md-10">
                                <label for="image" class="image-upload">
                                    <img id="image-preview" src="{{ asset('room/' . $room->image) }}" alt="Image preview" style="width: 100px; height: 100px; object-fit: cover; border-radius: 5px; cursor: pointer;">
                                    <input type="file" id="image" name="image" class="d-none">
                                </label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary">Enregistrer</button>
                        <a href="{{ url('view_room') }}" class="btn btn-sm btn-danger">Annuler</a>
                    </form>
   
                </div>
            </div>
        </main>
        <script>
            const imageInput = document.getElementById('image');
            const imagePreview = document.getElementById('image-preview');
            imageInput.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = () => {
                        imagePreview.src = reader.result;
                    };
                    reader.readAsDataURL(file);
                } else {
                    imagePreview.src = '';
                }
            });
        </script>
        <!-- End Main -->
    </div>
    <!-- Scripts -->
</body>
</html>

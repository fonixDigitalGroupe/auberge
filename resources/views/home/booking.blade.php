@extends('layouts.app')

@section('title', 'Réserver une chambre - BBC Hotel')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h2 class="h4 mb-0">Réserver une chambre</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('add_booking') }}" method="POST" id="bookingForm">
                        @csrf
                        
                        <!-- Informations de séjour -->
                        <div class="mb-4">
                            <h5 class="mb-3">Votre séjour</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="startDate" class="form-label">Date d'arrivée</label>
                                    <input type="date" class="form-control @error('startDate') is-invalid @enderror" 
                                           id="startDate" name="startDate" required 
                                           min="{{ $today }}" value="{{ old('startDate', $today) }}">
                                    @error('startDate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="endDate" class="form-label">Date de départ</label>
                                    <input type="date" class="form-control @error('endDate') is-invalid @enderror" 
                                           id="endDate" name="endDate" required 
                                           min="{{ $tomorrow }}" value="{{ old('endDate', $tomorrow) }}">
                                    @error('endDate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="adults" class="form-label">Nombre d'adultes</label>
                                    <select class="form-select @error('adults') is-invalid @enderror" 
                                            id="adults" name="adults" required>
                                        @for($i = 1; $i <= 6; $i++)
                                            <option value="{{ $i }}" {{ old('adults') == $i ? 'selected' : ($i == 2 ? 'selected' : '') }}>
                                                {{ $i }} {{ $i === 1 ? 'adulte' : 'adultes' }}
                                            </option>
                                        @endfor
                                    </select>
                                    @error('adults')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="children" class="form-label">Enfants (moins de 12 ans)</label>
                                    <select class="form-select" id="children" name="children">
                                        @for($i = 0; $i <= 4; $i++)
                                            <option value="{{ $i }}" {{ old('children') == $i ? 'selected' : '' }}>
                                                {{ $i }} {{ $i <= 1 ? 'enfant' : 'enfants' }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Sélection de la chambre -->
                        <div class="mb-4">
                            <h5 class="mb-3">Choisissez votre chambre</h5>
                            @if($rooms->count() > 0)
                                <div class="row g-4">
                                    @foreach($rooms as $room)
                                        <div class="col-md-6">
                                            <div class="card h-100 border-0 shadow-sm">
                                                <img src="{{ asset($room->image_path ?? 'images/room-placeholder.jpg') }}" 
                                                     class="card-img-top" alt="{{ $room->name }}">
                                                <div class="card-body">
                                                    <h5 class="card-title">{{ $room->name }}</h5>
                                                    <p class="card-text text-muted">{{ Str::limit($room->description, 100) }}</p>
                                                    <ul class="list-unstyled">
                                                        <li><i class="fas fa-user-friends me-2"></i> Jusqu'à {{ $room->max_occupancy }} personnes</li>
                                                        <li><i class="fas fa-ruler-combined me-2"></i> {{ $room->size }} m²</li>
                                                        @if($room->has_breakfast)
                                                            <li><i class="fas fa-coffee me-2"></i> Petit-déjeuner inclus</li>
                                                        @endif
                                                    </ul>
                                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                                        <h5 class="mb-0 text-primary">{{ number_format($room->price, 0, ',', ' ') }} FCFA<span class="text-muted small d-block">/nuit</span></h5>
                                                        <button type="button" class="btn btn-outline-primary select-room" 
                                                                data-room-id="{{ $room->id }}" data-room-price="{{ $room->price }}">
                                                            Choisir cette chambre
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <input type="hidden" name="room_id" id="selectedRoomId" value="{{ old('room_id') }}">
                            @else
                                <div class="alert alert-warning">
                                    Aucune chambre disponible pour le moment.
                                </div>
                            @endif
                        </div>
                        
                        <!-- Informations personnelles -->
                        <div class="mb-4">
                            <h5 class="mb-3">Vos informations personnelles</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Nom complet</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Adresse email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Téléphone</label>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" required>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label for="special_requests" class="form-label">Demandes spéciales (optionnel)</label>
                                    <textarea class="form-control" id="special_requests" name="special_requests" 
                                              rows="3" placeholder="Lit bébé, allergie, etc.">{{ old('special_requests') }}</textarea>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Récapitulatif et paiement -->
                        <div class="bg-light p-4 rounded mb-4">
                            <h5 class="mb-3">Récapitulatif de votre réservation</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Arrivée :</strong> <span id="arrivalDate">-</span></p>
                                    <p class="mb-1"><strong>Départ :</strong> <span id="departureDate">-</span></p>
                                    <p class="mb-1"><strong>Durée :</strong> <span id="duration">-</span></p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Chambre :</strong> <span id="roomName">-</span></p>
                                    <p class="mb-1"><strong>Prix par nuit :</strong> <span id="roomPrice">-</span> FCFA</p>
                                    <p class="mb-0"><strong>Total estimé :</strong> <span id="totalPrice" class="h5 text-primary">-</span> FCFA</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ url('/') }}" class="btn btn-outline-secondary me-md-2">Annuler</a>
                            <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                                <i class="fas fa-credit-card me-2"></i>Procéder au paiement
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Éléments du DOM
    const startDateInput = document.getElementById('startDate');
    const endDateInput = document.getElementById('endDate');
    const adultsSelect = document.getElementById('adults');
    const childrenSelect = document.getElementById('children');
    const roomButtons = document.querySelectorAll('.select-room');
    const selectedRoomId = document.getElementById('selectedRoomId');
    const submitBtn = document.getElementById('submitBtn');
    
    // Éléments de récapitulatif
    const arrivalDateSpan = document.getElementById('arrivalDate');
    const departureDateSpan = document.getElementById('departureDate');
    const durationSpan = document.getElementById('duration');
    const roomNameSpan = document.getElementById('roomName');
    const roomPriceSpan = document.getElementById('roomPrice');
    const totalPriceSpan = document.getElementById('totalPrice');
    
    // Mettre à jour les dates minimales
    function updateMinDates() {
        const today = new Date();
        const tomorrow = new Date(today);
        tomorrow.setDate(tomorrow.getDate() + 1);
        
        startDateInput.min = formatDate(today);
        endDateInput.min = formatDate(tomorrow);
        
        if (new Date(startDateInput.value) >= new Date(endDateInput.value)) {
            endDateInput.value = formatDate(tomorrow);
        }
        
        updateSummary();
    }
    
    // Formater une date au format YYYY-MM-DD
    function formatDate(date) {
        return date.toISOString().split('T')[0];
    }
    
    // Calculer le nombre de nuits entre deux dates
    function calculateNights(start, end) {
        const oneDay = 24 * 60 * 60 * 1000; // heures*minutes*secondes*millisecondes
        const startDate = new Date(start);
        const endDate = new Date(end);
        return Math.round(Math.abs((startDate - endDate) / oneDay));
    }
    
    // Mettre à jour le récapitulatif
    function updateSummary() {
        const startDate = new Date(startDateInput.value);
        const endDate = new Date(endDateInput.value);
        const nights = calculateNights(startDate, endDate);
        const roomPrice = parseFloat(selectedRoomId.dataset.price || 0);
        const total = nights * roomPrice;
        
        // Mettre à jour l'affichage
        arrivalDateSpan.textContent = startDate.toLocaleDateString('fr-FR', { 
            weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' 
        });
        
        departureDateSpan.textContent = endDate.toLocaleDateString('fr-FR', { 
            weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' 
        });
        
        durationSpan.textContent = `${nights} ${nights > 1 ? 'nuits' : 'nuit'}`;
        
        if (selectedRoomId.value) {
            roomNameSpan.textContent = selectedRoomId.dataset.roomName || '-';
            roomPriceSpan.textContent = roomPrice.toLocaleString('fr-FR');
            totalPriceSpan.textContent = total.toLocaleString('fr-FR');
            
            // Activer le bouton de soumission
            submitBtn.disabled = false;
        } else {
            roomNameSpan.textContent = '-';
            roomPriceSpan.textContent = '-';
            totalPriceSpan.textContent = '-';
            
            // Désactiver le bouton de soumission
            submitBtn.disabled = true;
        }
    }
    
    // Gestionnaire d'événements pour la sélection d'une chambre
    roomButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Retirer la classe active de tous les boutons
            roomButtons.forEach(btn => {
                btn.closest('.card').classList.remove('border-primary', 'border-2');
                btn.classList.remove('btn-primary');
                btn.classList.add('btn-outline-primary');
            });
            
            // Ajouter la classe active au bouton sélectionné
            this.closest('.card').classList.add('border-primary', 'border-2');
            this.classList.remove('btn-outline-primary');
            this.classList.add('btn-primary');
            
            // Mettre à jour les données de la chambre sélectionnée
            const roomId = this.dataset.roomId;
            const roomPrice = this.dataset.roomPrice;
            const roomName = this.closest('.card').querySelector('.card-title').textContent;
            
            selectedRoomId.value = roomId;
            selectedRoomId.dataset.price = roomPrice;
            selectedRoomId.dataset.roomName = roomName;
            
            // Mettre à jour le récapitulatif
            updateSummary();
        });
    });
    
    // Écouteurs d'événements
    startDateInput.addEventListener('change', updateSummary);
    endDateInput.addEventListener('change', updateSummary);
    
    // Initialiser
    updateMinDates();
    
    // Si une chambre est présélectionnée (retour après erreur de validation)
    if (selectedRoomId.value) {
        const roomCard = document.querySelector(`.select-room[data-room-id="${selectedRoomId.value}"]`);
        if (roomCard) {
            roomCard.dispatchEvent(new Event('click'));
        }
    }
});
</script>
@endpush

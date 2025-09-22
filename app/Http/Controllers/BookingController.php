<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmation;
use App\Mail\BookingNotification;
use Carbon\Carbon;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    /**
     * Affiche le formulaire de réservation
     */
    public function create($roomId = null)
    {
        $room = null;
        $roomTypes = RoomType::with(['rooms' => function($query) {
            $query->where('status', 'available');
        }])->get();

        if ($roomId) {
            $room = Room::with('roomType', 'photos', 'amenities')->findOrFail($roomId);
        }

        return view('bookings.create', compact('room', 'roomTypes'));
    }

    /**
     * Traite la soumission du formulaire de réservation
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'adults' => 'required|integer|min:1|max:10',
            'children' => 'nullable|integer|min:0|max:10',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'special_requests' => 'nullable|string|max:2000',
            'payment_method' => 'required|in:credit_card,paypal,bank_transfer',
        ]);

        $room = Room::findOrFail($validated['room_id']);
        
        // Vérifier la disponibilité de la chambre
        if (!$room->isAvailable($validated['check_in'], $validated['check_out'])) {
            return back()->with('error', 'Désolé, cette chambre n\'est plus disponible pour les dates sélectionnées.')->withInput();
        }

        // Calculer le nombre de nuits
        $checkIn = Carbon::parse($validated['check_in']);
        $checkOut = Carbon::parse($validated['check_out']);
        $nights = $checkIn->diffInDays($checkOut);
        
        // Calculer le prix total
        $basePrice = $room->price * $nights;
        $taxes = $basePrice * ($room->tax_rate / 100);
        $totalAmount = $basePrice + $taxes;

        // Créer la réservation
        $booking = new Booking([
            'booking_number' => 'BK-' . strtoupper(Str::random(8)),
            'room_id' => $room->id,
            'user_id' => auth()->id(),
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'adults' => $validated['adults'],
            'children' => $validated['children'] ?? 0,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'special_requests' => $validated['special_requests'] ?? null,
            'base_price' => $room->price,
            'tax_amount' => $taxes,
            'total_amount' => $totalAmount,
            'payment_method' => $validated['payment_method'],
            'status' => 'pending',
            'cancellation_policy' => $this->getCancellationPolicy($room, $checkIn),
        ]);

        $booking->save();

        // Envoyer les emails de confirmation
        Mail::to($validated['email'])->send(new BookingConfirmation($booking));
        Mail::to(config('mail.admin_email'))->send(new BookingNotification($booking));

        return redirect()->route('bookings.show', $booking->id)
            ->with('success', 'Votre réservation a été enregistrée avec succès !');
    }

    /**
     * Affiche les détails d'une réservation
     */
    public function show($id)
    {
        $booking = Booking::with('room', 'room.photos')
            ->where('id', $id)
            ->where(function($query) {
                $query->where('user_id', auth()->id())
                      ->orWhere('email', auth()->user()?->email ?? request()->email);
            })
            ->firstOrFail();

        return view('bookings.show', compact('booking'));
    }

    /**
     * Annule une réservation
     */
    public function cancel($id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'confirmed'])
            ->firstOrFail();

        // Vérifier si l'annulation est possible
        $cancellationDeadline = Carbon::parse($booking->check_in)->subDays($booking->room->cancellation_days);
        
        if (now()->gt($cancellationDeadline)) {
            return back()->with('error', 'La période d\'annulation gratuite est dépassée.');
        }

        $booking->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        // Envoyer un email de confirmation d'annulation
        // Mail::to($booking->email)->send(new BookingCancellation($booking));

        return back()->with('success', 'Votre réservation a été annulée avec succès.');
    }

    /**
     * Génère la politique d'annulation en fonction des conditions de la chambre
     */
    private function getCancellationPolicy($room, $checkInDate)
    {
        $cancellationDeadline = $checkInDate->copy()->subDays($room->cancellation_days);
        $now = now();
        
        if ($room->is_refundable) {
            if ($now->lt($cancellationDeadline)) {
                return "Annulation gratuite jusqu'au " . $cancellationDeadline->format('d/m/Y') . ". " .
                       "Annulation avant le " . $cancellationDeadline->format('d/m/Y') . " pour un remboursement intégral (moins les frais de service).";
            } else {
                return "Annulation avant le " . $cancellationDeadline->format('d/m/Y') . " pour un remboursement partiel. " .
                       "Des frais d'annulation de " . number_format($room->cancellation_fee, 2) . " " . config('app.currency') . " s'appliquent.";
            }
        } else {
            return "Non remboursable - Aucun remboursement en cas d'annulation ou de modification.";
        }
    }

    /**
     * Affiche l'historique des réservations de l'utilisateur
     */
    public function history()
    {
        $bookings = Booking::with('room')
            ->where('user_id', auth()->id())
            ->orWhere('email', auth()->user()->email)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('bookings.history', compact('bookings'));
    }

    /**
     * Affiche le formulaire de recherche de disponibilité
     */
    public function search(Request $request)
    {
        $validated = $request->validate([
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'adults' => 'required|integer|min:1|max:10',
            'children' => 'nullable|integer|min:0|max:10',
            'room_type_id' => 'nullable|exists:room_types,id',
            'amenities' => 'nullable|array',
            'amenities.*' => 'exists:hotel_amenities,id',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0|gt:min_price',
        ]);

        $query = Room::with(['roomType', 'photos' => function($q) {
            $q->where('is_primary', true);
        }])
            ->available($validated['check_in'], $validated['check_out'], $validated['adults'] + ($validated['children'] ?? 0));

        // Filtres supplémentaires
        if (!empty($validated['room_type_id'])) {
            $query->where('room_type_id', $validated['room_type_id']);
        }

        if (!empty($validated['amenities'])) {
            $query->withAmenities($validated['amenities']);
        }

        if (!empty($validated['min_price'])) {
            $query->where('price', '>=', $validated['min_price']);
        }

        if (!empty($validated['max_price'])) {
            $query->where('price', '<=', $validated['max_price']);
        }

        $rooms = $query->paginate(9);
        $roomTypes = RoomType::all();
        $amenities = HotelAmenity::all();

        return view('bookings.search', compact('rooms', 'validated', 'roomTypes', 'amenities'));
    }
}

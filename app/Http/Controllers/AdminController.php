<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Room;
use App\Models\Booking;
use App\Models\Salle;
use App\Models\Bookingsalle;

use Illuminate\Support\Facades\Auth;

use App\Models\Parametressalle;


class AdminController extends Controller
{
    public function index()
    {
        
          if(Auth::id())
          {
 
         $usertype=Auth()->user()->usertype;

               
               if($usertype=='admin')
                {
                       
                   return view ('admin.index');

                } 
               else
                {
                   return redirect()->back();

                } 

          }
     }
     public function home()
      {
         $room = Room::all();
        return view ('home.index',compact('room'));
      }

       public function create_room()
      {
        return view ('admin.create_room');
      }

public function add_room(Request $request)
{
    // Validation des données
    $validatedData = $request->validate([
        'title' => 'required|string',
        'description' => 'required|string',
        'price' => 'numeric|min:0|max:2147483647',
        'old_price' => 'numeric|min:0|max:2147483647',
        'type' => 'required|array',
        'wifi' => 'required|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        'climatiseur_supplement' => 'numeric|min:0|max:2147483647',
        'ventilateur_supplement' => 'numeric|min:0|max:2147483647',
        'air_conditioner_price' => 'numeric|min:0|max:2147483647',
        'ventilateur_price' => 'numeric|min:0|max:2147483647',
        'supplement_base' => 'numeric|min:0|max:2147483647',
    ]);

    // Enregistrement des données
    $room = new Room();
    $room->room_title = $validatedData['title'];
    $room->description = $validatedData['description'];
    $room->price = $validatedData['price'];
    $room->old_price = $validatedData['old_price'];
    $room->wifi = $validatedData['wifi'];
    $room->room_type = implode(',', $request->input('type'));
    $room->climatiseur_supplement = $validatedData['climatiseur_supplement'] ?? null;
    $room->ventilateur_supplement = $validatedData['ventilateur_supplement'] ?? null;
    $room->air_conditioner_price = $validatedData['air_conditioner_price'] ?? null;
    $room->ventilateur_price = $validatedData['ventilateur_price'] ?? null;
    $room->supplement_base = $validatedData['supplement_base'] ?? null;

    // Traitement de l'image
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imagename = time().'.'.$image->getClientOriginalExtension();
        $image->move(public_path('room'), $imagename);
        $room->image = $imagename;
    }

    // Sauvegarde des données
    
        $room->save();
        return redirect('/view_room')->with('success', 'Chambre ajoutée avec succès!');
 
}




      
public function view_booking() {
    
    $data = Room::latest()->get();
    return view('admin.view_booking', compact('data'));
}

public function view_salle()

      {
     $salles = Salle::all();

         return view('admin.salle', compact('salles'));
      }  


public function view_room()

      {
     $data = Room::all();

         return view('admin.view_room', compact('data'));
      }   

public function room_delete($id)
{
    $data = Room::find($id);
    if ($data) {
        $bookings = Booking::where('room_id', $id)->count();
        if ($bookings > 0) {
            // Afficher un message d'erreur
            return redirect()->back()->with('error', 'Impossible de supprimer la chambre car elle a des réservations.');
        } else {
            $data->delete();
            // Afficher un message de succès
            return redirect()->back()->with('success', 'Chambre supprimée avec succès.');
        }
    }
    // Si la chambre n'existe pas, afficher un message d'erreur
    return redirect()->back()->with('error', 'Chambre non trouvée.');
}



public function room_update($id)
{
    $room = Room::find($id);
    return view('admin.room_update', compact('room'));
}

public function room_edit(Request $request, $id)
{
    $validatedData = $request->validate([
        'title' => 'required|string',
        'description' => 'required|string',
        'price' => 'numeric|min:0|max:2147483647',
        'old_price' => 'numeric|min:0|max:2147483647',
        'wifi' => 'required|string',
        'air_conditioner_price' => 'numeric|min:0|max:2147483647',
        'climatiseur_supplement' => 'numeric|min:0|max:2147483647',
        'ventilateur_price' => 'numeric|min:0|max:2147483647',
        'ventilateur_supplement' => 'numeric|min:0|max:2147483647',
        'supplement_base' => 'numeric|min:0|max:2147483647',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $room = Room::find($id);
    $room->room_title = $validatedData['title'];
    $room->description = $validatedData['description'];
    $room->price = $validatedData['price'];
    $room->old_price = $validatedData['old_price'];
    $room->wifi = $validatedData['wifi'];
    $room->room_type = implode(',', $request->input('type'));
    $room->climatiseur_supplement = $validatedData['climatiseur_supplement'] ?? null;
    $room->ventilateur_supplement = $validatedData['ventilateur_supplement'] ?? null;
    $room->air_conditioner_price = $validatedData['air_conditioner_price'] ?? null;
    $room->ventilateur_price = $validatedData['ventilateur_price'] ?? null;
    $room->supplement_base = $validatedData['supplement_base'] ?? null;

    if ($request->hasFile('image')) {
        // Supprimer l'ancienne image si elle existe
        if ($room->image && file_exists(public_path('room/' . $room->image))) {
            unlink(public_path('room/' . $room->image));
        }

        // Télécharger la nouvelle image
        $image = $request->file('image');
        $imageName = time().'.'.$image->extension();
        $image->move(public_path('room'), $imageName);
        $room->image = $imageName;
    }

    try {
        $room->save();
        return redirect('/view_room')->with('success', 'Chambre modifiée avec succès!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Erreur lors de la modification : ' . $e->getMessage());
    }
}








public function bookings(Request $request)
{
    $currentYear = date('Y');
    $currentMonth = date('m');
    $start_date = date('Y-m-01', strtotime($currentYear . '-' . $currentMonth . '-01'));
    $end_date = date('Y-m-t', strtotime($currentYear . '-' . $currentMonth . '-01'));

    if ($request->has('start_date') && $request->has('end_date')) {
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');
    }

    $data = Booking::whereBetween('start_date', [$start_date, $end_date])
        ->orWhereBetween('end_date', [$start_date, $end_date])
        ->orderBy('id', 'desc')
        ->get();

    $totalApprouver = 0;
    foreach ($data as $reservation) {
        if ($reservation->statut == 'Approuver') {
            $totalApprouver += $reservation->total; 
        }
    }
    return view('admin.booking', compact('data','totalApprouver'));
}






     public function booking_delete($id)
{
    $data = Booking::find($id);
    if ($data) {
        $data->delete();
    }
    return redirect()->back();
}
   

     public function approve_book($id)
{
    $booking = Booking::find($id);
     $booking->statut='Approuver';
     $booking->save();
   
    return redirect()->back();
}

     public function reject_book($id)
{
    $booking = Booking::find($id);
     $booking->statut='Rejeter';
     $booking->save();
   
    return redirect()->back();
}

public function filter_booking(Request $request)
{
    $start_date = $request->input('start_date');
    $end_date = $request->input('end_date');
    $data = Booking::whereBetween('start_date', [$start_date, $end_date])
        ->orWhereBetween('end_date', [$start_date, $end_date])
        ->orderBy('id', 'desc')
        ->get();
    $totalApprouver = 0;
    foreach ($data as $reservation) {
        if ($reservation->statut == 'Approuver') {
            $totalApprouver += $reservation->total; 
        }
    }
    return view('admin.booking', compact('data','totalApprouver'));
}







public function add_salle(Request $request)
 {

  $validatedData = $request->validate([
        
        'description' => 'required|string',
        'price' => 'numeric|min:0|max:2147483647',
        'avance_price' => 'numeric|min:0|max:2147483647',
           'nom' => 'required|string',
        
    ]);
    $salle = new Salle();
    $salle->price = $validatedData['price'];
    $salle->nom = $validatedData['nom'];
    $salle->description= $validatedData['description'];
    $salle->avance_price = $validatedData['avance_price'];
    $salle->save();
        return redirect('view_salle')->with('success', 'Salle ajoutée avec succès!');
 
    
}

public function create_salle()
{
    $salle = Salle::first();
    return view('admin.create_salle', compact('salle'));
}





public function salle_delete($id)
{
    $salle = salle::find($id);

    if ($salle) {
        if ($salle->bookingsalle()->exists()) {
            return redirect()->back()->with('error', 'Impossible de supprimer cette salle car elle a des réservations associées.');
        } else {
            $salle->delete();
            return redirect()->back()->with('success', 'Salle supprimée avec succès.');
        }
    } else {
        return redirect()->back()->with('error', 'Salle non trouvée.');
    }
}




public function salle_edit(Request $request, $id)
 {

  $validatedData = $request->validate([
        
        'description' => 'required|string',
        'price' => 'numeric|min:0|max:2147483647',
        'avance_price' => 'numeric|min:0|max:2147483647',
           'nom' => 'required|string',
        
    ]);
    $salle = Salle::find($id);
    $salle->price = $validatedData['price'];
    $salle->nom = $validatedData['nom'];
    $salle->description= $validatedData['description'];
    $salle->avance_price = $validatedData['avance_price'];
    $salle->save();
        return redirect('/view_salle')->with('success', 'Salle modifier avec succès!');
 
   
        
       
}

public function salle_update($id)
{
    $salle = Salle::find($id);
    return view('admin.salle_update', compact('salle'));
}


public function searchSalle(Request $request)
{
    $date = $request->input('date');
    $periode = $request->input('periode');

    $existingBooking = Bookingsalle::where('date', $date)
        ->where('periode', $periode)
        ->first();

    if ($existingBooking) {
        return response()->json([
            'available' => false,
            'message' => 'La salle est prise'
        ]);
    } else {
        return response()->json([
            'available' => true,
            'message' => 'La salle est disponible'
        ]);
    }
}


      



public function view_bookingsalle(Request $request)
{
    $currentYear = date('Y');
    $currentMonth = date('m');
    $start_date = date('Y-m-01', strtotime($currentYear . '-' . $currentMonth . '-01'));
    $end_date = date('Y-m-t', strtotime($currentYear . '-' . $currentMonth . '-01'));

    if ($request->has('start_date') && $request->has('end_date')) {
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');
    }

    $bookingsalle = Bookingsalle::whereBetween('date', [$start_date, $end_date])
        ->orderBy('id', 'desc')
        ->get();
    return view('admin.view_bookingsalle', compact('bookingsalle'));
}






public function bookingsalle_detail($id)
{
    $salle = Salle::find($id);

    if (!$salle) {
        abort(404);
    }

    // Votre code pour afficher les détails de la salle
    return view('admin.create_bookingsalle', compact('salle'));
}



public function bookingsalle_delete($id) {
    $booking = Bookingsalle::find($id);
    if ($booking) {
        $booking->delete();
       return redirect()->back();
    } else {
       return redirect()->back();
    }
}


public function bookingsalle_edit(Request $request, $id)
 {

  $validatedData = $request->validate([
        
        'name' => 'required',
        'periode' => 'required',
        'email' => 'required',
        'structure' => 'required',
        'description' => 'required',
        'cni' => 'required',
        'phone' => 'required|numeric',
        'total' => 'required|numeric',
        'date' => 'required|date',
        'date_paiement' => 'required|date',
        
        
    ]);
    $booking = Bookingsalle::find($id);
    $booking->name = $validatedData['name'];
    $booking->periode = $validatedData['periode'];
    $booking->email= $validatedData['email'];
    $booking->Structure = $validatedData['structure'];
    $booking->description = $validatedData['description'];
    $booking->cni = $validatedData['cni'];
    $booking->phone = $validatedData['phone'];
    $booking->Total = $validatedData['total'];
    $booking->date = $validatedData['date'];
    $booking->date_paiement = $validatedData['date_paiement'];
      $price = $booking->salle->price; // Définir la variable $price

     if ($request->total == $price) {
        $booking->statut = 'Payée';
    } else {
        $booking->statut = 'Avance';
    }
    $booking->save();
    return redirect('/view_bookingsalle')->with('success', 'Réglement éffectué avec succès!');
 

}
 
public function checkAvailability(Request $request)
{
    $request->validate([
        'date' => 'required|date',
        'periode' => 'required',
    ]);

   $booking = Bookingsalle::where('date', $request->date)
    ->where('periode', $request->periode)
    ->where('statut', '!=', 'En attente')
    ->first();


    session(['date' => $request->date]);
    session(['periode' => $request->periode]);

    return $this->handleBookingResponse($booking);
}

private function handleBookingResponse($booking)
{
    if ($booking) {
        return $this->bookingNotAvailableResponse();
    } else {
        return $this->bookingAvailableResponse();
    }
}

private function bookingNotAvailableResponse()
{
    return back()->with('message', 'Désolé, la salle est déjà réservée pour cette date et période.')
        ->with('disponible', false);
}

private function bookingAvailableResponse()
{
    return back()->with('message', 'La salle est disponible pour cette date et période. Vous pouvez procéder à la réservation.')
        ->with('disponible', true);
}


public function sallereservation(Request $request) {
    $date = $request->input('date');
    $periode = urldecode($request->input('periode'));
    // Traitement des données
    return view('home.sallereservation', compact('date', 'periode'));
}



public function bookingsalle_update($id)
{
    $booking = Bookingsalle::find($id);
    $salle = $booking->salle; // En supposant que vous avez défini la relation dans votre modèle Bookingsalle
    return view('admin.bookingsalle_update', compact('booking', 'salle'));
}




    public function reject_bookingsalle($id)
{
    $booking = Bookingsalle::find($id);
     $booking->statut='Rejeter';
     $booking->save();
   
    return redirect()->back();
}



public function filter_bookingsalle(Request $request)
{
    // Récupère les dates de début et de fin
    $start_date = $request->input('start_date');
    $end_date = $request->input('end_date');

    // Filtre les réservations en fonction des dates
    $bookingsalle = Bookingsalle::whereBetween('date', [$start_date, $end_date])
        ->orderBy('id', 'desc')
        ->get();

    // Retourne les réservations filtrées
    return view('admin.view_bookingsalle', compact('bookingsalle'));
}


public function view_user()

      {
     $data = User::all();

         return view('admin.view_user', compact('data'));
      }   

  

       public function create_user()
      {
        return view ('admin.create_user');
      }




      

public function add_user(Request $request)
{
    // Validation des données
    $validatedData = $request->validate([
        'name' => 'required|string',
        'email' => 'required|string|email|unique:users',
        'usertype' => 'required|string',
        'phone' => 'required|string',
        'password' => 'required|string',
    ]);

    $data = new User();
    $data->name = $validatedData['name'];
    $data->email = $validatedData['email'];
    $data->usertype = $validatedData['usertype'];
    $data->phone = $validatedData['phone'];
    $data->password = Hash::make($validatedData['password']);
    $data->save();

    return redirect('/view_user')->with('success', 'Utilisateur ajouté avec succès!');
}

public function user_update($id)
{
    $data = User::find($id);
    return view('admin.user_update', compact('data'));
}



public function user_edit(Request $request, $id)
{
    // Validation des données
    $validatedData = $request->validate([
        'name' => 'required|string',
        'email' => 'required|string|email|unique:users,email,' . $id,
        'usertype' => 'required|string',
        'phone' => 'required|string',
    ]);

    $user = User::find($id);
    if ($user) {
        $user->name = $validatedData['name'];
        $user->email = $validatedData['email'];
        $user->usertype = $validatedData['usertype'];
        $user->phone = $validatedData['phone'];

        // Si un nouveau mot de passe est fourni, mettez-le à jour
        if ($request->has('password') && !empty($request->input('password'))) {
            $request->validate([
                'password' => 'required|string',
            ]);
            $user->password = Hash::make($request->input('password'));
        }

        $user->save();
        return redirect('/view_user')->with('success', 'Utilisateur mis à jour avec succès!');
    } else {
        return redirect('/view_user')->with('error', 'Utilisateur non trouvé.');
    }
}


public function user_delete($id)
{
    $count = User::count();
    if ($count <= 1) {
        return redirect()->back()->with('error', 'Impossible de supprimer le dernier utilisateur.');
    }

    $data = User::find($id);
    if ($data) {
        $data->delete();
        return redirect()->back()->with('success', 'Utilisateur supprimé avec succès.');
    } else {
        return redirect()->back()->with('error', 'Utilisateur non trouvé.');
    }
}

}
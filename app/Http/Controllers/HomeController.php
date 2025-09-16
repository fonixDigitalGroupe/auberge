<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Booking;
use App\Models\Contact;
use App\Models\Bookingsalle;
use App\Models\Salle;

use Illuminate\Support\Facades\Mail;

use Barryvdh\DomPDF\Facade\Pdf;




class HomeController extends Controller
{
      public function room_detail($id)
      {
         $room = Room::find($id);
        return view ('home.room_detail',compact('room'));
      }
     
     
         public function view_message()
      {
        $contact = Contact::latest()->get();
        return view ('admin.view_message',compact('contact'));
      }


public function add_booking(Request $request, $id) {
    // Validation des données
    $validatedData = $request->validate([
        'name' => 'required',
        'phone' => 'required|numeric',
        'total' => 'required|numeric',
        'nombre_personnes' => 'required|numeric',
        'startDate' => 'required|date',
        'endDate' => 'required|date|after_or_equal:startDate',
    ]);

    try {
        // Enregistrement des données
        $data = new Booking();
        $data->room_id = $id;
        $data->name = $request->name;
        $data->email = $request->email;
        $data->phone = $request->phone;
        $data->start_date = $request->startDate;
        $data->end_date = $request->endDate;
        $data->total = $request->total;
        $data->nombre_personnes = $request->nombre_personnes;
        $data->save();

       return redirect()->back()->with('message', 'Chambre réservée avec succès, un message de confirmation vous sera renvoyé.');

    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Erreur lors de la réservation : ' . $e->getMessage());
    }
}





public function contact(Request $request) {
   
        // Validation des données
        $request->validate([
            'Name' => 'required',
            'Email' => 'required',
            'Phone' => 'required',
            'Message' => 'required',
        ]);

        // Enregistrement des données
        $contact = new Contact();
        $contact->name = $request->Name;
        $contact->email = $request->Email;
        $contact->phone = $request->Phone;
        $contact->message = $request->Message;
        $contact->save();

        return redirect()->back()->with('message', 'Message envoyé avec succès!');
   
}

     public function Message_delete($id)
{
    $contact = Contact::find($id);
    if ($contact) {
        $contact->delete();
    }
    return redirect()->back();
}
  




public function generatePdf(Request $request)
{
    $start_date = $request->input('start_date');
    $end_date = $request->input('end_date');

    $booking = Booking::where('statut', 'En attente')->get();

    $pdf = Pdf::loadView('admin.reservationAttente', compact('booking'));
    return $pdf->stream('reservations_en_attente.pdf');
}


public function generatePdf1(Request $request) {
    $start_date = $request->input('start_date');
    $end_date = $request->input('end_date');
    $booking = Booking::where('statut', 'Approuver');
    if ($start_date && $end_date) {
        $booking->whereDate('start_date', '>=', $start_date)
            ->whereDate('end_date', '<=', $end_date);
    }
    $booking = $booking->get();
    $total = $booking->sum('total'); // Utilisez le champ total ici
    $pdf = Pdf::loadView('admin.reservationApprouve', compact('booking', 'total', 'start_date', 'end_date'));
    return $pdf->stream('reservations_approuver.pdf');
}






public function add_bookingsalle(Request $request, $id)
{
    // Validation des données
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

    // Récupération du prix de la salle
    $salle = Salle::find($id);
    $price = $salle->price;

    // Enregistrement des données
    $data = new Bookingsalle();
    $data->salle_id = $id;
    $data->name = $request->name;
    $data->email = $request->email;
    $data->phone = $request->phone;
    $data->date = $request->date;
    $data->periode = $request->periode;
    $data->date_paiement = $request->date_paiement;
    $data->Total = $request->total;
    $data->cni = $request->cni;
    $data->Structure = $request->structure;
    $data->description = $request->description;

    // Détermination du statut
    if ($request->total == $price) {
        $data->statut = 'Payée';
    } else {
        $data->statut = 'Avance';
    }

    $data->save();

    return redirect('/view_bookingsalle')->with('success', 'Salle réservée avec succès!');
}









public function facture($id)
{
    $booking = Bookingsalle::find($id);
    if (!$booking) {
        abort(404);
    }
    $pdf = Pdf::loadView('admin.facture', compact('booking'));
    return $pdf->stream('facture_'.$booking->id.'.pdf');
}



public function generatepdf_salleAttente(Request $request)
{
    $start_date = $request->input('start_date');
    $end_date = $request->input('end_date');

    $bookingsalle = Bookingsalle::where('statut', 'En attente')->get();

    $pdf = Pdf::loadView('admin.reservationsalleA', compact('bookingsalle'));
    return $pdf->stream('reservations_en_attente.pdf');
}

  


public function add_bookingsalleuser(Request $request)
{
    // Validation des données
    $validatedData = $request->validate([
        'name' => 'required',
        'periode' => 'required',
        'email' => 'required',
        'structure' => 'required',
        'description' => 'required',
        'cni' => 'required',
        'phone' => 'required|numeric',
        'date' => 'required|date',
    ]);

    // Récupération de la salle
    $salle = Salle::first();

    // Enregistrement des données
    $data = new Bookingsalle();
    $data->salle_id = $salle->id;
    $data->name = $request->name;
    $data->email = $request->email;
    $data->phone = $request->phone;
    $data->date = $request->date;
    $data->periode = $request->periode;
    $data->cni = $request->cni;
    $data->Structure = $request->structure;
    $data->description = $request->description;
    $data->statut = 'En attente';
    $data->save();

    return redirect()->back()->with('message', 'Salle réservée avec succès, votre réservation est en attente de paiement pour l\'acquisition de la salle. Un message de confirmation vous sera renvoyé une fois le paiement effectué.'

);
}







public function generatePdf_bookingsalle(Request $request)
{
    $start_date = $request->input('start_date', date('Y-m-01'));
    $end_date = $request->input('end_date', date('Y-m-t'));

    $booking = Bookingsalle::whereIn('statut', ['Payée', 'Avance'])
        ->whereBetween('date', [$start_date, $end_date])
        ->get();

    $total = $booking->sum('Total');

    $pdf = Pdf::loadView('admin.reservationsalleR', compact('booking', 'total', 'start_date', 'end_date'));
    return $pdf->stream('Réglement.pdf');
}






  

}
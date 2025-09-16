<!DOCTYPE html>
<html>
<head>
    <title>Réservations en attente</title>
    <style>
           body {
             font-family: Arial, sans-serif;
    min-height: 100vh;
    margin: 0;
    padding: 0;
    position: relative;
    padding-bottom: 100px; /* hauteur du pied de page */
}

        .header {
            background-color: #2f4f7f; /* couleur principale */
            padding: 20px;
            text-align: center;
            color: #fff;
        }
        .header img {
            width: 50px;
            height: 50px;
            margin-bottom: 10px;
        }
        .footer {
            background-color: #2f4f7f; /* couleur principale */
            padding: 20px;
            text-align: center;
            bottom: 0;
            width: 100%;
            color: #fff;
            position: absolute;
            height: 100px; /* hauteur du pied de page */
        }
       table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #2f4f7f; /* couleur principale */
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="images/Logo1.png" alt="Logo">
        <h1>Hôtel Complexe BBC</h1>
    </div>
    <div style="padding: 20px;">
         <h2 style="color:#3498db; font-weight: bold; font-size: 18px;">Liste des réservations en attente</h2>
        <p>Date du jour : {{ date('d/m/Y') }}</p>
        <table>
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Nom</th>
                    <th>Téléphone</th>
                    <th>Début</th>
                    <th>Fin</th>
  <th>Chambre</th>
  <th>Type</th>
  <th>Nombre</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                  @foreach($booking as $index => $reservation)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $reservation->name }}</td>
                    <td>{{ $reservation->phone }}</td>
                    <td>{{ $reservation->start_date }}</td>
                    <td>{{ $reservation->end_date }}</td>
                    <td>{{ $reservation->room->room_title }}</td>
                    <td>{{ $reservation->room->room_type }}</td>
                    <td>{{ $reservation->nombre_personnes }}</td>
                    <td>{{ $reservation->total }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="footer">
   <p>Contactez-nous :+221 75 652 94 04 | +221 78 657 03 05</p>
        <p>Email : reception@complexebbchotel.sn</p>
    </div>
</body>
</html>

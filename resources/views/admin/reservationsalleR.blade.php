

<!DOCTYPE html>
<html>
<head>
    <title>Réglement des réservations</title>
    <style>
        body {
            font-family: Open Sans, sans-serif;
            background-color: #f2f2f2;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            position: relative;
            padding-bottom: 100px;
        }
        .header {
            background-color: #2f4f7f;
            padding: 20px;
            text-align: center;
            color: #fff;
            border-bottom: 1px solid #ddd;
        }
        .header img {
            width: 50px;
            height: 50px;
            margin-bottom: 10px;
            border-radius: 50%;
        }
        .footer {
            background-color: #2f4f7f;
            padding: 20px;
            text-align: center;
            color: #fff;
            border-top: 1px solid #ddd;
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 100px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #2f4f7f;
            color: #fff;
        }
        td {
            background-color: #f9f9f9;
        }
        .total {
            background-color: #2f4f7f;
            color: #fff;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="images/Logo1.png" alt="Logo">
        <h1>Hôtel Complexe BBC</h1>
    </div>
    <div style="padding: 20px;">
        
<h2 style="color:#3498db; font-weight: bold; font-size: 18px;">Etat des réglements de la salle du {{ date('d/m/Y', strtotime($start_date)) }} au {{ date('d/m/Y', strtotime($end_date)) }}</h2>

        <p>Date du jour : {{ date('d/m/Y') }}</p>
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">Structure</th>
                    <th style="width: 5%;">Téléphone</th>
                    <th style="width: 5%;">Evénement</th>
                    <th style="width: 5%;">Date</th>
                    <th style="width: 5%;">Période</th>
                    <th style="width: 5%;">Montant</th>
                    <th style="width: 5%;">Etat</th>
                </tr>
            </thead>
            <tbody>
               @foreach($booking as $index => $booking )
<tr>
    <td>{{ $booking->Structure }}</td>
    <td>{{ $booking->phone }}</td>
    <td>{{ $booking->description}}</td>
    <td>{{ $booking->date }}</td>
    <td>{{ $booking->periode }}</td>
    <td>{{ $booking->Total }}</td>
    <td style="color: {{ $booking->statut == 'Payée' ? '#008000' : ($booking->statut == 'Avance' ? '#FF0000' : '#000') }}">{{ $booking->statut }}</td>
</tr>
@endforeach

            </tbody>
        </table>
        <p class="total" style="font-weight: bold;">Total : {{ number_format($total, 0, ',', ' ') }} FCFA</p>



    </div>
    <div class="footer">
        <p>Contactez-nous :‪‪+221 75 652 94 04‬‬ | ‪‪+221 78 657 03 05‬‬</p>
        <p>Email : reception@complexebbchotel.sn</p>
    </div>
</body>
</html>

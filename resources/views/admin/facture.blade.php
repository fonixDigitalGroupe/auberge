<!DOCTYPE html>
<html>
<head>
    <title>Certificat de réservation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px; /* Utilisez max-width au lieu de width */
            margin: 40px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            overflow-x: auto; /* Ajoutez une barre de défilement horizontale si nécessaire */
        }

        .header {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header img {
            width: 80px;
            height: 80px;
            margin-right: 20px;
        }

        .header .title {
            flex-grow: 1;
            text-align: center
        }

        .header .title h1 {
            font-size: 18px;
            margin-top: 0;
        }

        .header .title p {
            font-size: 14px;
            margin-bottom: 10px;
        }

        .certificat {
            text-align: center;
            margin-bottom: 20px;
        }

        .info-table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 20px;
            table-layout: fixed; /* Fixe la largeur des colonnes */
            word-wrap: break-word; /* Force les mots à passer à la ligne suivante */
        }

        .info-table td {
            padding: 10px;
            border: 1px solid #ddd;
        }

        .info-table th {
            padding: 10px;
            border: 1px solid #ddd;
            background-color: #f0f0f0;
            text-align: left;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="images/Logo1.png" alt="Logo">
        <div class="title">
            <h1>Hôtel Complexe BBC</h1>
            <p>Date : {{ date('d/m/Y') }}</p>
        </div>
    </div>
    <div class="certificat">
        <h1>Réglement réservation</h1>
    </div>
    <table class="info-table">
        <tr>
            <th>Nom</th>
            <td>{{ $booking->name }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $booking->email }}</td>
        </tr>
        <tr>
            <th>Téléphone</th>
            <td>{{ $booking->phone }}</td>
        </tr>
        <tr>
            <th>CNI</th>
            <td>{{ $booking->cni }}</td>
        </tr>
        <tr>
            <th>Structure</th>
            <td>{{ $booking->Structure }}</td>
        </tr>
         <tr>
            <th>Evénement</th>
            <td>{{ $booking->description }}</td>
        </tr>
        <tr>
            <th>Date événement</th>
            <td>{{ $booking->date }}</td>
        </tr>
        <tr>
            <th>Période</th>
            <td>{{ $booking->periode }}</td>
        </tr>
        <tr>
            <th>Date encaissement</th>
            <td>{{ $booking->date_paiement }}</td>
        </tr>
         <tr>
            <th>Montant</th>
            <td>{{ number_format($booking->Total) }} Fcfa</td>
        </tr>
        <tr>
            <th>État</th>
            <td>{{ $booking->statut }}</td>
        </tr>
    </table>
    <p>Nous certifions que les informations ci
-dessus sont exactes et que la réservation a été effectuée conformément aux conditions convenues.</p>
<div class="footer">
    <p>Contactez-nous :+221 75 652 94 04 | +221 78 657 03 05</p>
    <p>Email : contact@hotelcomplexebbc.com</p>
</div>
</body>
</html>
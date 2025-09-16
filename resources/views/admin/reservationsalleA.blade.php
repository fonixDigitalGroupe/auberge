
<!DOCTYPE html>
<html>
<head>
    <title>Réservations en attente</title>
    <style>
        body {
            font-family: Open Sans, sans-serif;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            position: relative;
            padding-bottom: 120px; /* hauteur du pied de page */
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
            height: 120px; /* hauteur du pied de page */
        }
        
        table {
            border-collapse: collapse;
            width: 100%;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 15px;
            text-align: left;
        }
        
        th {
            background-color: #2f4f7f; /* couleur principale */
            color: #fff;
        }
        
        .container {
            padding: 40px;
        }
        
        .title {
            color: #2f4f7f;
            font-weight: bold;
            font-size: 20px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="images/Logo1.png" alt="Logo">
        <h1>Hôtel Complexe BBC</h1>
    </div>
    <div class="container">
        <h2 class="title">Liste des réservations de la salle : en attente</h2>
        <p>Date du jour : {{ date('d/m/Y') }}</p>
        <table>
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Structure</th>
                    <th>Période</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookingsalle as $index => $bookingsalle )
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $bookingsalle->name }}</td>
                    <td>{{ $bookingsalle->email }}</td>
                    <td>{{ $bookingsalle->phone }}</td>
                    <td>{{ $bookingsalle->Structure }}</td>
                    <td>{{ $bookingsalle->periode }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="footer">
        <p>Contactez-nous : ‪+221 75 652 94 04‬ | ‪+221 78 657 03 05‬</p>
        <p>Email : reception@complexebbchotel.sn</p>
    </div>
</body>
</html>

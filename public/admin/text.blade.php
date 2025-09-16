<!DOCTYPE html>
<html>
<head>
 <title>Gestion des réservations d'hôtel</title>
 <link rel="stylesheet" href="style.css">
</head>
<body>
 <header>
 <h1>Gestion des réservations d'hôtel</h1>
 <nav>
 <ul>
 <li><a href="#">Réservations</a></li>
 <li><a href="#">Chambres</a></li>
 <li><a href="#">Clients</a></li>
 </ul>
 </nav>
 </header>
 <section class="stats">
 <h2>Statistiques</h2>
 <ul>
 <li>Nombre de réservations en cours : 10</li>
 <li>Nombre de chambres disponibles : 20</li>
 <li>Nombre de clients enregistrés : 50</li>
 </ul>
 <div class="graph">
 <!-- Graphique de réservations par mois -->
 </div>
 </section>
 <section class="reservations">
 <h2>Réservations en cours</h2>
 <table>
 <thead>
 <tr>
 <th>Date d'arrivée</th>
 <th>Date de départ</th>
 <th>Nom du client</th>
 <th>Numéro de chambre</th>
 <th>Statut</th>
 </tr>
 </thead>
 <tbody>
 <!-- Liste des réservations en cours -->
 </tbody>
 </table>
 </section>
 <!-- Autres sections -->
</body>
</html>

<style>
    body {
 font-family: Arial, sans-serif;
 background-color: #f0f0f0;
}
header {
 background-color: #333;
 color: #fff;
 padding: 20px;
 text-align: center;
}
.stats {
 background-color: #fff;
 padding: 20px;
 border: 1px solid #ddd;
 box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}
.graph {
 width: 100%;
 height: 200px;
 background-color: #fff;
 border: 1px solid #ddd;
}
.reservations {
 background-color: #fff;
 padding: 20px;
 border: 1px solid #ddd;
 box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}


</style>

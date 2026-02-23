<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Nouvelle réservation</title>
</head>
<body>
  <h2>Nouvelle réservation reçue</h2>
  <p>Une nouvelle réservation a été créée avec les informations suivantes :</p>
  <ul>
    <li><strong>Nom :</strong> {{ $booking->fullname }}</li>
    <li><strong>Téléphone :</strong> {{ $booking->phone }}</li>
    <li><strong>Date :</strong> {{ $booking->date->format('d/m/Y') }}</li>
    <li><strong>Départ :</strong> {{ $booking->heure_debut }}</li>
    <li><strong>Retour :</strong> {{ $booking->heure_fin }}</li>
    <li><strong>Type :</strong> {{ $booking->parcours }}</li>
    <li><strong>Personnes :</strong> {{ $booking->adults }}</li>
    <li><strong>Jours :</strong> {{ $booking->nb_jours }}</li>
    <li><strong>Prix total :</strong> {{ $booking->total_price }} $</li>
  </ul>

  <p>Merci.</p>
</body>
</html>

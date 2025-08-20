<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Order Form</title>
    <style>
        @import url(https://fonts.googleapis.com/css?family=Tangerine:400,700);
        @import url(https://fonts.googleapis.com/css?family=Shadows+Into+Light);

        body {
            background: #f0f0f0;
            margin: 5px !important;
            font-family: 'Arial', sans-serif;
        }

        .page {
            position: relative;
            z-index: 0;
            box-sizing: border-box;
            background: #ffffff;
            margin: 20px auto;
            font-size: 15px;
            border: 2px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            padding: 1.4rem 0.3rem 0.5rem 0.3rem;
            max-width: 600px;
        }

        .title1 {
            display: block;
            font-size: 12px;
            text-align: center;
            padding: 0px 25px 15px 25px;
            color: #333;
            font-weight: bold;
        }

        .title2 {
            display: block;
            font-size: 10px;
            text-align: center;
            padding-bottom: 25px;
            color: #555;
        }

        .title3 {
            display: block;
            font-size: 18px;
            text-align: center;
            padding-bottom: 25px;
            font-weight: bold;
            color: #2c3e50;
            text-transform: uppercase;
        }

        span.footer {
            display: block;
            font-size: 10px;
            text-align: center;
            padding-bottom: 17px;
            padding-top: 20px;
            color: #777;
        }

        .page p {
            margin: 0;
            padding-bottom: 1.2rem;
            color: #444;
            font-size: 14px;
        }

        .page p strong {
            color: #2c3e50;
        }

        .page p:last-child {
            padding-bottom: 0;
        }

        .page p:nth-child(odd) {
            background-color: #f9f9f9;
            padding: 10px;
            border-radius: 5px;
        }

        .page p:nth-child(even) {
            background-color: #e9e9e9;
            padding: 10px;
            border-radius: 5px;
        }

        .page p:hover {
            background-color: #d9d9d9;
            transition: background-color 0.3s ease;
        }

        .page p::before {
            content: "• ";
            color: #2c3e50;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="marge"></div>
        <span class="title1">LE BON DE RÉSERVATION EST OBLIGATOIRE POUR LA PRISE EN CHARGE DU OU DES PASSAGERS.</span>
        <span class="title2">POUR RAPPEL : SI VOUS ÊTES EXPLOITANT DE VTC, VOS MACARONS DOIVENT OBLIGATOIREMENT ÊTRE APPOSÉS
                            SUR VOS VÉHICULES EN PLUS DE VOTRE CARTE PROFESSIONNELLE.
                            (en bas à gauche côtés conducteurs et en bas à droite à l’arrière du véhicule)
                            SI VOUS ÊTES EXPLOITANT VMDTR VOTRE MACARON DOIT OBLIGATOIREMENT ÊTRE APPOSÉ
                            DE MANIÈRE VISIBLE SUR VOTRE MOTO.</span>
        <span class="title3">BON DE COMMANDE – BON DE RÉSERVATION</span>

        <p><strong>Nom ou Raison Social : {{ $companyName ?? 'N/A' }}</strong></p>
        <p><strong>SIREN ou SIRET : {{ $companyID ?? 'N/A' }}</strong></p>
        <p><strong>Plaque d’immatriculation : {{ $vehicleNumber ?? 'N/A' }}</strong></p>
        <p><strong>Nom du chauffeur : {{ $driverName ?? 'N/A' }}</strong></p>
        <p><strong>Identité du client : {{ $userName ?? 'N/A' }}</strong></p>
        <p><strong>Prix de la course : {{ $price ?? 'N/A' }}</strong></p>
        <p><strong>Date et heure de réservation : {{ $bookingDate ?? 'N/A' }}</strong></p>
        <p><strong>Date et heure de prise en charge : {{ $pickupTime ?? 'N/A' }}</strong></p>
        <p><strong>Adresse de prise en charge : {{ $pickupAddress ?? 'N/A' }}</strong></p>
        <p><strong>Adresse de destination : {{ $dropAddress ?? 'N/A' }}</strong></p>
        <p><strong>Via :</strong> RYOTEI</p>
        <p><strong>Emplacement :</strong> {{ $location ?? 'N/A' }}</p>
        <!-- <p><strong>Ville :</strong></p> -->
        <p><strong>Référence :</strong></p>

        <span class="footer">PS : CE BON DE RÉSERVATION NE VAUT PAS FACTURE.
                POUR RAPPEL : EN FIN DE COURSE, VOUS DEVEZ RETOURNER À VOTRE LIEU D’ÉTABLISSEMENT OU ALLER VOUS
                GARER SUR UN PARKING À L’ÉCART DE LA VOIE PUBLIQUE OU DANS UN AUTRE ENDROIT, OÙ LE
                STATIONNEMENT EST AUTORISÉ.
        </span>
    </div>
</body>
</html>
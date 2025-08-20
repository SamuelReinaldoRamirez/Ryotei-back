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
            /* background: #869457; */
            margin: 5px !important;
        }

        .page {
            position: relative;
            z-index: 0;
            box-sizing: border-box;
            /* width: 500px; */
            /* margin: 30px auto; */
            /* font-family: 'Tangerine', cursive; */
            font-size: 15px;
            /* border: 5px solid #fff; */
            /* border-radius: 10px; */
            /* box-shadow: 0 0 10px rgba(0,0,0,0.5); */
            /* Background lines */
            /* background-image: linear-gradient(#f5f5f0 1.1rem, #ccc 1.2rem); */
            background-size: 100% 1.2rem;
            line-height: 1.2rem;
            /* padding: 1.4rem 0.5rem 0.3rem 2.3rem; */
            padding: 1.4rem 0.3rem 0.5rem 0.3rem;
        }
        /* .marge {
            position: absolute;
            border-left: 1px solid #d88;
            height: 100%;
            left: 2rem;
            top: 0;
        } */
        .title1 {
            display: block;
            font-size: 12px;
            text-align:center;
            padding: 0px 25px 15px 25px;
        }
        .title2 {
            display: block;
            font-size: 10px;
            text-align:center;
            padding-bottom: 25px;
            /* padding: 0px 25px 15px 25px; */
        }
        .title3 {
            display: block;
            font-size: 15px;
            text-align:center;
            padding-bottom: 25px;
            font-weight: bold;
            /* padding: 0px 25px 15px 25px; */
        }
        span.footer {
            display: block;
            font-size: 10px;
            text-align:center;
            padding-bottom: 17px;
            /* padding: 0px 25px 15px 25px; */
            padding-top: 20px;
        }
        .page p {
            margin: 0;
            /* text-indent: 1rem; */
            padding-bottom: 1.2rem;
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

        <p>Nom ou Raison Social :</p>
        <p>SIREN ou SIRET :</p>
        <p>Plaque d’immatriculation :</p>
        <p>Nom du chauffeur :</p>
        <p>Identité du client : </p>
        <p>Prix de la course : </p>
        <p>Date et heure de réservation :</p>
        <p>Date et heure de prise en charge : </p>
        <p>Adresse de prise en charge : </p>
        <p>Adresse de destination : </p>
        <p>Via : RYOTE</p>
        <p>Emplacement : {{ $location ?? 'N/A' }}</p>
        <p>Ville : {{ $city ?? 'N/A' }}</p>
        <p>Référence :</p>

        <span class="footer">PS : CE BON DE RÉSERVATION NE VAUT PAS FACTURE.
                POUR RAPPEL : EN FIN DE COURSE, VOUS DEVEZ RETOURNER À VOTRE LIEU D’ÉTABLISSEMENT OU ALLER VOUS
                GARER SUR UN PARKING À L’ÉCART DE LA VOIE PUBLIQUE OU DANS UN AUTRE ENDROIT, OÙ LE
                STATIONNEMENT EST AUTORISÉ.
        </span>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon billet - EventPass</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #eef1f7;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .billet {
            width: 100%;
            max-width: 650px;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(0,0,0,0.15);
        }

        .entete {
            background: linear-gradient(135deg, #141e30, #243b55);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .entete h1 {
            margin: 0;
            font-size: 28px;
        }

        .entete p {
            color: #bfcbd9;
        }

        .contenu {
            padding: 30px;
        }

        .evenement {
            text-align: center;
            color: #243b55;
            font-size: 26px;
            margin-bottom: 30px;
        }

        .informations {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .information span {
            display: block;
            color: #888;
            font-size: 12px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .information strong {
            color: #243b55;
            font-size: 16px;
        }

        .numero {
            background: #f1f4f8;
            text-align: center;
            padding: 22px;
            margin-top: 30px;
            border: 2px dashed #243b55;
            border-radius: 10px;
        }

        .numero span {
            display: block;
            color: #777;
            margin-bottom: 10px;
        }

        .numero strong {
            color: #243b55;
            font-size: 21px;
            letter-spacing: 2px;
        }

        .pied {
            text-align: center;
            padding: 20px;
            color: #777;
            border-top: 1px dashed #ccc;
        }

        .actions {
            text-align: center;
            margin-top: 25px;
        }

        .actions a, .actions button {
            display: inline-block;
            padding: 12px 20px;
            margin: 5px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .retour {
            background: #243b55;
            color: white;
        }

        .imprimer {
            background: #16a085;
            color: white;
        }

        @media print {
            body {
                background: white;
            }

            .actions {
                display: none;
            }

            .billet {
                box-shadow: none;
            }
        }

        @media(max-width: 450px) {
            .informations {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div>

    <div class="billet">

        <div class="entete">
            <h1>🎟️ EVENTPASS</h1>
            <p>Votre accès officiel à l'événement</p>
        </div>

        <div class="contenu">

            <h2 class="evenement">
                {{ $billet->nom_evenement }}
            </h2>

            <div class="informations">

                <div class="information">
                    <span>Participant</span>
                    <strong>{{ $billet->nom_participant }}</strong>
                </div>

                <div class="information">
                    <span>Date</span>
                    <strong>{{ \Carbon\Carbon::parse($billet->date_evenement)->format('d/m/Y') }}</strong>
                </div>

                <div class="information">
                    <span>Lieu</span>
                    <strong>{{ $billet->lieu }}</strong>
                </div>

                <div class="information">
                    <span>Statut</span>
                    <strong>Confirmé ✓</strong>
                </div>

            </div>

            <div class="numero">
                <span>NUMÉRO UNIQUE DU BILLET</span>
                <strong>{{ $billet->numero_billet }}</strong>
            </div>

        </div>

        <div class="pied">
            Merci pour votre participation !<br>
            Présentez ce billet à l'entrée de l'événement.
        </div>

    </div>

    <div class="actions">

        <a href="/billets" class="retour">
            ← Nouveau billet
        </a>

        <button onclick="window.print()" class="imprimer">
            🖨️ Imprimer le billet
        </button>

    </div>

</div>

</body>
</html>
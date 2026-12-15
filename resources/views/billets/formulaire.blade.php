<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPass - Générateur de billets</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: linear-gradient(135deg, #141e30, #243b55);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: white;
            width: 90%;
            max-width: 500px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        h1 {
            text-align: center;
            color: #243b55;
        }

        p {
            text-align: center;
            color: #777;
        }

        label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #ddd;
            border-radius: 7px;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 14px;
            border: none;
            background: #243b55;
            color: white;
            border-radius: 7px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #141e30;
        }

        .erreur {
            color: red;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>🎟️ EventPass</h1>
    <p>Générez votre billet électronique en quelques secondes.</p>

    @if ($errors->any())
        <div class="erreur">
            @foreach ($errors->all() as $erreur)
                <p>{{ $erreur }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('billets.generer') }}" method="POST">
        @csrf

        <label>Nom du participant</label>
        <input type="text" name="nom_participant" value="{{ old('nom_participant') }}" required>

        <label>Nom de l'événement</label>
        <input type="text" name="nom_evenement" value="{{ old('nom_evenement') }}" required>

        <label>Date de l'événement</label>
        <input type="date" name="date_evenement" value="{{ old('date_evenement') }}" required>

        <label>Lieu</label>
        <input type="text" name="lieu" value="{{ old('lieu') }}" required>

        <button type="submit">Générer mon billet →</button>
    </form>

</div>

</body>
</html>
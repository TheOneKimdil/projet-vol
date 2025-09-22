<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation de Vols</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        .container {
            margin: 20px auto;
            width: 80%;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #007BFF;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .btn {
            background-color: #007BFF;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Réservez votre vol</h1>
        <form method="POST" action="processReservation.php">
            <table>
                <thead>
                    <tr>
                        <th>Numéro de Vol</th>
                        <th>Destination</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Prix</th>
                        <th>Réserver</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include "connecter.php";
                    // Requête pour récupérer les données de la table vol
                    $sql = "SELECT id-vo,  ville-depart, ville-arrive	, date-vol	 FROM vol";
                    $result = $CON->query($sql);

                    if ($result && ($result->num_rows) > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['NomVol']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['VillDep']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['VillAriv']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['Datevoy']) . "</td>";
                            echo "<td><input type='checkbox' name='vols[]' value='" . htmlspecialchars($row['idVol']) . "'></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>Aucun vol disponible</td></tr>";
                    }

                    $CON->close();
                    ?>
                </tbody>
            </table>
            <button type="submit" class="btn">Réserver les vols sélectionnés</button>
        </form>
    </div>
</body>

</html>

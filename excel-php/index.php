<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Étudiants - Excel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Gestion des Étudiants avec Excel</h1>
        
        <div class="menu">
            <a href="index.php?action=ajouter" class="btn">Ajouter</a>
            <a href="index.php?action=afficher" class="btn">Afficher</a>
            <a href="index.php?action=modifier" class="btn">Modifier</a>
            <a href="index.php?action=supprimer" class="btn">Supprimer</a>
            <a href="etudiants.xlsx" class="btn" target="_blank">Ouvrir Excel</a>
        </div>

        <div class="content">
            <?php
            
            require_once 'excel_functions.php';
            
            
            if (isset($_GET['error'])) {
                $error = htmlspecialchars($_GET['error']);
                echo "<div class='error'>Erreur : $error</div>";
            }
            
            if (isset($_GET['success'])) {
                $success = htmlspecialchars($_GET['success']);
                echo "<div class='success'>$success</div>";
            }
            
            $action = $_GET['action'] ?? 'afficher';
            
            switch($action) {
                case 'ajouter':
                    include 'ajouter.php';
                    break;
                case 'modifier':
                    include 'modifier.php';
                    break;
                case 'supprimer':
                    include 'supprimer.php';
                    break;
                case 'afficher':
                default:
                    include 'afficher.php';
                    break;
            }
            ?>
        </div>
    </div>
</body>
</html>
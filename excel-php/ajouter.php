<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $filiere = $_POST['filiere'];
    
    if (empty($nom) || empty($prenom) || empty($email) || empty($filiere)) {
        header("Location: index.php?action=ajouter&error=Tous les champs sont obligatoires");
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.php?action=ajouter&error=Email invalide");
        exit;
    }
    
    $id = ajouterEtudiant($nom, $prenom, $email, $filiere);
    
    if ($id) {
        header("Location: index.php?success=Étudiant ajouté avec succès (ID: $id)");
        exit;
    } else {
        header("Location: index.php?action=ajouter&error=Erreur lors de l'ajout");
        exit;
    }
}
?>

<h2>Ajouter un Étudiant</h2>
<form method="POST" class="form">
    <input type="text" name="nom" placeholder="Nom" required>
    <input type="text" name="prenom" placeholder="Prénom" required>
    <input type="email" name="email" placeholder="Email" required>
    <select name="filiere" required>
        <option value="">Choisir une filière</option>
        <option value="Informatique">Informatique</option>
        <option value="Mathématiques">Mathématiques</option>
        <option value="Commerce">Commerce</option>
        <option value="Droit">Droit</option>
        <option value="Médecine">Médecine</option>
        <option value="Ingénierie">Ingénierie</option>
    </select>
    <button type="submit">Ajouter à Excel</button>
    <a href="index.php" class="btn-cancel">Annuler</a>
</form>
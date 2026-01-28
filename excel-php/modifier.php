<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $etudiant = trouverEtudiant($id);
    
    if (!$etudiant) {
        header("Location: index.php?error=ID invalide");
        exit;
    }
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nom = trim($_POST['nom']);
        $prenom = trim($_POST['prenom']);
        $email = trim($_POST['email']);
        $filiere = $_POST['filiere'];
        
        if (empty($nom) || empty($prenom) || empty($email) || empty($filiere)) {
            header("Location: index.php?action=modifier&id=$id&error=Tous les champs sont obligatoires");
            exit;
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header("Location: index.php?action=modifier&id=$id&error=Email invalide");
            exit;
        }
        
        if (modifierEtudiant($id, $nom, $prenom, $email, $filiere)) {
            header("Location: index.php?success=Étudiant modifié avec succès");
            exit;
        } else {
            header("Location: index.php?action=modifier&id=$id&error=Erreur lors de la modification");
            exit;
        }
    }
    
    ?>
    <h2>Modifier l'Étudiant</h2>
    <form method="POST" class="form">
        <input type="text" name="nom" value="<?php echo htmlspecialchars($etudiant['nom']); ?>" required>
        <input type="text" name="prenom" value="<?php echo htmlspecialchars($etudiant['prenom']); ?>" required>
        <input type="email" name="email" value="<?php echo htmlspecialchars($etudiant['email']); ?>" required>
        <select name="filiere" required>
            <option value="Informatique" <?php echo ($etudiant['filiere'] == 'Informatique') ? 'selected' : ''; ?>>Informatique</option>
            <option value="Mathématiques" <?php echo ($etudiant['filiere'] == 'Mathématiques') ? 'selected' : ''; ?>>Mathématiques</option>
            <option value="Commerce" <?php echo ($etudiant['filiere'] == 'Commerce') ? 'selected' : ''; ?>>Commerce</option>
            <option value="Droit" <?php echo ($etudiant['filiere'] == 'Droit') ? 'selected' : ''; ?>>Droit</option>
            <option value="Médecine" <?php echo ($etudiant['filiere'] == 'Médecine') ? 'selected' : ''; ?>>Médecine</option>
            <option value="Ingénierie" <?php echo ($etudiant['filiere'] == 'Ingénierie') ? 'selected' : ''; ?>>Ingénierie</option>
        </select>
        <button type="submit">Mettre à jour</button>
        <a href="index.php" class="btn-cancel">Annuler</a>
    </form>
    <?php
    exit;
}

$etudiants = lireEtudiants();
?>

<h2>Modifier un Étudiant</h2>

<?php if (empty($etudiants)): ?>
    <div class="info">Aucun étudiant à modifier.</div>
<?php else: ?>
    <p>Sélectionnez un étudiant à modifier :</p>
    <table>
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Filière</th>
            <th>Action</th>
        </tr>
        
        <?php foreach ($etudiants as $etudiant): ?>
        <tr>
            <td><?php echo htmlspecialchars($etudiant['nom']); ?></td>
            <td><?php echo htmlspecialchars($etudiant['prenom']); ?></td>
            <td><?php echo htmlspecialchars($etudiant['email']); ?></td>
            <td><?php echo htmlspecialchars($etudiant['filiere']); ?></td>
            <td>
                <a href="index.php?action=modifier&id=<?php echo $etudiant['id']; ?>" class="btn-small">Modifier</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
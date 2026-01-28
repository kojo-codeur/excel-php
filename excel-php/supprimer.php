<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $etudiant = trouverEtudiant($id);
    
    if (!$etudiant) {
        header("Location: index.php?error=ID invalide");
        exit;
    }
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (supprimerEtudiant($id)) {
            header("Location: index.php?success=Étudiant supprimé avec succès");
            exit;
        } else {
            header("Location: index.php?error=Erreur lors de la suppression");
            exit;
        }
    }
    
    ?>
    <h2>Supprimer l'Étudiant</h2>
    <div class="info">
        <p>Voulez-vous vraiment supprimer cet étudiant ?</p>
        <p><strong><?php echo htmlspecialchars($etudiant['nom'] . ' ' . $etudiant['prenom']); ?></strong></p>
        <p>Email: <?php echo htmlspecialchars($etudiant['email']); ?></p>
        <p>Filière: <?php echo htmlspecialchars($etudiant['filiere']); ?></p>
    </div>
    
    <form method="POST" class="form">
        <button type="submit" class="btn-small delete">Oui, supprimer</button>
        <a href="index.php" class="btn-cancel">Non, annuler</a>
    </form>
    <?php
    exit;
}

$etudiants = lireEtudiants();
?>

<h2>Supprimer un Étudiant</h2>

<?php if (empty($etudiants)): ?>
    <div class="info">📭 Aucun étudiant à supprimer.</div>
<?php else: ?>
    <p>Sélectionnez un étudiant à supprimer :</p>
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
                <a href="index.php?action=supprimer&id=<?php echo $etudiant['id']; ?>" class="btn-small delete">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
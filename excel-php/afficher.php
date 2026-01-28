<?php
$etudiants = lireEtudiants();
?>

<h2>Liste des Étudiants</h2>

<?php if (empty($etudiants)): ?>
    <div class="info">Aucun étudiant enregistré.</div>
<?php else: ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Filière</th>
            <th>Date d'inscription</th>
        </tr>
        
        <?php foreach ($etudiants as $etudiant): ?>
        <tr>
            <td><small><?php echo $etudiant['id']; ?></small></td>
            <td><?php echo htmlspecialchars($etudiant['nom']); ?></td>
            <td><?php echo htmlspecialchars($etudiant['prenom']); ?></td>
            <td><?php echo htmlspecialchars($etudiant['email']); ?></td>
            <td><?php echo htmlspecialchars($etudiant['filiere']); ?></td>
            <td><small><?php echo $etudiant['date_inscription']; ?></small></td>
        </tr>
        <?php endforeach; ?>
    </table>
    
    <div class="info">
        Total étudiants : <strong><?php echo count($etudiants); ?></strong>
        | <a href="etudiants.xlsx" target="_blank" class="excel-link">Ouvrir dans Excel</a>
        | <a href="etudiants.xlsx" download class="excel-link">Télécharger Excel</a>
    </div>
<?php endif; ?>
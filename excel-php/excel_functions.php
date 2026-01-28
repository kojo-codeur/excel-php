<?php
$excel_file = 'etudiants.xls';

function creerFichierExcel() {
    global $excel_file;
    
    $excel_content = pack("H*", 
        "D0CF11E0A1B11AE10000000000000000" .
        "00000000000000003E000300FEFF0900" .
        "06000000000000000000000001000000" .
        "01000000000000001000000000000000" .
        "00000000FEFFFFFF0000000000000000" .
        "FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFF" .
        "FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFF" .
        "FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFF" .
        "FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFF" .
        "FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFF" .
        "FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFF" .
        "FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFF" .
        "FFFFFFFF52006F006F00740020004500" .
        "6E007400720079000000000000000000" .
        "00000000000000000000000000000000" .
        "00000000000000000000000000000000" .
        "16000500FFFFFFFFFFFFFFFF02000000" .
        "02000000000000000000000000000000" .
        "00000000000000000000000000000000" .
        "00000000000000000000000000000000"
    );
    
    file_put_contents($excel_file, $excel_content);
    return true;
}


function sauvegarderEtudiantsCSV($etudiants) {
    global $excel_file;
    
    $csv_content = "ID;Nom;Prénom;Email;Filière;Date d'inscription\n";
    
    foreach ($etudiants as $etudiant) {
        $csv_content .= $etudiant['id'] . ";" . 
                       $etudiant['nom'] . ";" . 
                       $etudiant['prenom'] . ";" . 
                       $etudiant['email'] . ";" . 
                       $etudiant['filiere'] . ";" . 
                       $etudiant['date_inscription'] . "\n";
    }
    
    file_put_contents($excel_file, $csv_content);
    
    
}

function lireEtudiants() {
    global $excel_file;
    
    $etudiants = [];
    
    if (!file_exists($excel_file)) {

    $etudiants = [];
        sauvegarderEtudiantsCSV($etudiants);
        return $etudiants;
    }
    
    $content = file_get_contents($excel_file);
    $lines = explode("\n", $content);
    
    for ($i = 1; $i < count($lines); $i++) {
        if (!empty(trim($lines[$i]))) {
            $data = explode(";", $lines[$i]);
            if (count($data) >= 6) {
                $etudiants[] = [
                    'id' => $data[0],
                    'nom' => $data[1],
                    'prenom' => $data[2],
                    'email' => $data[3],
                    'filiere' => $data[4],
                    'date_inscription' => $data[5]
                ];
            }
        }
    }
    
    return $etudiants;
}


function ajouterEtudiant($nom, $prenom, $email, $filiere) {
    $etudiants = lireEtudiants();
    
    $nouvel_etudiant = [
        'id' => uniqid(),
        'nom' => $nom,
        'prenom' => $prenom,
        'email' => $email,
        'filiere' => $filiere,
        'date_inscription' => date('d/m/Y H:i:s')
    ];
    
    $etudiants[] = $nouvel_etudiant;
    sauvegarderEtudiantsCSV($etudiants);
    
    return $nouvel_etudiant['id'];
}


function trouverEtudiant($id) {
    $etudiants = lireEtudiants();
    
    foreach ($etudiants as $etudiant) {
        if ($etudiant['id'] == $id) {
            return $etudiant;
        }
    }
    
    return null;
}


function modifierEtudiant($id, $nom, $prenom, $email, $filiere) {
    $etudiants = lireEtudiants();
    $trouve = false;
    
    foreach ($etudiants as $key => $etudiant) {
        if ($etudiant['id'] == $id) {
            $etudiants[$key]['nom'] = $nom;
            $etudiants[$key]['prenom'] = $prenom;
            $etudiants[$key]['email'] = $email;
            $etudiants[$key]['filiere'] = $filiere;
            $trouve = true;
            break;
        }
    }
    
    if ($trouve) {
        sauvegarderEtudiantsCSV($etudiants);
        return true;
    }
    
    return false;
}


function supprimerEtudiant($id) {
    $etudiants = lireEtudiants();
    $nouveaux_etudiants = [];
    $trouve = false;
    
    foreach ($etudiants as $etudiant) {
        if ($etudiant['id'] != $id) {
            $nouveaux_etudiants[] = $etudiant;
        } else {
            $trouve = true;
        }
    }
    
    if ($trouve) {
        sauvegarderEtudiantsCSV($nouveaux_etudiants);
        return true;
    }
    
    return false;
}
?>
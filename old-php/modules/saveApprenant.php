<?php
if (isset($_POST['saveApprenant'])) {
    if (!empty($_POST['nomApprenant']) && !empty($_POST['prenomApprenant']) && !empty($_POST['sexeApprenant'])) {
        $nomApprenant = $_POST['nomApprenant'];
        $prenomApprenant = $_POST['prenomApprenant'];
        $classe = $_POST['classeApprenant'];
        $sexeApprenant = $_POST['sexeApprenant'];
        $dateNaisApprenant = $_POST['dateNaisApprenant'];
        $etat = 'actif';

        // Vérifier si le nom et le prénom contiennent des chiffres
        if (preg_match('/\d/', $nomApprenant) || preg_match('/\d/', $prenomApprenant)) {
            $successMsgAppr = "<span class='text-danger'>Le nom et le prénom ne doivent pas contenir de chiffres.</span>";
        } else {
            // Si la date de naissance n'est pas définie
            if (empty($dateNaisApprenant)) {
                // Insertion de l'apprenant sans date de naissance
                $creerAppr = $db->prepare("INSERT INTO apprenants (NomApprenant, PrenomApprenant, SexeApprenant) VALUES (?, ?, ?)");
                $creerAppr->execute([$nomApprenant, $prenomApprenant, $sexeApprenant]);

                if ($creerAppr) {
                    $successMsgAppr = "Effectué ✅";
                    $id = $db->lastInsertId();
                    
                    $currentYear = $_SESSION['currentY_ID_SETTINGS'];
                    $createInsc = $db->prepare("INSERT INTO inscription (IdApprenant, AnneeScolaire, IdClasse, Etat) VALUES (?, ?, ?, ?)");
                    $createInsc->execute([$id, $currentYear, $classe, $etat]);
                    $_POST = [];
                }
            } else {
                // Vérifier le format de la date
                $dateFormat = 'Y-m-d'; // Format attendu
                $dateTime = DateTime::createFromFormat($dateFormat, $dateNaisApprenant);
                $isDateValid = $dateTime && $dateTime->format($dateFormat) === $dateNaisApprenant;

                // Vérification de la date de naissance
                $currentDate = new DateTime();
                if (!$isDateValid) {
                    $successMsgAppr = "<span class='text-danger'>Date invalide</span>";
                } elseif ($dateTime > $currentDate) {
                    $successMsgAppr = "<span class='text-danger'>Date de naissance invalide</span>";
                } elseif ($dateTime->diff($currentDate)->y < 2) {
                    $successMsgAppr = "<span class='text-danger'>Date de naissance < 2ans</span>";
                } else {
                    // Vérification des doublons
                    $stmt = $db->prepare("SELECT COUNT(*) FROM apprenants WHERE NomApprenant = ? AND PrenomApprenant = ? AND DateNaisApprenant = ?");
                    $stmt->execute([$nomApprenant, $prenomApprenant, $dateNaisApprenant]);
                    $count = $stmt->fetchColumn();

                    if ($count > 0) {
                        $successMsgAppr = "<span class='text-danger'>Existant</span> ❗";
                    } else {
                        // Insertion de l'apprenant avec date de naissance
                        $creerAppr = $db->prepare("INSERT INTO apprenants (NomApprenant, PrenomApprenant, SexeApprenant, DateNaisApprenant) VALUES (?, ?, ?, ?)");
                        $creerAppr->execute([$nomApprenant, $prenomApprenant, $sexeApprenant, $dateNaisApprenant]);

                        if ($creerAppr) {
                            $successMsgAppr = "Effectué ✅";
                            $id = $db->lastInsertId();
                            
                            $currentYear = $_SESSION['currentY_ID_SETTINGS'];
                            $createInsc = $db->prepare("INSERT INTO inscription (IdApprenant, AnneeScolaire, IdClasse, Etat) VALUES (?, ?, ?, ?)");
                            $createInsc->execute([$id, $currentYear, $classe,$etat]);
                            $_POST = [];
                        }
                    }
                }
            }
        }
    }
}
?>

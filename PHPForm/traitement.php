<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = htmlspecialchars(trim($_POST['nomF'] ?? ''));
    $prenom = htmlspecialchars(trim($_POST['prenomF'] ?? ''));
    $mail = filter_var(trim($_POST['mailF'] ?? ''), FILTER_SANITIZE_EMAIL);
    $numTel = htmlspecialchars(trim($_POST['numTelF'] ?? ''));
    $msg = htmlspecialchars(trim($_POST['msgF'] ?? ''));

    if (empty($nom) || empty($prenom) || empty($mail) || empty($numTel) || empty($msg)) {
        echo "Veuillez remplir tous les champs requis.";
        exit;
    }

    $desti = "ozanakselcc@gmail.com";
    $sujet = "Formulaire PF envoyé par : $nom";

    $contenu = "Nom : $nom\nPrenom : $prenom\nEmail : $mail\nNuméro de Téléphone : $numTel\n\nMessage : \n$msg\n";

    // Utiliser une adresse de mon nom de domaine dans le From -- Pas prêt du tout
    $entete = "From: noreply@gmail.com\r\Reply-To: $email\r\nContent-Type: text/plain; charset=UTF-8\r\n";

    if (mail($desti, $sujet, $contenu, $entete)) {
        echo "Votre message a bien été envoyé !";
    } else {
        echo "Une erreur est survenue lors de l'envoi du message.";
    }
} else {
    header("Location: indext.html");
    exit;
}

?>
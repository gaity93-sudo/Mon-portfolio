<?php
$message_envoye = false;

if($_SERVER['REQUEST_METHOD'] === "POST"){
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $email = htmlspecialchars($_POST['email']);
    $numero = htmlspecialchars($_POST['numero']);
    $adresse = htmlspecialchars($_POST['adresse']);
    $message_envoye = true;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Contact</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="contact">

<header>
<h1>Contact</h1>
<nav>
<a href="index.html">Accueil</a>
<a href="apropos.html">À propos</a>
<a href="competences.html">Compétences</a>
<a href="projets.html">Projets</a>
<a href="contact.php">Contact</a>
</nav>
</header>

<section class="container">
<?php if(!$message_envoye): ?>
<form class="contact-form" method="post">
<input type="text" name="nom" placeholder="Nom" required>
<input type="text" name="prenom" placeholder="Prénom" required>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="numero" placeholder="Numéro" required>
<input type="text" name="adresse" placeholder="Adresse" required>
<button type="submit">Envoyer</button>
</form>
<?php else: ?>
<div style="background: rgba(0,0,0,0.5); padding:20px; border-radius:15px;">
<h2>Merci <?php echo $prenom . " " . $nom; ?> !</h2>
<p>Votre message a bien été envoyé.</p>
<p>Email : <?php echo $email; ?></p>
<p>Numéro : <?php echo $numero; ?></p>
<p>Adresse : <?php echo $adresse; ?></p>
</div>
<?php endif; ?>
</section>

</body>
</html>
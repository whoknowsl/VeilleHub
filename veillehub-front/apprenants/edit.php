<?php
    require __DIR__ . "/../../config/database.php";
    $pdo = (new Database())->connecter();
     $id = $_GET['id'];
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $full_name = $_POST['nom']. $_POST['prenom'];
        $email = $_POST['email'];
        $class_name = $_POST['classe'];
        $learner_info = $pdo->prepare('UPDATE learners SET full_name = :full_name,email = :email,class_name=:class_name WHERE id = :id');
        $learner_info->execute([
            ':full_name'=>$full_name,
            ':email'=>$email,
            ':class_name'=>$class_name,
            ':id'=>$id
        ]);
        header("Location: index.php?success=1");
        exit;
    };
    $learner_infos = $pdo->prepare("SELECT * FROM learners WHERE id = :id");
    $learner_infos->execute([':id'=>$id]);
    $l  = $learner_infos->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un apprenant · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.html">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.html">Statistiques</a>
            <a href="../sujets/index.html">Sujets</a>
            <a href="../apprenants/index.html">Apprenants</a>
            <a href="../presentations/index.html">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Modifier un apprenant</h1>
        <p class="subtitle">Mettre à jour les informations de l'apprenant.</p>
    </div>
    <a class="btn btn-light" href="../apprenants/index.html">← Retour à la liste</a>
</div>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <input type="hidden" name="id" value="1">

        <div class="form-row">
            <div>
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?=$l['full_name']?>">
            </div>
            <div>
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" value="<?=$l['full_name']?>">
            </div>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?=$l['email']?>">
        </div>

        <div>
            <label for="classe">Classe</label>
            <input type="text" id="classe" name="classe" value="<?=$l['class_name']?>">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../apprenants/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>

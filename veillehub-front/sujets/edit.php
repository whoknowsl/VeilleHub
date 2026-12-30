<?php
    require __DIR__ . '/../../config/database.php';
    $pdo = (new Database())->connecter();
    $id = $_GET['id'];
    if($_SERVER['REQUEST_METHOD'] == 'POST') {

        $title = $_POST['titre'];
        $category = $_POST['categorie'];
        $difficulty  = $_POST['difficulte'];
        $description = $_POST['description']; 
        $trainer_id = $_POST['formateur_id'];
        $subject = $pdo->prepare('UPDATE subjects SET title = :title, category = :category , difficulty = :difficulty, description = :description , trainer_id = :trainer_id WHERE id = :id');
        $subject->execute([
            ':title' => $title,
            ':category' => $category,
            ':difficulty' => $difficulty,
            ':description' => $description,
            ':trainer_id' => $trainer_id,
            ':id' => $id
        ]);
        header('Location: index.php?modificationsuccess=2');
        exit;  
    }
      $subject = $pdo->prepare('SELECT * FROM subjects WHERE id = :id');
        $subject->execute([':id'=>$id]);
        $s = $subject->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un sujet · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Modifier un sujet</h1>
        <p class="subtitle">Mettre à jour les informations du sujet.</p>
    </div>
    <a class="btn btn-light" href="../sujets/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <li>La difficulté doit être 1, 2 ou 3.</li>
    </ul>
</div>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <input type="hidden" name="id" value="1">

        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="<?=htmlspecialchars( $s['title']); ?>">
        </div>

        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
  <option value="front-end" <?= $s['category'] == 'front-end' ? 'selected' : '' ?>>Frontend</option>
                    <option value="back-end" <?=$s['category'] == 'back-end' ? 'selected' : ''?>>Backend</option>
                    <option value="bdd" <?= $s['category'] == 'bdd' ? 'selected' : ''?>>Base de données</option>
                    <option value="tools" <?= $s['category'] == 'tools' ? 'selected' : '' ?>>Outils</option>
                    <option value="soft-skills" <?= $s['category'] == 'soft-skills'? 'selected' : '' ?> >Soft skills</option>
                </select>
            </div>
            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte">
                    <option value="1" <?= $s['difficulty'] == 1 ? 'selected' : '' ?>>1 · Facile</option>
                    <option value="2" <?= $s['difficulty'] == 2  ? 'selected' : '' ?>>2 · Moyen</option>
                    <option value="3" <?= $s['difficulty'] == 3 ? 'selected' : '' ?>>3 · Difficile</option>
                </select>
            </div>
        </div>

        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
                <option value="1" <?= $s['trainer_id'] == 1 ? 'selected' : '' ?>>Karim Alaoui</option>
                <option value="2" <?= $s['trainer_id'] == 2 ? 'selected' : '' ?>>Nadia Chraibi</option>
            </select>
        </div>

        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description"><?= htmlspecialchars($s['description']); ?></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../sujets/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>

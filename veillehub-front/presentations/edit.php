<?php
    require __DIR__ . '/../../config/database.php';
    $pdo = (new Database())->connecter();
    $id = $_GET['id'];
    if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $grade = $_POST['note'];
    $feedback = $_POST['feedback'];

    $presentation = $pdo->prepare('UPDATE presentations  SET grade = :grade , feedback = :feedback WHERE id = :id');
    $presentation->execute([
        ':grade'=>$grade,
        ':feedback'=>$feedback,
        ':id'=>$id
        ]);

        header('Location: index.php?success=1');
        exit;
        };

    $learner_subject = $pdo->prepare('select p.* ,l.full_name,s.title from presentations AS p join learners as l ON l.id = p.learner_id join subjects as s on s.id = p.subject_id WHERE p.id = :id;');
    $learner_subject->execute([':id' => $id]);
    $l = $learner_subject->fetch();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noter une présentation · VeilleHub</title>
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
        <h1>Noter une présentation</h1>
        <p class="subtitle">Saisir la note sur 20 et un feedback pour l'apprenant.</p>
    </div>
    <a class="btn btn-light" href="../presentations/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <li>La note doit être un nombre entre 0 et 20.</li>
    </ul>
</div>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="POST" action="" novalidate>
        <input type="hidden" name="id" value="<?= $id?>">

        <div class="form-row">
            <div>
                <label>Apprenant</label>
                <div class="readonly"><?= $l['full_name']?></div>
            </div>
            <div>
                <label>Sujet</label>
                <div class="readonly"><?= $l['title']?></div>
            </div>
        </div>

        <div>
            <label>Date</label>
            <div class="readonly"><?=$l['presentation_date'] ?></div>
        </div>

        <div>
            <label for="note">Note <span class="hint">(sur 20)</span></label>
            <input type="number" id="note" name="note" value="" min="0" max="20" step="0.5" placeholder="Ex. 15.5">
        </div>

        <div>
            <label for="feedback">Feedback</label>
            <textarea id="feedback" name="feedback" placeholder="Points forts, points à améliorer…"></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer la note</button>
            <a class="btn btn-light" href="../presentations/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>

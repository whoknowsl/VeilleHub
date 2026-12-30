<?php
    require __DIR__ . '/../../config/database.php';
$pdo = (new Database())->connecter();
    $presentations = $pdo->query('select p.* ,l.full_name,s.title from presentations AS p join learners as l ON l.id = p.learner_id join subjects as s on s.id = p.subject_id order by p.presentation_date;')->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Présentations · VeilleHub</title>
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
        <h1>Présentations</h1>
        <p class="subtitle">Qui présente quelle veille, quand, et avec quelle note.</p>
    </div>
    <a class="btn" href="../presentations/create.php">+ Planifier une présentation</a>
</div>

<!-- Message de succès -->
<div class="alert alert-success">La présentation a bien été enregistrée.</div>

<!-- Tableau des présentations -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Apprenant</th>
                <th>Sujet</th>
                <th>Note</th>
                <th>Feedback</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($presentations as $prst):?>
            <tr>
                <td><?= $prst['presentation_date'] ?></td>
                <td><?= $prst['full_name']?></td>
                <td><?= $prst['title']?></td>
                <td><span class="badge badge-green"><?= $prst['grade'] == null ? 0 : $prst['grade']?>/ 20</span></td>
                <td><?= $prst['feedback'] == ""?"no feedback":$prst['feedback'] ?></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../presentations/edit.php?id=<?=$prst['id']?>">Noter</a>
                    <form method="post" action="delete.php">
                        <input type="hidden" name="id" value="<?=htmlspecialchars ($prst['id'])?>">
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach;?>
        </tbody>
    </table>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>

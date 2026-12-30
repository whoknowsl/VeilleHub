<?php
      require __DIR__ . '/../../config/database.php';
$pdo = (new Database())->connecter();
      $learners = $pdo->query('SELECT * FROM learners');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apprenants · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.html">Veille<span>Hub</span></a>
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
        <h1>Apprenants</h1>
        <p class="subtitle">Les apprenants de la classe.</p>
    </div>
    <a class="btn" href="../apprenants/create.php">+ Ajouter un apprenant</a>
</div>

<!-- Message de succès -->
<?php if (isset($_GET['success']) && $_GET['success'] == '1') :?>
<div class="alert alert-success">L'apprenant a bien été enregistré.</div>
<?php endif; ?>
<!-- Tableau des apprenants -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>full name</th>
                <th>Email</th>
                <th>Classe</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($learners as $learner):?>
            <tr>
                <td><?= $learner['full_name']?></td>
                <td><?= $learner['email']?></td>
                <td><span class="badge"><?= $learner['class_name']?></span></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="edit.php?id=<?= $learner['id']?>">Modifier</a>
                    <form method="POST" action="delete.php">
                        <input type="hidden" name="id" value="<?= $learner['id']?>">
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>

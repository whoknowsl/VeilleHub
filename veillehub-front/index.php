<?php
require __DIR__ . '/../config/database.php';
$pdo = (new Database())->connecter();
 $diffcultiy = array(1=>'Facil',2=>'Mediume',3=>'Harde');
$nbLearners = $pdo->query('SELECT COUNT(*) FROM learners')->fetchColumn();
$nbSujet = $pdo->query('SELECT COUNT(*) FROM subjects')->fetchColumn();
$nbPresentation = $pdo->query('SELECT COUNT(*) FROM presentations')->fetchColumn();
$nbAvgGrade = $pdo->query('SELECT AVG(grade) FROM presentations')->fetchColumn();
$noteMoyeenParSujet = $pdo ->query('SELECT s.title , ROUND(AVG(p.grade),1) AS avg_grade FROM subjects AS s JOIN presentations AS p ON p.subject_id = s.id GROUP BY s.title ORDER BY avg_grade DESC LIMIT 3')->fetchAll();
$topLearners = $pdo->query(' select l.full_name , p.grade from learners as l join presentations as p on l.id = p.learner_id order by p.grade desc limit 3')->fetchAll();
$presntations_by_category = $pdo->query(' select category, COUNT(category) as num_category from subjects group by category order by num_category desc limit 4')->fetchAll();
$sujet_not_presented = $pdo->query('select s.title , s.difficulty, p.subject_id from presentations as p right join subjects as s on s.id  = p.subject_id where subject_id  is null ')->fetchAll();
$learner_have_no_presentation = $pdo->query(' select l.id , l.full_name , p.learner_id from learners as l left join presentations as p on l.id = p.learner_id where learner_id is null')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques · VeilleHub</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="index.html">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="index.html">Statistiques</a>
            <a href="sujets/index.html">Sujets</a>
            <a href="apprenants/index.html">Apprenants</a>
            <a href="presentations/index.html">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Statistiques</h1>
        <p class="subtitle">Le suivi des veilles de la classe en un coup d'œil.</p>
    </div>
</div>

<!-- Chiffres clés -->
<section class="kpis">
    <div class="kpi">
        <div class="kpi-value"><?=  $nbLearners ?></div>
        <div class="kpi-label">Apprenants</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?=  $nbSujet ?></div>
        <div class="kpi-label">Sujets de veille</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?= $nbPresentation?></div>
        <div class="kpi-label">Présentations</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?=number_format($nbAvgGrade,2)?></div>
        <div class="kpi-label">Note moyenne / 20</div>
    </div>
</section>

<!-- Statistiques détaillées -->
<div class="grid-2">
     
    <section class="card">
        <h2>Note moyenne par sujet</h2>
       
        <ul class="list">
            <?php foreach($noteMoyeenParSujet as $nms):?>
            <li><span><?=$nms['title']?></span><strong><?=$nms['avg_grade']?></strong></li>
            <?php endforeach;?>
        </ul>
    </section>
    <section class="card">
        <h2>Top 3 des apprenants</h2>
        <ul class="list">
            <?php foreach($topLearners as $learner):?>
                <li><span><?= $learner['full_name']?></span><strong><?=$learner['grade']?></strong></li>
            <?php endforeach ;?>
        </ul>
    </section>

    <section class="card">
        <h2>Présentations par catégorie</h2>
        <ul class="list">
            <?php foreach($presntations_by_category as $pbc):?>
            <li><span><?= $pbc['category']?></span><strong><?= $pbc['num_category']?></strong></li>
            <?php endforeach;?>
        </ul>
    </section>

    <section class="card">
        <h2>Sujets jamais présentés</h2>
        <ul class="list">
            <?php foreach($sujet_not_presented as $snp):?>
            <li><span><?= $snp['title']?></span><span class="badge badge-amber"><?=$diffcultiy[$snp['difficulty']]?></span></li>
            <?php endforeach;?>
        </ul>
    </section>

    <section class="card">
        <h2>Apprenants sans présentation</h2>
        <ul class="list">
            <?php foreach($learner_have_no_presentation as $lhnp): ?>
            <li><span><?= $lhnp['full_name']?></span><span class="badge badge-red">0 présentation</span></li>
               <?php endforeach;?> 
        </ul>

    </section>
</div>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>

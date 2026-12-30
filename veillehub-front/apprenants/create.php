<?php
    require __DIR__ . " /../../config/database.php";
    $pdo = (new Database())->connecter();
    $errors = [];
     
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
         $full_name = $_POST['nom'] . $_POST['prenom'];
            $email = $_POST['email'];
            $class_name = $_POST['classe'];
        
    if ($nom === '' || $prenom === '') {
        $errors[] = 'Le nom et le prénom sont obligatoires.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'adresse email n'est pas valide.";
    }
 if (empty($errors)) {
    try{
            $new_learner = $pdo->prepare('INSERT INTO learners (full_name,email,class_name) VALUES(:full_name,:email,:class_name);');
            $new_learner->execute([
                ':full_name'=>$full_name,
                ':email'=>$email,
                ':class_name'=>$class_name
            ]);
            header('Location: index.php?success=1');
            exit;
            }catch(PDOException $e){
             if($e->errorInfo[1] == 1062){
                $errors[] = 'ette adresse email est déjà utilisée.';
             } else{
                  $errors[] = "Une erreur est survenue, l'apprenant n'a pas été enregistré.";
            }
             
            }
        }}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un apprenant · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.html">Veille<span>Hub</span></a>
        <nav class="nav">Made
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
        <h1>Ajouter un apprenant</h1>
        <p class="subtitle">Inscrire un apprenant dans VeilleHub.</p>
    </div>
    <a class="btn btn-light" href="../apprenants/index.html">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
 <?php if(!empty($errors)): ?>
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <?php foreach($errors as $error):?>
        <li><?=  htmlspecialchars($error)?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif;?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="POST" action="" novalidate>
        <div class="form-row">
            <div>
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="">
            </div>
            <div>
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" value="">
            </div>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="" placeholder="prenom.nom@example.com">
        </div>

        <div>
            <label for="classe">Classe <span class="hint">(A1 par défaut)</span></label>
            <input type="text" id="classe" name="classe" value="A1">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-light" href="../apprenants/index.html">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>

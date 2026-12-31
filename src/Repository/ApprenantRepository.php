<?php
    require __DIR__ .'/../../config/database.php';
    require __DIR__ . '/../Entity/Apprenant.php';
    class LearnerRepository {
        private $pdo;
        function __construct() {
            $this->pdo = (new Database())->connecter();
        }
        public function findAll():array {
            $rows = $this->pdo->query('SELECT * FROM learners')->fetchAll();
            $learners = [];
            foreach($rows as $row) {
                $learners [] = new Learner($row['id'],$row['full_name'],$row['email'],$row['class_name']);
            }
            return $learners;
        }
    }

    $array = new LearnerRepository();
    $learners = $array->findAll();
    echo '<pre>';
print_r($learners);
echo '</pre>'
    ?>
<?php
    require __DIR__ . '/User.php';

    class Learner extends User {
        private string $class_name;

        public function __construct(int $id, string $full_name, string $email,string $class_name) {
            parent::__construct($id,$full_name,$email);
            $this->class_name = $class_name;
        }

    }
?>
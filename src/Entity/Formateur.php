<?php
    require __DIR__ .'/User.php';
    class Trainer extends User{
        public function __construct($id,$full_name,$email){
             parent::__construct($id,$full_name,$email);
        }

    }
?>
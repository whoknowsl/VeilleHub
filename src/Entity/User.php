<?php
    class User {
        protected readonly int  $id;
        protected string $full_name;
        protected string $email;

        public function __construct(int $id,string $full_name,string $email) {
            $this->id = $id;
            $this->full_name = $full_name;
            $this->email = $email;
        }
        public function getId(): int {return $this->id; }
        public function getFullName(): string {return $this->full_name;}
        public function getEmail():string {return $this->email;}
    }
?>
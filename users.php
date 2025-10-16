<?php
    // basic class user to be used in future potentially
    class User {
        private $id;
        private $name;
        private $age;
        private $email;
        private $password;

        public function getId() {
            return $this->id;
        }

        public function setId($id) {
            $this->id = $id; 
        }

        public function toArray() {
            return [
             'id' => $this->id,
             'name' => $this->name,
             'age' => $this->age,
             'email' => $this->email,
             'password' => $this->password,
            ];
        }


    }
?>

<?php
class Customer {
    public $firstName;
    public $lastName;
    public $email;
    public $accounts; 

    public function __construct(string $firstName, string $lastName, string $email, array $accounts) {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->email = $email;
        $this->accounts = $accounts;
    }

    public function getFullName() {
        return $this->firstName . ' ' . $this->lastName;
    }
}
?>
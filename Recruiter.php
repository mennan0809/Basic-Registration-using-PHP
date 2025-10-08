<?php
require_once 'User.php';

class Recruiter extends User {

    private $companyName;

    public function __construct($id, $name, $email, $password, $companyName) {
        parent::__construct($id, $name, $email, $password);
        $this->companyName = $companyName;
    }

    public function getCompanyName() {
        return $this->companyName;
    }

    public function getRole()
    {
       return "Recruiter";
    }
}
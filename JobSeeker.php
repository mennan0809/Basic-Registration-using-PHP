<?php
require_once 'User.php';
class JobSeeker extends User {
    private $resume;
    private $yearsOfExperience;

    public function __construct($id,  $name, $email, $password, $resume, $yearsOfExperience) {
        parent::__construct($id, $name, $email,  $password);
        $this->resume = $resume;
        $this->yearsOfExperience = $yearsOfExperience;
    }
    public function getResume() {
        return $this->resume;
    }

    public function getYearsOfExperience() {
        return $this->yearsOfExperience;
    }

    public function getRole()
    {
        return "Job Seeker";
    }
}

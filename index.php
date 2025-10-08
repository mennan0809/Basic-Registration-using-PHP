<?php

require_once 'User.php';
require_once 'JobSeeker.php';
require_once 'Recruiter.php';
require_once 'Admin.php';

$admin = new Admin(1, "AdminUser", "admin@system.com", "root");
$admin->register();
echo "Role of {$admin->getName()}: {$admin->getRole()}<br><br>";

$jobSeeker = new JobSeeker(2, "Menna", "menna@example.com", "1234", "resume.pdf", 3);
$jobSeeker->register();
echo "Role of {$jobSeeker->getName()}: {$jobSeeker->getRole()}<br><br>";

$recruiter = new Recruiter(3, "Ahmed", "recruiter@company.com", "abcd", "Tech Corp");
$recruiter->register();
echo "Role of {$recruiter->getName()}: {$recruiter->getRole()}<br><br>";

$admin->banUser($jobSeeker);
echo "{$jobSeeker->getName()}'s status: {$jobSeeker->getStatus()}<br><br>";

$admin->unbanUser($jobSeeker);
echo "{$jobSeeker->getName()}'s status: {$jobSeeker->getStatus()}<br><br>";

echo "<b>All Registered Users:</b><br>";
$admin->listUsers();


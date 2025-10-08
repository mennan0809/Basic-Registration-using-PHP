<?php

require_once 'User.php';

class Admin extends User {

    public function getRole() {
        return "Admin";
    }

    public function banUser(User $user) {
       $user->setStatus("Banned");
        echo "{$user->getName()} has been banned.<br>";
    }

    public function unbanUser(User $user) {
        $user->setStatus("Active");
        echo "{$user->getName()} has been unbanned.<br>";
    }
}

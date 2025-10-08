<?php

abstract class User {
    protected $id;
    protected $name;
    protected $email;
    protected $password;
    protected $status = "Active";

    protected static $users = [];

    public function __construct($id, $name, $email, $password) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
    }

    public function getName() {
        return $this->name;
    }

    public function getEmail() {
        return $this->email;
    }

    abstract public function getRole();

    public function register() {
        static::$users[] = $this;
        echo "{$this->getRole()} '{$this->name}' registered successfully!<br>";
    }

    public static function listUsers() {
        foreach (static::$users as $u) {
            echo "ID: {$u->id} | Name: {$u->name} | Email: {$u->email} | Role: {$u->getRole()}<br>";
        }
    }

    public function setStatus($status) {
        $this->status = $status;
    }

    public function getStatus() {
        return $this->status;
    }

}

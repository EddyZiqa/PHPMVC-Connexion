<?php
require_once '../config/config.php';

class UserModel {
    private $pdo;
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function emailExists($email) {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM utilisateurs WHERE email_user = ?');
        $stmt->execute([$email]);
        return $stmt->fetchColumn() > 0;
    }

    public function createUser($username, $passwordHash, $email, $fonction) {
        $stmt = $this->pdo->prepare('INSERT INTO utilisateurs (login_user, pwd_user, email_user, fonction) VALUES (?, ?, ?, ?)');
        return $stmt->execute([$username, $passwordHash, $email, $fonction]);
    }

    public function getUserByUsernameAndEmail($username, $email) {
        $stmt = $this->pdo->prepare('SELECT * FROM utilisateurs WHERE login_user = ? AND email_user = ?');
        $stmt->execute([$username, $email]);
        return $stmt->fetch();
    }

    public function getUserByUsername($username) {
        $stmt = $this->pdo->prepare('SELECT * FROM utilisateurs WHERE login_user = ?');
        $stmt->execute([$username]);
        return $stmt->fetch();
    }
}

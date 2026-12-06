<?php
class User {
    static function findByUsername($u) {
        $s = Database::get()->prepare('SELECT * FROM users WHERE username=?');
        $s->execute([$u]);
        return $s->fetch() ?: null;
    }
    static function findById($id) {
        $s = Database::get()->prepare('SELECT id, username, created_at FROM users WHERE id=?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }
    static function all() {
        return Database::get()->query('SELECT id, username, created_at FROM users ORDER BY id')->fetchAll();
    }
    static function create($username, $password) {
        $s = Database::get()->prepare('INSERT INTO users(username,password_hash) VALUES(?,?)');
        $s->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
    }
    static function updateAccount($id, $username, $password = null) {
        if ($password !== null && $password !== '') {
            $s = Database::get()->prepare('UPDATE users SET username=?, password_hash=? WHERE id=?');
            $s->execute([$username, password_hash($password, PASSWORD_DEFAULT), $id]);
        } else {
            $s = Database::get()->prepare('UPDATE users SET username=? WHERE id=?');
            $s->execute([$username, $id]);
        }
    }
    static function passwordHash($id) {
        $s = Database::get()->prepare('SELECT password_hash FROM users WHERE id=?');
        $s->execute([$id]);
        return $s->fetchColumn() ?: null;
    }
}

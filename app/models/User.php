<?php
class User {
    static function findByUsername($u) {
        $s = Database::get()->prepare('SELECT * FROM users WHERE username=?'); $s->execute([$u]);
        return $s->fetch() ?: null;
    }
}

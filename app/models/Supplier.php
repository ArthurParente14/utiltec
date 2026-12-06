<?php
class Supplier {
    static function all() {
        return Database::get()->query('SELECT * FROM suppliers ORDER BY name')->fetchAll();
    }
    static function create($name, $contact, $phone, $email) {
        $s = Database::get()->prepare('INSERT INTO suppliers(name,contact,phone,email) VALUES(?,?,?,?)');
        $s->execute([$name,$contact ?: null,$phone ?: null,$email ?: null]);
    }
    static function delete($id) {
        Database::get()->prepare('DELETE FROM suppliers WHERE id=?')->execute([$id]);
    }
}

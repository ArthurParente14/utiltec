<?php
class Product {
    private const BASE = 'SELECT p.*, c.name AS cat FROM products p JOIN categories c ON c.id = p.category_id';

    static function list($catIds = null, $onlyActive = true, $search = '') {
        $sql = self::BASE . ' WHERE 1';
        $params = [];
        if ($onlyActive) $sql .= ' AND p.active=1';
        if ($catIds) $sql .= ' AND p.category_id IN (' . implode(',', array_map('intval', $catIds)) . ')';
        if ($search !== '') {
            $sql .= ' AND (p.name LIKE ? OR c.name LIKE ?)';
            $term = '%' . $search . '%';
            $params = [$term, $term];
        }
        $stmt = Database::get()->prepare($sql . ' ORDER BY p.id DESC');
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    static function featured($n = 4) {
        return Database::get()->query(self::BASE . ' WHERE p.active=1 AND p.featured=1 ORDER BY p.id DESC LIMIT ' . (int)$n)->fetchAll();
    }

    static function find($id) {
        $s = Database::get()->prepare('SELECT * FROM products WHERE id=?'); $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    static function save($id, $d) {
        $pdo = Database::get();
        $v = [$d['category_id'], $d['name'], $d['price'], $d['stock'], $d['image'], $d['featured'], $d['active']];
        if ($id) {
            $pdo->prepare('UPDATE products SET category_id=?, name=?, price=?, stock=?, image=?, featured=?, active=? WHERE id=?')->execute(array_merge($v, [$id]));
        } else {
            $pdo->prepare('INSERT INTO products(category_id,name,price,stock,image,featured,active) VALUES(?,?,?,?,?,?,?)')->execute($v);
        }
    }

    static function delete($id) {
        $p = self::find($id);
        Database::get()->prepare('DELETE FROM products WHERE id=?')->execute([$id]);
        return $p['image'] ?? null;
    }
}

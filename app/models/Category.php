<?php
class Category {
    static function all() { return Database::get()->query('SELECT * FROM categories ORDER BY name')->fetchAll(); }

    static function find($id) {
        $s = Database::get()->prepare('SELECT * FROM categories WHERE id=?'); $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    // Árvore aninhada (cada nó tem 'children'), profundidade ilimitada
    static function tree($rows = null, $parent = null) {
        $rows = $rows ?? self::all(); $out = [];
        foreach ($rows as $r) {
            if ($r['parent_id'] == $parent) { $r['children'] = self::tree($rows, $r['id']); $out[] = $r; }
        }
        return $out;
    }

    // Lista plana com 'depth', ótima para <select> e para a tela do admin
    static function flat($tree = null, $d = 0) {
        $tree = $tree ?? self::tree(); $o = [];
        foreach ($tree as $n) {
            $o[] = ['id' => $n['id'], 'name' => $n['name'], 'parent_id' => $n['parent_id'], 'depth' => $d, 'label' => str_repeat('— ', $d) . $n['name']];
            $o = array_merge($o, self::flat($n['children'], $d + 1));
        }
        return $o;
    }

    // IDs da categoria + todas as descendentes
    static function descendantIds($id, $rows = null) {
        $rows = $rows ?? self::all(); $ids = [(int)$id]; $queue = [(int)$id];
        while ($queue) {
            $cur = array_shift($queue);
            foreach ($rows as $r) {
                $rid = (int)$r['id'];
                if ((int)$r['parent_id'] === $cur && !in_array($rid, $ids)) { $ids[] = $rid; $queue[] = $rid; }
            }
        }
        return $ids;
    }

    // Caminho da raiz até a categoria (breadcrumb)
    static function path($id) {
        $by = array_column(self::all(), null, 'id'); $p = [];
        while ($id && isset($by[$id])) { array_unshift($p, $by[$id]); $id = $by[$id]['parent_id']; }
        return $p;
    }

    static function create($name, $parent) {
        Database::get()->prepare('INSERT INTO categories(name,parent_id) VALUES(?,?)')->execute([$name, $parent ?: null]);
    }

    static function update($id, $name, $parent) {
        if ($parent && in_array((int)$parent, self::descendantIds($id))) return false; // evita ciclo
        Database::get()->prepare('UPDATE categories SET name=?, parent_id=? WHERE id=?')->execute([$name, $parent ?: null, $id]);
        return true;
    }

    // Apaga a categoria, as filhas e os produtos (cascata). Devolve as fotos para apagar do disco.
    static function delete($id) {
        $pdo = Database::get();
        $in = implode(',', array_map('intval', self::descendantIds($id)));
        $imgs = $pdo->query("SELECT image FROM products WHERE category_id IN ($in) AND image IS NOT NULL")->fetchAll(PDO::FETCH_COLUMN);
        $pdo->prepare('DELETE FROM categories WHERE id=?')->execute([$id]);
        return $imgs;
    }
}

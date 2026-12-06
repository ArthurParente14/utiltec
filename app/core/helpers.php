<?php
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url($r = 'home', $p = []) { return BASE . '/index.php?' . http_build_query(['r' => $r] + $p); }
function asset($p) { return BASE . '/' . ltrim($p, '/'); }
function money($v) { return 'R$ ' . number_format((float)$v, 2, ',', '.'); }
function product_image_src($image) {
    if (!$image) return '';
    // Imagens novas são armazenadas como Data URI no banco.
    if (strpos($image, 'data:image/') === 0) return $image;
    // Compatibilidade com imagens antigas que ainda existam na pasta uploads.
    return asset('uploads/' . rawurlencode($image));
}
function csrf() { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
function csrf_field() { return '<input type="hidden" name="csrf" value="' . csrf() . '">'; }

function product_card($p) {
    $src = product_image_src($p['image'] ?? null);
    $img = $src ? '<img src="' . e($src) . '" alt="' . e($p['name']) . '" loading="lazy">' : '<span>📦</span>';
    $has = (int)$p['stock'] > 0;
    $msg = rawurlencode('Olá! Tenho interesse em: ' . $p['name']);
    echo '<div class="card"><div class="ph">' . $img . '</div><small>' . e($p['cat']) . '</small><h3>' . e($p['name']) . '</h3>'
       . '<div class="price">' . money($p['price']) . '</div><div class="stock">' . ($has ? 'Disponível: ' . (int)$p['stock'] : 'Esgotado') . '</div>'
       . ($has ? '<a class="buy" target="_blank" rel="noopener" href="https://wa.me/' . WHATSAPP . '?text=' . $msg . '">COMPRAR</a>' : '<span class="buy off">ESGOTADO</span>') . '</div>';
}

function render_tree($nodes, $openIds, $currentId) {
    echo '<ul>';
    foreach ($nodes as $n) {
        $a = '<a class="' . ($n['id'] == $currentId ? 'on' : '') . '" href="' . e(url('home', ['cat' => $n['id']])) . '#categorias">' . e($n['name']) . '</a>';
        if ($n['children']) {
            echo '<li><details' . (in_array($n['id'], $openIds) ? ' open' : '') . '><summary>' . $a . '</summary>';
            render_tree($n['children'], $openIds, $currentId);
            echo '</details></li>';
        } else {
            echo '<li class="leaf">' . $a . '</li>';
        }
    }
    echo '</ul>';
}

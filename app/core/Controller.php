<?php
class Controller {
    protected function view($v, $d = [], $layout = 'site') {
        extract($d);
        $content = APP . "/views/$v.php";
        require APP . "/views/layouts/$layout.php";
    }
    protected function redirect($r, $p = []) { header('Location: ' . url($r, $p)); exit; }
    protected function flash($type, $msg) { $_SESSION['flash'] = [$type, $msg]; }
    protected function requireAuth() { if (empty($_SESSION['uid'])) $this->redirect('admin/login'); }
    protected function checkCsrf() {
        if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(400); exit('Sessão expirada. Volte e tente de novo.'); }
    }
    protected function upload($field, $old = null) {
        if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return $old;
        $f = $_FILES[$field];
        if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 3 * 1024 * 1024) throw new Exception('Foto inválida ou maior que 3 MB.');
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) throw new Exception('Use fotos JPG, PNG ou WEBP.');
        $bytes = file_get_contents($f['tmp_name']);
        if ($bytes === false) throw new Exception('Não foi possível ler a foto enviada.');
        // Vercel não mantém arquivos gravados no disco entre execuções.
        // Data URI no LONGTEXT do TiDB mantém a imagem persistente.
        return 'data:' . $mime . ';base64,' . base64_encode($bytes);
    }
    protected function removeImage($n) {
        // Imagens armazenadas no banco não precisam de exclusão no sistema de arquivos.
        if (!$n || strpos($n, 'data:image/') === 0) return;
        $p = UPLOAD_DIR . '/' . basename($n);
        if (is_file($p)) unlink($p);
    }
}

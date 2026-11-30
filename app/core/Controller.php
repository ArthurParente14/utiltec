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
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
        if (!$ext) throw new Exception('Use fotos JPG, PNG ou WEBP.');
        if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
        $name = bin2hex(random_bytes(8)) . '.' . $ext;
        move_uploaded_file($f['tmp_name'], UPLOAD_DIR . '/' . $name);
        if ($old) $this->removeImage($old);
        return $name;
    }
    protected function removeImage($n) { $p = UPLOAD_DIR . '/' . basename($n); if ($n && is_file($p)) unlink($p); }
}

<?php
class AdminController extends Controller {
    function login() {
        $err = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->checkCsrf();
            $u = User::findByUsername(trim($_POST['username'] ?? ''));
            if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['uid'] = $u['id'];
                $this->redirect('admin');
            }
            $err = 'Usuário ou senha inválidos.';
        }
        $this->view('admin/login', compact('err'), 'admin');
    }

    function logout() {
        $this->checkCsrf();
        $_SESSION = []; session_destroy();
        $this->redirect('admin/login');
    }

    function dashboard() {
        $this->requireAuth();
        $this->view('admin/dashboard', ['cats' => Category::flat(), 'products' => Product::list(null, false)], 'admin');
    }

    function categorySave() {
        $this->requireAuth(); $this->checkCsrf();
        $id = (int)($_POST['id'] ?? 0); $name = trim($_POST['name'] ?? ''); $parent = (int)($_POST['parent_id'] ?? 0);
        if ($name === '') { $this->flash('err', 'Informe o nome da categoria.'); $this->redirect('admin'); }
        if ($id) {
            Category::update($id, $name, $parent) ? $this->flash('ok', 'Categoria atualizada.') : $this->flash('err', 'Uma categoria não pode ficar dentro dela mesma.');
        } else {
            Category::create($name, $parent); $this->flash('ok', 'Categoria criada.');
        }
        $this->redirect('admin');
    }

    function categoryDelete() {
        $this->requireAuth(); $this->checkCsrf();
        foreach (Category::delete((int)($_POST['id'] ?? 0)) as $img) $this->removeImage($img);
        $this->flash('ok', 'Categoria removida (com subcategorias e produtos).');
        $this->redirect('admin');
    }

    function productForm() {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        $this->view('admin/product', ['p' => $id ? Product::find($id) : null, 'cats' => Category::flat()], 'admin');
    }

    function productSave() {
        $this->requireAuth(); $this->checkCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $old = $id ? Product::find($id) : null;
        try {
            $name = trim($_POST['name'] ?? ''); $cat = (int)($_POST['category_id'] ?? 0);
            if ($name === '' || !Category::find($cat)) throw new Exception('Informe o nome e escolha uma categoria.');
            $image = $this->upload('image', $old['image'] ?? null);
            Product::save($id, [
                'category_id' => $cat, 'name' => $name,
                'price' => max(0, (float)$this->parsePrice($_POST['price'] ?? '0')),
                'stock' => max(0, (int)($_POST['stock'] ?? 0)), 'image' => $image,
                'featured' => isset($_POST['featured']) ? 1 : 0, 'active' => isset($_POST['active']) ? 1 : 0,
            ]);
            $this->flash('ok', 'Produto salvo.');
            $this->redirect('admin');
        } catch (Exception $e) {
            $this->flash('err', $e->getMessage());
            $this->redirect('admin/product', $id ? ['id' => $id] : []);
        }
    }

    private function parsePrice($v) {
        $v = trim($v);
        return strpos($v, ',') !== false ? str_replace(',', '.', str_replace('.', '', $v)) : $v;
    }

    function productDelete() {
        $this->requireAuth(); $this->checkCsrf();
        $img = Product::delete((int)($_POST['id'] ?? 0));
        if ($img) $this->removeImage($img);
        $this->flash('ok', 'Produto removido.');
        $this->redirect('admin');
    }
}

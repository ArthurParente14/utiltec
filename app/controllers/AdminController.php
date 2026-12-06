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
        $this->view('admin/dashboard', [
            'cats' => Category::flat(),
            'products' => Product::list(null, false),
            'suppliers' => Supplier::all(),
            'users' => User::all(),
            'currentUser' => User::findById($_SESSION['uid'])
        ], 'admin');
    }

    function userCreate() {
        $this->requireAuth(); $this->checkCsrf();
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        if (!preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $username) || strlen($password) < 8) {
            $this->flash('err', 'Use usuário com 3 a 50 caracteres (letras, números, ponto, hífen ou _) e senha com pelo menos 8 caracteres.');
            $this->redirect('admin');
        }
        if (User::findByUsername($username)) {
            $this->flash('err', 'Esse nome de usuário já está cadastrado.');
            $this->redirect('admin');
        }
        User::create($username, $password);
        $this->flash('ok', 'Usuário cadastrado com sucesso.');
        $this->redirect('admin');
    }

    function profile() {
        $this->requireAuth();
        $this->view('admin/profile', ['account' => User::findById($_SESSION['uid'])], 'admin');
    }

    function profileSave() {
        $this->requireAuth(); $this->checkCsrf();
        $id = (int)$_SESSION['uid'];
        $username = trim($_POST['username'] ?? '');
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        if (!preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $username)) {
            $this->flash('err', 'O usuário deve ter de 3 a 50 caracteres: letras, números, ponto, hífen ou _.');
            $this->redirect('admin/profile');
        }
        $existing = User::findByUsername($username);
        if ($existing && (int)$existing['id'] !== $id) {
            $this->flash('err', 'Esse nome de usuário já está em uso.');
            $this->redirect('admin/profile');
        }
        $password = null;
        if ($new !== '' || $confirm !== '') {
            $hash = User::passwordHash($id);
            if (!$current || !$hash || !password_verify($current, $hash)) {
                $this->flash('err', 'Informe sua senha atual corretamente para alterá-la.');
                $this->redirect('admin/profile');
            }
            if (strlen($new) < 8 || $new !== $confirm) {
                $this->flash('err', 'A nova senha deve ter pelo menos 8 caracteres e os campos precisam ser iguais.');
                $this->redirect('admin/profile');
            }
            $password = $new;
        }
        User::updateAccount($id, $username, $password);
        $this->flash('ok', 'Seus dados foram atualizados.');
        $this->redirect('admin/profile');
    }

    function supplierSave() {
        $this->requireAuth(); $this->checkCsrf();
        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            $this->flash('err', 'Informe o nome do fornecedor.');
            $this->redirect('admin');
        }
        Supplier::create($name, trim($_POST['contact'] ?? ''), trim($_POST['phone'] ?? ''), trim($_POST['email'] ?? ''));
        $this->flash('ok', 'Fornecedor cadastrado.');
        $this->redirect('admin');
    }

    function supplierDelete() {
        $this->requireAuth(); $this->checkCsrf();
        Supplier::delete((int)($_POST['id'] ?? 0));
        $this->flash('ok', 'Fornecedor removido.');
        $this->redirect('admin');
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

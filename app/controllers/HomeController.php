<?php
class HomeController extends Controller {
    private function catData() {
        $cat = (int)($_GET['cat'] ?? 0);
        $current = $cat ? Category::find($cat) : null;
        $path = $current ? Category::path($cat) : [];
        $search = trim($_GET['q'] ?? '');
        $products = Product::list($current ? Category::descendantIds($cat) : null, true, $search);
        return compact('current', 'path', 'products', 'search');
    }

    function index() {
        $d = $this->catData();
        $this->view('home/index', $d + [
            'tree' => Category::tree(),
            'openIds' => array_column($d['path'], 'id'),
            'featured' => Product::featured(4),
        ]);
    }

    // Só o pedaço da vitrine, usado pelo JavaScript (sem recarregar a página)
    function items() {
        extract($this->catData());
        require APP . '/views/home/_items.php';
    }
}

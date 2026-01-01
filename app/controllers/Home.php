<?php
class Home extends Controller {
    public function index() {
        require '../app/views/layout/header.php';
        $this->view('home/index');
        require '../app/views/layout/footer.php';
    }
}
?>
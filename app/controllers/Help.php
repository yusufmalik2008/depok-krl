<?php
class Help extends Controller {
    public function index() {
        require '../app/views/layout/header.php';  // if you want consistent header
        $this->view('help/index');
        require '../app/views/layout/footer.php'; // optional
    }
}
?>
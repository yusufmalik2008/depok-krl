<?php
class Auth extends Controller {
    private $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = $this->model('User');
    }

    public function login() {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = $_POST['password'];

            if (empty($username) || empty($password)) {
                $error = 'Please fill in all fields';
            } else {
                $user = $this->userModel->findByUsername($username);

                if ($user && password_verify($password, $user->password_hash)) {
                    $_SESSION['user_id'] = $user->user_id;
                    $_SESSION['username'] = $user->username;
                    $_SESSION['full_name'] = $user->full_name;

                    header('Location: ' . BASE_URL);
                    exit;
                } else {
                    $error = 'Invalid username or password';
                }
            }
        }

        // Load the view
        //require '../app/views/layout/header.php';
        $this->view('auth/login', ['error' => $error]);
       // require '../app/views/layout/footer.php';
    }

    public function register() {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $full_name = trim($_POST['full_name']);
            $username = trim($_POST['username']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $confirm = $_POST['confirm_password'];

            if (empty($full_name) || empty($username) || empty($email) || empty($password)) {
                $error = 'Please fill in all fields';
            } elseif ($password !== $confirm) {
                $error = 'Passwords do not match';
            } elseif ($this->userModel->findByUsername($username)) {
                $error = 'Username already taken';
            } elseif ($this->userModel->findByEmail($email)) {
                $error = 'Email already registered';
            } else {
                $data = [
                    'username' => $username,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    'full_name' => $full_name,
                    'email' => $email
                ];

                if ($this->userModel->register($data)) {
                    header('Location: ' . BASE_URL . 'auth/login');
                    exit;
                } else {
                    $error = 'Registration failed. Try again.';
                }
            }
        }

       // require '../app/views/layout/header.php';
        $this->view('auth/register', ['error' => $error]);
       // require '../app/views/layout/footer.php';
    }

    public function logout() {
        session_destroy();
        header('Location: ' . BASE_URL);
        exit;
    }
}
?>
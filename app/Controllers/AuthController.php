<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DAOFactory;
use App\DAO\Contracts\UserDAOInterface;
use App\Models\User;

final class AuthController extends Controller
{
    private UserDAOInterface $userDAO;

    public function __construct()
    {
        $this->userDAO = DAOFactory::createUserDAO();
    }

    public function showLogin(): void
    {
        $this->view('auth/login');
    }

    public function showRegister(): void
    {
        $this->view('auth/register');
    }

    public function login(): void
    {
        $this->validateCsrfToken();

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $user = $this->userDAO->findByEmail($email);

        if ($user === null || !password_verify($password, $user->password)) {
            $this->flash('E-mail ou senha inválidos.', 'error');
            $this->redirect('/login');
        }

        $this->authenticate($user);
        $this->redirect('/');
    }

    public function register(): void
    {
        $this->validateCsrfToken();

        $name = trim($_POST['name'] ?? '');
        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';

        if ($name === '' || $email === false || strlen($password) < 6) {
            $this->flash(
                'Preencha os dados corretamente. A senha deve ter 6 caracteres.',
                'error'
            );
            $this->redirect('/cadastro');
        }

        if ($this->userDAO->findByEmail($email) !== null) {
            $this->flash('Este e-mail já está cadastrado.', 'error');
            $this->redirect('/cadastro');
        }

        $user = new User(
            id: null,
            name: $name,
            email: $email,
            password: password_hash($password, PASSWORD_BCRYPT)
        );

        $user->id = $this->userDAO->create($user);
        $this->authenticate($user);
        $this->redirect('/');
    }

    public function logout(): void
    {
        $this->validateCsrfToken();
        session_destroy();
        $this->redirect('/login');
    }

    private function authenticate(User $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_name'] = $user->name;
    }
}

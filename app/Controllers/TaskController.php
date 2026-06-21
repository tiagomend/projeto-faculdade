<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DAOFactory;
use App\DAO\Contracts\TaskDAOInterface;
use App\Models\Task;

final class TaskController extends Controller
{
    private TaskDAOInterface $taskDAO;

    public function __construct()
    {
        $this->taskDAO = DAOFactory::createTaskDAO();
    }

    public function index(): void
    {
        $userId = $this->requireAuthenticatedUser();
        $tasks = $this->taskDAO->allByUser($userId);

        $this->view('tasks/index', compact('tasks'));
    }

    public function create(): void
    {
        $this->requireAuthenticatedUser();
        $this->view('tasks/form', ['task' => null]);
    }

    public function store(): void
    {
        $userId = $this->requireAuthenticatedUser();
        $this->validateCsrfToken();

        $task = $this->taskFromRequest($userId);

        if ($task->title === '') {
            $this->flash('O título é obrigatório.', 'error');
            $this->redirect('/tarefas/criar');
        }

        $this->taskDAO->create($task);
        $this->flash('Tarefa criada.');
        $this->redirect('/');
    }

    public function edit(): void
    {
        $userId = $this->requireAuthenticatedUser();
        $taskId = (int) ($_GET['id'] ?? 0);
        $task = $this->taskDAO->find($taskId, $userId);

        if ($task === null) {
            http_response_code(404);
            exit('Tarefa não encontrada.');
        }

        $this->view('tasks/form', compact('task'));
    }

    public function update(): void
    {
        $userId = $this->requireAuthenticatedUser();
        $this->validateCsrfToken();

        $taskId = (int) ($_POST['id'] ?? 0);
        $task = $this->taskFromRequest($userId, $taskId);
        $storedTask = $this->taskDAO->find($taskId, $userId);

        if ($task->title === '' || $storedTask === null) {
            $this->flash('Tarefa inválida.', 'error');
            $this->redirect('/');
        }

        $this->taskDAO->update($task);
        $this->flash('Tarefa atualizada.');
        $this->redirect('/');
    }

    public function destroy(): void
    {
        $userId = $this->requireAuthenticatedUser();
        $this->validateCsrfToken();

        $taskId = (int) ($_POST['id'] ?? 0);
        $this->taskDAO->delete($taskId, $userId);

        $this->flash('Tarefa excluída.');
        $this->redirect('/');
    }

    private function taskFromRequest(int $userId, ?int $taskId = null): Task
    {
        $status = $_POST['status'] ?? 'pendente';

        if (!in_array($status, ['pendente', 'concluida'], true)) {
            $status = 'pendente';
        }

        return new Task(
            id: $taskId,
            userId: $userId,
            title: trim($_POST['title'] ?? ''),
            description: trim($_POST['description'] ?? ''),
            status: $status
        );
    }
}

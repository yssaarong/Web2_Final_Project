<?php

namespace App\Controllers;

use App\Models\Task;
use Core\Http\Request;
use Core\Http\Response;
use Core\View\Engine;

/**
 * TaskController - handles all task operations
 * Single Responsibility: Task request handling
 */
class TaskController
{
    public function __construct(private Engine $view) {}

    public function index(Request $request, Response $response): string
    {
        return $this->view->render('tasks.index', [
            'tasks' => Task::all(),
        ]);
    }

    public function show(Request $request, Response $response, array $params): string
    {
        $task = $this->findTask($params['id'] ?? null);

        if (!$task) {
            $response->setStatusCode(404);
            return 'Task not found.';
        }

        return $this->view->render('tasks.show', [
            'task' => $task,
        ]);
    }

    public function create(Request $request, Response $response): string
    {
        return $this->view->render('tasks.create', [
            'errors' => [],
            'old' => [
                'title' => '',
                'description' => '',
            ],
        ]);
    }

    public function store(Request $request, Response $response): ?string
    {
        $data = $request->getPostParams();
        $data['status'] = $data['status'] ?? Task::STATUS_PENDING;
        $data = Task::clean($data);
        $errors = Task::validate($data);

        if ($errors) {
            $response->setStatusCode(422);
            return $this->view->render('tasks.create', [
                'errors' => $errors,
                'old' => $data,
            ]);
        }

        $task = Task::create($data);

        if (!$task) {
            $response->setStatusCode(500);
            return 'Failed to create task.';
        }

        $response->redirect('/tasks');
        return null;
    }

    public function edit(Request $request, Response $response, array $params): string
    {
        $task = $this->findTask($params['id'] ?? null);

        if (!$task) {
            $response->setStatusCode(404);
            return 'Task not found.';
        }

        return $this->view->render('tasks.edit', [
            'task' => $task,
            'errors' => [],
        ]);
    }

    public function update(Request $request, Response $response, array $params): ?string
    {
        $task = $this->findTask($params['id'] ?? null);

        if (!$task) {
            $response->setStatusCode(404);
            return 'Task not found.';
        }

        $input = $request->getPostParams();
        $data = Task::clean([
            'title' => $input['title'] ?? $task->title,
            'description' => $input['description'] ?? $task->description,
            'status' => $input['status'] ?? $task->status,
        ]);
        $errors = Task::validate($data);

        if ($errors) {
            $response->setStatusCode(422);

            $task->title = $data['title'];
            $task->description = $data['description'];
            $task->status = $data['status'];

            return $this->view->render('tasks.edit', [
                'task' => $task,
                'errors' => $errors,
            ]);
        }

        $task->title = $data['title'];
        $task->description = $data['description'];
        $task->status = $data['status'];

        if ($task->save()) {
            $response->redirect('/tasks/' . $task->id);
            return null;
        }

        $response->setStatusCode(500);
        return 'Failed to update task.';
    }

    public function delete(Request $request, Response $response, array $params): ?string
    {
        $task = $this->findTask($params['id'] ?? null);

        if (!$task) {
            $response->setStatusCode(404);
            return 'Task not found.';
        }

        if ($task->delete()) {
            $response->redirect('/tasks');
            return null;
        }

        $response->setStatusCode(500);
        return 'Failed to delete task.';
    }

    private function findTask(mixed $id): ?Task
    {
        if ($id === null || !ctype_digit((string)$id)) {
            return null;
        }

        return Task::find($id);
    }
}

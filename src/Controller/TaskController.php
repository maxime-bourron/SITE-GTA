<?php

namespace App\Controller;

use App\Repository\Task;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

/**
 * This class makes it possible to manage routes and link a model with its view for tasks.
 */
final class TaskController extends AbstractController
{
    // ============================== CREATE ==============================
    /**
     * Route for the create task page.
     * @param Request $request object that allows you to retrieve an HTTP request
     * @param Task $task request the task model
     * @return Response returns the page with the data
     */
    #[Route('/task/create', name: 'app_task_create')]
    public function create(Request $request, Task $task): Response
    {
        if ($request->isMethod('POST')) {
            $task->createTask($request->request->all());
            return $this->redirectToRoute('app_task');
        }

        return $this->render('task/create.html.twig', [
            'statuses' => $task->readAllStatuses()
        ]);
    }


    // ============================== READ ==============================
    /**
     * Route for the task list page.
     * @param Task $task request the task model
     * @return Response returns the page with the data
     */
    #[Route('/task', name: 'app_task')]
    public function index(Task $task): Response
    {
        // Request the task recovery function from the model.
        $tasksList = $task->readAllTasks();

        // Returns the data to the template for display.
        return $this->render('task/index.html.twig', [
            'tasks' => $tasksList,
        ]);
    }


    // ============================== DELETE ==============================
    /**
     * Route for the deleting tasks.
     * @param Request $request object that allows you to retrieve an HTTP request
     * @param Task $task request the task model
     * @return Response redirects to the home page
     */
    #[Route('/task/delete', name: 'app_task_delete', methods: ['POST'])]
    public function delete(Request $request, Task $task): Response
    {
        $task->deleteTasks($request->request->all('tasks_ids'));
        return $this->redirectToRoute('app_task');
    }
}

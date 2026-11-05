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

    /**
     * Route for the assign resources to a task page.
     * @param int $id retrieve the selected ID of the task
     * @param Request $request object that allows you to retrieve an HTTP request
     * @param Task $task request the task model
     * @return Response returns the page with the data
     */
    #[Route('/task/assign_resources/{id}', name: 'app_task_assign_resources')]
    public function assignResource(int $id, Request $request, Task $task): Response
    {
        $taskIdExists = $task->readTask($id);
        if (!$taskIdExists) {
            return $this->redirectToRoute('app_task');
        }

        if ($request->isMethod('POST')) {
            $task->assignResources($request->request->all(), $request->request->all('resources_ids'));
            return $this->redirectToRoute('app_task');
        }

        $taskInfo = $task->readTask($id);
        $resourceList = $task->readAllResources();
        $assignedResources = $task->readAssignedResourcesIds($id);

        return $this->render('task/assign_resources.html.twig', [
            'task' => $taskInfo,
            'resources' => $resourceList,
            'assignedResources' => $assignedResources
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


    // ============================== UPDATE ==============================
    /**
     * Route for the task update page.
     * @param int $id retrieve the selected ID to be modified
     * @param Request $request object that allows you to retrieve an HTTP request
     * @param Task $task request the task model
     * @return Response returns the page with the data
     */
    #[Route('/task/update/{id}', name: 'app_task_update')]
    public function update(int $id, Request $request, Task $task): Response
    {
        $taskIdExists = $task->readTask($id);
        if (!$taskIdExists) {
            return $this->redirectToRoute('app_task');
        }

        if ($request->isMethod('POST')) {
            $task->updateTask($request->request->all());
            return $this->redirectToRoute('app_task');
        }

        $taskInfo = $task->readTask($id);
        return $this->render('task/update.html.twig', [
            'task' => $taskInfo,
            'statuses' => $task->readAllStatuses()
        ]);
    }


    // ============================== DELETE ==============================
    /**
     * Route for deleting tasks.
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

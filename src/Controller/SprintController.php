<?php

namespace App\Controller;

use App\Repository\Sprint;
use App\Repository\Task;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

/**
 * This class makes it possible to manage routes and link a model with its view for sprints.
 */
final class SprintController extends AbstractController
{
    // ============================== CREATE ==============================
    /**
     * Route for the create sprint page.
     * @param Request $request object that allows you to retrieve an HTTP request
     * @param Sprint $sprint request the sprint model
     * @return Response returns the page with the data
     */
    #[Route('/sprint/create', name: 'app_sprint_create')]
    public function create(Request $request, Sprint $sprint): Response
    {
        if ($request->isMethod('POST')) {
            $sprint->createSprint($request->request->all());
            return $this->redirectToRoute('app_sprint');
        }

        return $this->render('sprint/create.html.twig');
    }


    // ============================== READ ==============================
    /**
     * Route for the sprint list page.
     * @param Sprint $sprint request the sprint model
     * @return Response returns the page with the data
     */
    #[Route('/', name: 'app_sprint')]
    public function index(Sprint $sprint): Response
    {
        // Request the sprint recovery function from the model.
        $sprintsList = $sprint->readAllSprints();

        // Returns the data to the template for display.
        return $this->render('sprint/index.html.twig', [
            'sprints' => $sprintsList,
        ]);
    }

    /**
     * Route for the sprint workflow page.
     * @param int $id retrieve the selected ID of the sprint
     * @param Sprint $sprint request the sprint model
     * @param Task $task request the task model
     * @return Response returns the page with the data
     */
    #[Route('/workflow/{id}', name: 'app_sprint_workflow')]
    public function workflow(int $id, Sprint $sprint, Task $task): Response
    {
        $sprintIdExists = $sprint->readSprint($id);
        if (!$sprintIdExists) {
            return $this->redirectToRoute('app_sprint');
        }

        return $this->render('sprint/workflow.html.twig', [
            'sprint' => $sprint->readSprint($id),
            'userStories' => $sprint->readUserStoriesBySprint($id),
            'tasks' => $sprint->readTasksBySprint($id),
            'statuses' => $task->readAllStatuses()
        ]);
    }


    // ============================== UPDATE ==============================
    /**
     * Route for the sprint update page.
     * @param int $id retrieve the selected ID to be modified
     * @param Request $request object that allows you to retrieve an HTTP request
     * @param Sprint $sprint request the sprint model
     * @return Response returns the page with the data
     */
    #[Route('/sprint/update/{id}', name: 'app_sprint_update')]
    public function update(int $id, Request $request, Sprint $sprint): Response
    {
        $sprintIdExists = $sprint->readSprint($id);
        if (!$sprintIdExists) {
            return $this->redirectToRoute('app_sprint');
        }

        if ($request->isMethod('POST')) {
            $sprint->updateSprint($request->request->all());
            return $this->redirectToRoute('app_sprint');
        }

        $sprintInfo = $sprint->readSprint($id);
        return $this->render('sprint/update.html.twig', [
            'sprint' => $sprintInfo
        ]);
    }

    /**
     * Route for the assign tasks to a sprint page.
     * @param int $id retrieve the selected ID of the sprint
     * @param Request $request object that allows you to retrieve an HTTP request
     * @param Sprint $sprint request the sprint model
     * @return Response returns the page with the data
     */
    #[Route('/sprint/assign_tasks/{id}', name: 'app_sprint_assign_tasks')]
    public function assignTask(int $id, Request $request, Sprint $sprint): Response
    {
        $sprintIdExists = $sprint->readSprint($id);
        if (!$sprintIdExists) {
            return $this->redirectToRoute('app_sprint');
        }

        if ($request->isMethod('POST')) {
            $sprint->assignTasks($request->request->all(), $request->request->all('tasks_ids'));
            return $this->redirectToRoute('app_sprint');
        }

        $sprintInfo = $sprint->readSprint($id);
        $taskList = $sprint->readAllTasks();

        return $this->render('sprint/assign_tasks.html.twig', [
            'sprint' => $sprintInfo,
            'tasks' => $taskList
        ]);
    }

    /**
     * Route for updating the status of a task from the workflow.
     * @param Request $request object that allows you to retrieve an HTTP request
     * @param Task $task request the task model
     * @return Response redirects to the sprint workflow
     */
    #[Route('/task/update_status', name: 'app_task_update_status', methods: ['POST'])]
    public function updateStatus(Request $request, Task $task): Response
    {
        // Update the status of the task
        $task->updateStatus($request->request->get('id_task'), $request->request->get('status'));

        // Go back to the workflow of the sprint
        return $this->redirectToRoute('app_sprint_workflow', [
            'id' => $request->request->get('id_sprint')
        ]);
    }


    // ============================== ARCHIVE ==============================
    /**
     * Route for sprints archiving.
     * @param Request $request object that allows you to retrieve an HTTP request
     * @param Sprint $sprint request the sprint model
     * @return Response redirects to the home page
     */
    #[Route('/sprint/archive', name: 'app_sprint_archive', methods: ['POST'])]
    public function archive(Request $request, Sprint $sprint): Response
    {
        $sprint->archiveSprints($request->request->all('sprints_ids'));
        return $this->redirectToRoute('app_sprint');
    }
}

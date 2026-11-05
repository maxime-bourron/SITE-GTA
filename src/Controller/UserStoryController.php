<?php

namespace App\Controller;

use App\Repository\UserStory;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

/**
 * This class makes it possible to manage routes and link a model with its view for user stories.
 */
final class UserStoryController extends AbstractController
{
    // ============================== CREATE ==============================
    /**
     * Route for the create user story page.
     * @param Request $request object that allows you to retrieve an HTTP request
     * @param UserStory $userStory request the user story model
     * @return Response returns the page with the data
     */
    #[Route('/user_story/create', name: 'app_user_story_create')]
    public function create(Request $request, UserStory $userStory): Response
    {
        if ($request->isMethod('POST')) {
            $userStory->createUserStory($request->request->all());
            return $this->redirectToRoute('app_user_story');
        }

        return $this->render('user_story/create.html.twig');
    }


    // ============================== READ ==============================
    /**
     * Route for the user story list page.
     * @param UserStory $userStory request the user story model
     * @return Response returns the page with the data
     */
    #[Route('/user_story', name: 'app_user_story')]
    public function index(UserStory $userStory): Response
    {
        // Request the user story recovery function from the model.
        $userStoriesList = $userStory->readAllUserStories();

        // Returns the data to the template for display.
        return $this->render('user_story/index.html.twig', [
            'userStories' => $userStoriesList,
        ]);
    }


    // ============================== UPDATE ==============================
    /**
     * Route for the user story update page.
     * @param int $id retrieve the selected ID to be modified
     * @param Request $request object that allows you to retrieve an HTTP request
     * @param UserStory $userStory request the user story model
     * @return Response returns the page with the data
     */
    #[Route('/user_story/update/{id}', name: 'app_user_story_update')]
    public function update(int $id, Request $request, UserStory $userStory): Response
    {
        $userStoryIdExists = $userStory->readUserStory($id);
        if (!$userStoryIdExists) {
            return $this->redirectToRoute('app_user_story');
        }

        if ($request->isMethod('POST')) {
            $userStory->updateUserStory($request->request->all());
            return $this->redirectToRoute('app_user_story');
        }

        $userStoryInfo = $userStory->readUserStory($id);
        return $this->render('user_story/update.html.twig', [
            'userStory' => $userStoryInfo
        ]);
    }

    /**
     * Route for the assign tasks to a user story page.
     * @param int $id retrieve the selected ID of the user story
     * @param Request $request object that allows you to retrieve an HTTP request
     * @param UserStory $userStory request the user story model
     * @return Response returns the page with the data
     */
    #[Route('/user_story/assign_tasks/{id}', name: 'app_user_story_assign_tasks')]
    public function assignTask(int $id, Request $request, UserStory $userStory): Response
    {
        $userStoryIdExists = $userStory->readUserStory($id);
        if (!$userStoryIdExists) {
            return $this->redirectToRoute('app_user_story');
        }

        if ($request->isMethod('POST')) {
            $userStory->assignTasks($request->request->all(), $request->request->all('tasks_ids'));
            return $this->redirectToRoute('app_user_story');
        }

        $userStoryInfo = $userStory->readUserStory($id);
        $taskList = $userStory->readAllTasks();

        return $this->render('user_story/assign_tasks.html.twig', [
            'userStory' => $userStoryInfo,
            'tasks' => $taskList
        ]);
    }


    // ============================== DELETE ==============================
    /**
     * Route for deleting user stories.
     * @param Request $request object that allows you to retrieve an HTTP request
     * @param UserStory $userStory request the user story model
     * @return Response redirects to the home page
     */
    #[Route('/user_story/delete', name: 'app_user_story_delete', methods: ['POST'])]
    public function delete(Request $request, UserStory $userStory): Response
    {
        $userStory->deleteUserStories($request->request->all('user_stories_ids'));
        return $this->redirectToRoute('app_user_story');
    }
}

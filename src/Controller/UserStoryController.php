<?php

namespace App\Controller;

use App\Repository\UserStory;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * This class makes it possible to manage routes and link a model with its view for user stories.
 */
final class UserStoryController extends AbstractController
{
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
}

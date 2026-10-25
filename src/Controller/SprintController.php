<?php

namespace App\Controller;

use App\Repository\Sprint;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * This class makes it possible to manage routes and link a model with its view for sprints.
 */
final class SprintController extends AbstractController
{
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
}

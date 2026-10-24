<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class UserStoryController extends AbstractController
{
    #[Route('/user_story', name: 'app_user_story')]
    public function index(): Response
    {
        return $this->render('user_story/index.html.twig');
    }
}

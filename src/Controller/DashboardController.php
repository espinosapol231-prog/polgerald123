<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(): Response
    {
        $user = $this->getUser();

        if (!$user) {
            $message = 'No user detected. Check firewall and login.';
            return $this->render('dashboard/index.html.twig', [
                'message' => $message,
                'username' => 'Guest',
                'roles' => [],
            ]);
        }

        $roles = $user->getRoles();

        $message = in_array('ROLE_ADMIN', $roles, true)
            ? 'You are logged in as Admin. You have full access.'
            : 'You are logged in as Regular User. Limited access granted.';

        return $this->render('dashboard/index.html.twig', [
            'message' => $message,
            'username' => $user->getUserIdentifier(),
            'roles' => $roles,
        ]);
    }
}

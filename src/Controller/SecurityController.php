<?php
declare(strict_types=1);
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

final class SecurityController extends AbstractController
{
    #[Route('/login', name: 'app_login', methods: ['GET','POST'])]
    public function login(AuthenticationUtils $utils) : Response 
    {
        return $this->render('security/login.html.twig', [
            'last_username' => $utils->getLastUsername(),
            'error'=>$utils->getLastAuthenticationError(),
        ]
        );
        
    }

    #[Route('/logout', name:'app_logout', methods:['POST'])]
    public function logout(): never
    {
        throw new \LogicException('The firewall handles logout.');

    }
}
<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class StudentsController extends AbstractController
{
    #[Route('/liststudents/{var}', name: 'popa')]
    public function liststudents($var): Response
    {
        return new Response("hello ".$var);
    }
    #[Route('/show', name: 'app_show')]
    public function showstudent()
    {
        return $this->render("students/show.html.twig");
    }
    #[Route('/gotoindex', name: 'app_gotoindex')]
    public function gotoindex()
    {
        return $this -> redirectToRoute("app_students");
    }
}

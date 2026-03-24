<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/', name: 'download_index', methods: ['GET'])]
class DownloadController extends AbstractController
{
    public function __invoke(): Response
    {
        return $this->render('download/index.html.twig');
    }
}
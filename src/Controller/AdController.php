<?php

namespace App\Controller;

use App\Repository\AnnnoncesRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AdController extends AbstractController
{
    #[Route('/ad', name: 'app_ad')]
    public function index(AnnnoncesRepository $repository): Response
    {
        $annonces = $repository->findAll();

        return $this->render('ad/index.html.twig', [
            'annonces' => $annonces,
        ]);
    }
}
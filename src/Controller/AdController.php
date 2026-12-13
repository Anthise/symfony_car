<?php

namespace App\Controller;

use App\Entity\Annnonces;
use App\Repository\AnnnoncesRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AdController extends AbstractController
{
    #[Route('/ad', name: 'app_ad')]
    public function index(AnnnoncesRepository $repository): Response
    {
        return $this->render('ad/index.html.twig', [
            'annonces' => $repository->findAll(),
        ]);
    }

    #[Route('/ad/{id}', name: 'app_ad_show')]
    public function show(Annnonces $annonce): Response
    {
        return $this->render('ad/show.html.twig', [
            'annonce' => $annonce,
        ]);
    }
}
<?php

namespace App\Controller;

use App\Entity\Annnonces;
use App\Repository\AnnnoncesRepository;
use App\Form\AnnnoncesType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Image;

class AdController extends AbstractController
{
    #[Route('/ad', name: 'app_ad')]
    public function index(AnnnoncesRepository $repository): Response
    {
        return $this->render('ad/index.html.twig', [
            'annonces' => $repository->findAll(),
        ]);
    }

    #[Route('/ad/{id}', name: 'app_ad_show', requirements: ['id' => '\d+'])]
    public function show(Annnonces $annonce): Response
    {
        return $this->render('ad/show.html.twig', [
            'annonce' => $annonce,
        ]);
    }

    #[Route('/ad/new', name: 'app_ad_new')]
public function new(Request $request, EntityManagerInterface $manager): Response
{
    $annonce = new Annnonces();

    $form = $this->createForm(AnnnoncesType::class, $annonce);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {

        $manager->persist($annonce);

        $photos = $form->get('galerie')->getData();

        foreach ($photos as $url) {

            if (empty($url)) {
                continue;
            }

            $image = new Image();
            $image->setUrl($url);
            $image->setAnnonce($annonce);

            $manager->persist($image);
        }

        $manager->flush();

        return $this->redirectToRoute('app_ad');
    }

    return $this->render('ad/new.html.twig', [
        'form' => $form->createView(),
    ]);
}
}
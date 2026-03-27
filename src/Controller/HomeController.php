<?php

namespace App\Controller;

use Twig\Environment;
use App\Repository\EventRepository;
use App\Repository\ImageRepository;
use App\Repository\VideoRepository;
use App\Repository\ProductRepository;
use App\Repository\CategoryRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class HomeController extends AbstractController
{
#[Route('/', name: 'app_accueil')]
public function home(
    EventRepository $eventRepository,
    ImageRepository $imageRepository,
    VideoRepository $videoRepository
): Response {
    $events = $eventRepository->findBy([], ['id' => 'DESC'], 3);
    $images = $imageRepository->findAll();
    $video = $videoRepository->findOneBy([], ['id' => 'DESC']); // ❗ une seule vidéo

    return $this->render('pages/home.html.twig', [
        'events' => $events,
        'images' => $images,
        'video' => $video,
    ]);
}

    #[Route('/carte', name: 'app_carte')]
    public function carte(): Response
    {
        return $this->render('pages/carte.html.twig');
    }

#[Route('/reservation', name: 'app_reservation')]
public function reservation(ImageRepository $imageRepository, ProductRepository $productRepository, CategoryRepository $categoryRepository): Response
{
    $images = $imageRepository->findAll();
    $products = $productRepository->findAll();
    $categories = $categoryRepository->findAll();

    return $this->render('pages/reservation.html.twig', [
        'images' => $images,
        'products' => $products,
        'categories' => $categories
    ]);
}



    #[Route('/evenement', name: 'app_evenement')]
     public function index(EventRepository $eventRepository): Response
    {
        $events = $eventRepository->findAll(); // Ou filtre isPublished = true si besoin
        return $this->render('pages/evenement.html.twig', [
            'events' => $events,
        ]);
    }

    

    #[Route('/histoire', name: 'app_histoire')]
    public function histoire(): Response
    {
        return $this->render('pages/histoire.html.twig');
    }



    #[Route('/test', name: 'app_test')]
public function test(Environment $twig): Response
{
    dd($twig->resolveTemplate('partials/_product_card.html.twig'));
}
    


}

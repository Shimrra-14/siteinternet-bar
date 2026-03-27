<?php

namespace App\Controller;

use App\Entity\Event;
use App\Form\EventForm;
use App\Repository\EventRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/admin/event')]
final class AdminEventController extends AbstractController
{
    #[Route(name: 'app_admin_event_index', methods: ['GET'])]
    public function index(EventRepository $eventRepository): Response
    {
        return $this->render('admin_event/index.html.twig', [
            'events' => $eventRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_admin_event_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $event = new Event();
        $form = $this->createForm(EventForm::class, $event);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('image')->getData();

            if ($imageFile) {
                $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename . '-' . uniqid() . '.' . $imageFile->guessExtension();

                try {
                    $imageFile->move(
                        $this->getParameter('event_images_directory'),
                        $newFilename
                    );
                } catch (FileException $e) {
                    // Gère l'erreur ici si besoin
                }
                $event->setImage($newFilename);
            }

            $entityManager->persist($event);
            $entityManager->flush();

            $this->addFlash('success', 'Évènement ajouté avec succès.');

            return $this->redirectToRoute('app_admin_event_index');
        }

        return $this->render('admin_event/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_event_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Event $event, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $form = $this->createForm(EventForm::class, $event);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('image')->getData();

           if ($imageFile) {
    // Supprimer l'ancienne image si elle existe
    if ($event->getImage()) {
        $oldImagePath = $this->getParameter('event_images_directory') . '/' . $event->getImage();
        if (file_exists($oldImagePath)) {
            unlink($oldImagePath);
        }
    }

    $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
    $safeFilename = $slugger->slug($originalFilename);
    $newFilename = $safeFilename . '-' . uniqid() . '.' . $imageFile->guessExtension();

    try {
        $imageFile->move(
            $this->getParameter('event_images_directory'),
            $newFilename
        );
        
    } catch (FileException $e) {
        // Gérer l'erreur si besoin
    }

    $event->setImage($newFilename);
}

            $entityManager->flush();

            $this->addFlash('success', 'Évènement modifié avec succès.');

            return $this->redirectToRoute('app_admin_event_index');
        }

        return $this->render('admin_event/edit.html.twig', [
            'event' => $event,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'app_admin_event_delete', methods: ['POST'])]
    public function delete(Request $request, Event $event, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $event->getId(), $request->getPayload()->getString('_token'))) {

    // Supprimer le fichier image si présent
    if ($event->getImage()) {
        $imagePath = $this->getParameter('event_images_directory') . '/' . $event->getImage();
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    $entityManager->remove($event);
    $entityManager->flush();

    $this->addFlash('danger', 'Évènement supprimé avec succès.');
}

        return $this->redirectToRoute('app_admin_event_index');
        
    }

    #[Route('/{id}', name: 'app_admin_event_show', methods: ['GET'])]
    public function show(event $event): Response
    {
        return $this->render('admin_event/show.html.twig', [
            'event' => $event,
        ]);
    }
}

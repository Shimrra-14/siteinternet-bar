<?php

namespace App\Controller;

use App\Entity\Image;
use App\Form\ImageForm;
use App\Repository\ImageRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

#[Route('/admin/images', name: 'app_admin_image_')]
class AdminImageController extends AbstractController
{
    #[Route('/', name: 'index', methods: ['GET'])]
    public function list(ImageRepository $imageRepository): Response
    {
        $images = $imageRepository->findAll();

        return $this->render('admin_image/index.html.twig', [
            'images' => $images,
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $image = new Image();
        $form = $this->createForm(ImageForm::class, $image);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $uploadedFile = $form->get('uploadedFile')->getData();

            if ($uploadedFile) {
                $newFilename = uniqid() . '.' . $uploadedFile->guessExtension();

                try {
                    $uploadedFile->move(
                        $this->getParameter('images_directory'),
                        $newFilename
                    );
                    $image->setPath($newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'Erreur lors de l\'upload de l\'image.');
                }
            }

            $em->persist($image);
            $em->flush();

            $this->addFlash('success', 'Image ajoutée avec succès.');

            return $this->redirectToRoute('app_admin_image_index');
        }

        return $this->render('admin_image/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }


    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(Image $image, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(ImageForm::class, $image);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $uploadedFile = $form->get('uploadedFile')->getData();

            if ($uploadedFile) {
                $newFilename = uniqid() . '.' . $uploadedFile->guessExtension();

                try {
                    $uploadedFile->move(
                        $this->getParameter('images_directory'),
                        $newFilename
                    );
                    $image->setPath($newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'Erreur lors de l\'upload de l\'image.');
                }
            }

            $em->flush();

            $this->addFlash('success', 'Image modifiée avec succès.');

            return $this->redirectToRoute('app_admin_image_index');
        }

        return $this->render('admin_image/edit.html.twig', [
            'form' => $form->createView(),
            'image' => $image,
        ]);
    }

    #[Route('/{id}', name: 'delete', methods: ['POST'])]
    public function delete(Request $request, Image $image, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $image->getId(), $request->request->get('_token'))) {
            $em->remove($image);
            $em->flush();

            $this->addFlash('success', 'Image supprimée avec succès.');
        }

        return $this->redirectToRoute('image_list');
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
public function show(Image $image): Response
{
    return $this->render('admin_image/show.html.twig', [
        'image' => $image,
    ]);
}

}

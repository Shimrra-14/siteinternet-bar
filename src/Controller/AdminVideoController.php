<?php

namespace App\Controller;

use App\Entity\Video;
use App\Repository\VideoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use VideoForm;

#[Route('/admin/videos', name: 'app_admin_video_')]
class AdminVideoController extends AbstractController
{
    #[Route('/', name: 'index', methods: ['GET'])]
    public function list(VideoRepository $videoRepository): Response
    {
        return $this->render('admin_video/index.html.twig', [
            'videos' => $videoRepository->findAll(),
        ]);
    }

        #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
        public function new(Request $request, EntityManagerInterface $em): Response
        {
            $video = new Video();
            $form = $this->createForm(VideoForm::class, $video);

            $form->handleRequest($request);
            if ($form->isSubmitted() && $form->isValid()) {
                $videoFile = $form->get('videoFile')->getData();
                $thumbnail = $form->get('videoThumbnail')->getData();

                if ($videoFile) {
                    $filename = uniqid() . '.' . $videoFile->guessExtension();

                    try {
                        $videoFile->move(
                            $this->getParameter('videos_directory'),
                            $filename
                        );
                        $video->setVideoFile($filename);
                    } catch (FileException $e) {
                        $this->addFlash('error', 'Erreur lors de l\'upload de la vidéo.');
                    }
                }

                if ($thumbnail) {
                    $thumbFilename = uniqid() . '.' . $thumbnail->guessExtension();

                    try {
                        $thumbnail->move(
                            $this->getParameter('thumbnails_directory'),
                            $thumbFilename
                        );
                        $video->setVideoThumbnail($thumbFilename);
                    } catch (FileException $e) {
                        $this->addFlash('error', 'Erreur lors de l\'upload de la miniature.');
                    }
                }

                $em->persist($video);
                $em->flush();

                $this->addFlash('success', 'Vidéo ajoutée avec succès.');

                return $this->redirectToRoute('app_admin_video_index');
            }

            return $this->render('admin_video/new.html.twig', [
                'form' => $form->createView(),
            ]);
        }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(Video $video, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(VideoForm::class, $video);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $videoFile = $form->get('videoFile')->getData();
            $thumbnail = $form->get('videoThumbnail')->getData();

            if ($videoFile) {
                $filename = uniqid() . '.' . $videoFile->guessExtension();

                try {
                    $videoFile->move(
                        $this->getParameter('videos_directory'),
                        $filename
                    );
                    $video->setVideoFile($filename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'Erreur lors de l\'upload de la vidéo.');
                }
            }

            if ($thumbnail) {
                $thumbFilename = uniqid() . '.' . $thumbnail->guessExtension();

                try {
                    $thumbnail->move(
                        $this->getParameter('thumbnails_directory'),
                        $thumbFilename
                    );
                    $video->setVideoThumbnail($thumbFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'Erreur lors de l\'upload de la miniature.');
                }
            }

            $em->flush();

            $this->addFlash('success', 'Vidéo modifiée avec succès.');

            return $this->redirectToRoute('app_admin_video_index');
        }

        return $this->render('admin_video/edit.html.twig', [
            'form' => $form->createView(),
            'video' => $video,
        ]);
    }

    #[Route('/{id}', name: 'delete', methods: ['POST'])]
    public function delete(Request $request, Video $video, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $video->getId(), $request->request->get('_token'))) {
            $em->remove($video);
            $em->flush();

            $this->addFlash('success', 'Vidéo supprimée avec succès.');
        }

        return $this->redirectToRoute('app_admin_video_index');
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(Video $video): Response
    {
        return $this->render('admin_video/show.html.twig', [
            'video' => $video,
        ]);
    }
}

<?php

namespace App\Controller;

use App\Entity\Listecourses;
use App\Form\ListecoursesType;
use App\Repository\ListecoursesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/listecourses')]
final class ListecoursesController extends AbstractController
{
    #[Route(name: 'app_listecourses_index', methods: ['GET'])]
    public function index(ListecoursesRepository $listecoursesRepository): Response
    {
        return $this->render('listecourses/index.html.twig', [
            'listecourses' => $listecoursesRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_listecourses_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $listecourse = new Listecourses();
        $form = $this->createForm(ListecoursesType::class, $listecourse);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($listecourse);
            $entityManager->flush();

            return $this->redirectToRoute('app_listecourses_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('listecourses/new.html.twig', [
            'listecourse' => $listecourse,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_listecourses_show', methods: ['GET'])]
    public function show(Listecourses $listecourse): Response
    {
        return $this->render('listecourses/show.html.twig', [
            'listecourse' => $listecourse,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_listecourses_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Listecourses $listecourse, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ListecoursesType::class, $listecourse);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_listecourses_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('listecourses/edit.html.twig', [
            'listecourse' => $listecourse,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_listecourses_delete', methods: ['POST'])]
    public function delete(Request $request, Listecourses $listecourse, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$listecourse->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($listecourse);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_listecourses_index', [], Response::HTTP_SEE_OTHER);
    }
}

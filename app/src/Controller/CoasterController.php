<?php

namespace App\Controller;

use App\Entity\Coaster;
use App\Form\CoasterType;
use App\Repository\CategoryRepository;
use App\Repository\CoasterRepository;
use App\Repository\ParkRepository;
use App\Security\Voter\CoasterVoter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class CoasterController extends AbstractController
{
    #[Route('/coaster/add')]
    #[IsGranted('ROLE_USER')]
    public function add(EntityManagerInterface $em, Request $request): Response
    {
        $entity = new Coaster;
        // L'utilisateur connecté devient l'auteur de la fiche
        $entity->setAuthor($this->getUser());

        // CoasterType::class => 'App\Form\CoasterType'
        $form = $this->createForm(CoasterType::class, $entity);
        // Récupère les valeurs (POST) envoyées depuis le formulaire
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($entity);
            $em->flush();

            return $this->redirectToRoute('app_coaster_index');
        }

        return $this->render('coaster/add.html.twig', [
            'coasterForm' => $form,
        ]);
    }

    #[Route('coaster/')]
    // Injection de dépendance
    public function index(
        CoasterRepository $coasterRepository,
        ParkRepository $parkRepository,
        CategoryRepository $categoryRepository,
        Request $request,
    ): Response {
        // Données GET du formulaire de filtre
        $parkId = (string) $request->query->get('park', '');
        $categoryId = (string) $request->query->get('category', '');

        $count = 20; // Nombre d'éléments par page
        $page = max($request->query->getInt('p', 1), 1);

        $coasters = $coasterRepository->findFiltered($parkId, $categoryId, $count, $page);
        $pageCount = max(ceil($coasters->count() / $count), 1);

        return $this->render('coaster/index.html.twig', [
            'coasters' => $coasters,
            'parks' => $parkRepository->findBy([], ['name' => 'ASC']),
            'categories' => $categoryRepository->findBy([], ['name' => 'ASC']),
            'pageCount' => $pageCount,
        ]);
    }

    #[Route('coaster/{id}', requirements: ['id' => '\d+'])]
    public function show(Coaster $entity): Response
    {
        // Un coaster non publié n'est visible que par son auteur ou un admin
        $this->denyAccessUnlessGranted(CoasterVoter::VIEW, $entity);

        return $this->render('coaster/show.html.twig', [
            'coaster' => $entity,
        ]);
    }

    #[Route('coaster/{id}/edit')]
    // Param converter
    public function edit(Coaster $entity, EntityManagerInterface $em, Request $request): Response
    {
        // Seul l'auteur ou un administrateur peut modifier la fiche
        $this->denyAccessUnlessGranted(CoasterVoter::EDIT, $entity);

        $form = $this->createForm(CoasterType::class, $entity);
        // Récupère les valeurs (POST) envoyées depuis le formulaire
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            return $this->redirectToRoute('app_coaster_index');
        }

        return $this->render('coaster/edit.html.twig', [
            'coasterForm' => $form,
            'coaster' => $entity,
        ]);
    }

    #[Route('coaster/{id}/delete', methods: ['POST'])]
    public function delete(Coaster $entity, EntityManagerInterface $em, Request $request): Response
    {
        $this->denyAccessUnlessGranted(CoasterVoter::EDIT, $entity);

        if ($this->isCsrfTokenValid('delete'.$entity->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($entity);
            $em->flush();
        }

        return $this->redirectToRoute('app_coaster_index');
    }
}

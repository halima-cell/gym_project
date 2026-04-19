<?php

namespace App\Controller;

use App\Entity\Membre;
use App\Form\MembreType;
use App\Repository\MembreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/membre')]
class MembreController extends AbstractController
{
    #[Route('/', name: 'membre_index', methods: ['GET'])]
    public function index(MembreRepository $membreRepository): Response
    {
        return $this->render('membre/index.html.twig', [
            'membres' => $membreRepository->findAllWithRelations(),
        ]);
    }

    #[Route('/new', name: 'membre_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $membre = new Membre();
        $form   = $this->createForm(MembreType::class, $membre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Lier l'abonnement au membre
            if ($membre->getAbonnement()) {
                $membre->getAbonnement()->setMembre($membre);
            }
            $em->persist($membre);
            $em->flush();

            $this->addFlash('success', 'Le membre <strong>' . htmlspecialchars($membre->getNomComplet()) . '</strong> a été ajouté avec succès.');
            return $this->redirectToRoute('membre_index');
        }

        return $this->render('membre/new.html.twig', [
            'membre' => $membre,
            'form'   => $form,
        ]);
    }

    #[Route('/{id}', name: 'membre_show', methods: ['GET'])]
    public function show(Membre $membre): Response
    {
        return $this->render('membre/show.html.twig', [
            'membre' => $membre,
        ]);
    }

    #[Route('/{id}/edit', name: 'membre_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Membre $membre, EntityManagerInterface $em): Response
    {
        $ancienAbonnement = $membre->getAbonnement();

        $form = $this->createForm(MembreType::class, $membre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $nouvelAbonnement = $membre->getAbonnement();

            // Libérer l'ancien abonnement s'il a changé
            if ($ancienAbonnement && $ancienAbonnement !== $nouvelAbonnement) {
                $ancienAbonnement->setMembre(null);
            }

            // Lier le nouvel abonnement
            if ($nouvelAbonnement) {
                $nouvelAbonnement->setMembre($membre);
            }

            $em->flush();

            $this->addFlash('success', 'Le membre <strong>' . htmlspecialchars($membre->getNomComplet()) . '</strong> a été modifié avec succès.');
            return $this->redirectToRoute('membre_index');
        }

        return $this->render('membre/edit.html.twig', [
            'membre' => $membre,
            'form'   => $form,
        ]);
    }

    #[Route('/{id}/delete', name: 'membre_delete', methods: ['POST'])]
    public function delete(Request $request, Membre $membre, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $membre->getId(), $request->request->get('_token'))) {
            $em->remove($membre);
            $em->flush();
            $this->addFlash('success', 'Le membre a été supprimé avec succès.');
        } else {
            $this->addFlash('danger', 'Token CSRF invalide.');
        }

        return $this->redirectToRoute('membre_index');
    }
}

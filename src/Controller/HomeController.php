<?php

namespace App\Controller;

use App\Repository\AbonnementRepository;
use App\Repository\CoachRepository;
use App\Repository\MembreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        MembreRepository $membreRepo,
        AbonnementRepository $abonnementRepo,
        CoachRepository $coachRepo
    ): Response {
        $totalMembres      = count($membreRepo->findAll());
        $totalAbonnements  = count($abonnementRepo->findAll());
        $totalCoachs       = count($coachRepo->findAll());
        $abonnementsActifs = count($abonnementRepo->findActifs());

        return $this->render('home/index.html.twig', [
            'totalMembres'      => $totalMembres,
            'totalAbonnements'  => $totalAbonnements,
            'totalCoachs'       => $totalCoachs,
            'abonnementsActifs' => $abonnementsActifs,
            'derniersMembres'   => $membreRepo->findBy([], ['id' => 'DESC'], 5),
        ]);
    }
}

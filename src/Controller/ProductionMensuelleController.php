<?php

namespace App\Controller;

use App\Entity\Projet;
use App\Entity\ProductionMensuelle;
use App\Form\ProductionMensuelleType;
use App\Service\PhaseAccessChecker;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/projet/{id}/production')]
#[IsGranted('ROLE_INGENIEUR')]
final class ProductionMensuelleController extends AbstractController
{
    #[Route(name: 'app_production_mensuelle_index', methods: ['GET', 'POST'])]
    public function index(
        Request $request,
        Projet $projet,
        EntityManagerInterface $entityManager,
        PhaseAccessChecker $phaseAccessChecker
    ): Response {
        $access = $phaseAccessChecker->check($projet, 'PRODUCTION');
        if (!$access['unlocked']) {
            $this->addFlash('error', $access['message']);

            return $this->redirectToRoute('app_projet_show', ['id' => $projet->getId()]);
        }

        $production = new ProductionMensuelle();
        $form = $this->createForm(ProductionMensuelleType::class, $production);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $projet->addProductionsMensuelle($production);

            $entityManager->persist($production);
            $entityManager->flush();

            $this->addFlash('success', 'Production du mois enregistrée.');

            return $this->redirectToRoute('app_production_mensuelle_index', ['id' => $projet->getId()], Response::HTTP_SEE_OTHER);
        }

        // Historique trié par mois croissant, pour la courbe.
        $historique = $projet->getProductionsMensuelles()->toArray();
        usort($historique, fn (ProductionMensuelle $a, ProductionMensuelle $b) => $a->getMois() <=> $b->getMois());

        $chartLabels = array_map(fn (ProductionMensuelle $p) => $p->getMois()->format('m/Y'), $historique);
        $chartData = array_map(fn (ProductionMensuelle $p) => $p->getNombreClientsF0(), $historique);

        return $this->render('production_mensuelle/index.html.twig', [
            'projet' => $projet,
            'form' => $form,
            'chartLabels' => $chartLabels,
            'chartData' => $chartData,
        ]);
    }
}

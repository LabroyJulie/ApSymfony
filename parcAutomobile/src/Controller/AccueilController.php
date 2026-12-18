<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Vehicule;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Form\AjoutVehiculeType;


final class AccueilController extends AbstractController
{
    #[Route('/accueil', name: 'app_accueil')]
    public function accueil(): Response
    {
        return $this->render('accueil/accueil.html.twig', [
            'controller_name' => 'AccueilController',
        ]);
    }

    #[Route('/ajout_vehicule', name: 'app_ajoutVehicule')]     
    public function ajout_Vehicule(Request $request,EntityManagerInterface $em): Response
    {
        $vehicule = new Vehicule();
        $form = $this->createForm(AjoutVehiculeType::class, $vehicule);
        if($request->isMethod('POST')){
            $form->handleRequest($request);
            if ($form->isSubmitted()&&$form->isValid()){
                $em->persist($vehicule);
                $em->flush();
                $this->addFlash('notice','Vehicule ajouté');
                return $this->redirectToRoute('app_ajoutVehicule');
            }}
        
        return $this->render('vehicule/ajout_vehicule.html.twig', [
            'form' => $form->createView()
           ]);
    }
}

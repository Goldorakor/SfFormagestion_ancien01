<?php

namespace App\Controller;

use App\Entity\Societe;
use App\Form\SocieteType;
use App\Repository\SocieteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class SocieteController extends AbstractController
{
    #[Route('/societe', name: 'app_societe')]
    public function index(SocieteRepository $societeRepository): Response
    {
        // méthode choisie qui ne permet pas de trier la liste des sociétés
        // $societes = $societeRepository->findAll();

        $societes = $societeRepository->findBy([], ["raisonSociale"=>"ASC"]);
        // SELECT * FROM societe ORDER BY raisonSociale


        // un exemple si on voulait affiner le tri plus finement
        // $societes = $societeRepository->findBy(["villeSiege"=>"Strasbourg"], ["raisonSociale"=>"ASC"]);
        // SELECT * FROM societe WHERE ville = 'Strasbourg' ORDER BY raisonSociale

        return $this->render('societe/index.html.twig', [
            'societes' => $societes,
        ]);
    }



    #[Route('/societe/new', name: 'new_societe')] // 'new_societe' est un nom cohérent qui décrit bien la fonction
    #[Route('/societe/{id}/edit', name: 'edit_societe')] // 'edit_societe' est un nom cohérent qui décrit bien la fonction attendue
    public function new_edit(Societe $societe = null, Request $request, EntityManagerInterface $entityManager): Response // pour ajouter un societe à notre BDD
    {
        // 1. si pas de societe, on crée un nouveau societe (un objet societe est bien créé ici) - s'il existe déjà, pas besoin de le créer
        if(!$societe) {
            $societe = new Societe();
        }

        // 2. on crée le formulaire à partir de SocieteType (on veut ce modèle là bien entendu)
        $form = $this->createForm(SocieteType::class, $societe); // c'est bien la méthode createForm() qui permet de créer le formulaire

        // 4. le traitement s'effectue ici ! si le formulaire soumis est correct, on fera l'insertion en BDD
        $form->handleRequest($request);


        // bloc qui concerne la soumission
        if ($form->isSubmitted() && $form->isValid()) {
            
            $societe = $form->getData(); // on récupère les données du formulaire dans notre objet societe
            
            $entityManager->persist($societe); // équivaut à la méthode prepare() en PDO

            $entityManager->flush(); // équivaut à la méthode execute() en PDOStatement

            // redirection vers la liste des societes (si formulaire soumis et formulaire valide)
            return $this->redirectToRoute('app_societe');
        }
        // fin du bloc
        

        // 3. on affiche le formulaire créé dans la page dédiée à cet affichage -> {{ form(formAddSociete) }} --> affichage par défaut 
        return $this->render('societe/new.html.twig', [ // 'societe/new.html.twig' -> vue dédiée à l'affichage du formulaire : on crée un nouveau fichier dans le dossier societe
            // 'form' => $form,  on fait passer une variable form qui prend la valeur $form
            // on change le nom pour éviter toute ambiguité 'form' -> 'formAddSociete' comme expliqué dans new.html.twig
            'formAddSociete' => $form,
            'edit' => $societe->getId() // comportement booléen
        ]);
    }

    

    #[Route('/societe/{id}/delete', name: 'delete_societe')]
    public function delete(Societe $societe, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($societe); // on enlève la societe ciblée de la collection des societes
        $entityManager->flush(); // on effectue la requête SQL : DELETE FROM

        return $this->redirectToRoute('app_societe'); // après une suppression, on redirige vers la liste des societes
    }


    
    #[Route('/societe/{id}', name: 'show_societe')]
    public function show(Societe $societe): Response
    {
        return $this->render('societe/show.html.twig', [
            'societe' => $societe,
        ]);
    }
}


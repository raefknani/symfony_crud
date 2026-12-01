<?php

namespace App\Controller;

use App\Entity\Candidature;
use App\Entity\Job;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CandidatureController extends AbstractController
{
    #[Route('/candidature', name: 'app_candidature')]
    public function index(Request $request, EntityManagerInterface $entity): Response
    {
         {
        $listcandidature = $entity->getRepository(Candidature::class)->findAll();
        return $this->render('candidature/index.html.twig', [
            'listcandidatures' => $listcandidature
        ]);
    }
    }
    #[Route('/candidature/detail/{id}', name: 'detail_candidature')]
    public function detailCandidature(EntityManagerInterface $em, int $id): Response
    {
        $cand = $em->getRepository(Candidature::class)->find($id);
        if (!$cand) {
            throw $this->createNotFoundException('Candidature non trouvée');
        }

        return $this->render('candidature/detail.html.twig', [
            'candidature' => $cand
        ]);
    }
    
    #[Route('/job/create', name: 'add_job_form')]
    public function createjob(): Response
    {
        return $this->render('job/addjob.html.twig');
    }

    #[Route('/candidature/add', name: 'add_candidature_form')]
    //creation de formulaire de candidature
    public function createCandidature(Request $request, EntityManagerInterface $em): Response
    {
     $cand = new Candidature();
        $formbuilder = $this->createFormBuilder($cand);
        $formbuilder->add('candidat', TextType::class,['label' => 'Nom du candidat: '])
            ->add('contenu', TextType::class)
            ->add('date', DateType::class)
            ->add('job', EntityType::class,[
                'class' => Job::class,
                'choice_label' => 'description'
            ])
            ->add('valider', SubmitType::class);
            

        $form = $formbuilder->getForm();
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($cand);
            $em->flush();

            $this->addFlash('success', 'Candidature ajoutée avec succès');

            return $this->redirectToRoute('app_candidature');
        }
        return $this->render('candidature/add.html.twig', [
            'form' => $form->createView()
        ]);
    }
    
    #[Route('/candidature/edit/{id}', name: 'edit_candidature_form')]
    public function editCandidature(Request $request, EntityManagerInterface $em, int $id): Response
    {
        $cand = $em->getRepository(Candidature::class)->find($id);
        if (!$cand) {
            throw $this->createNotFoundException('Candidature non trouvée');
        }

        $formbuilder = $this->createFormBuilder($cand);
        $formbuilder->add('candidat', TextType::class,['label' => 'Nom du candidat: '])
            ->add('contenu', TextType::class)
            ->add('date', DateType::class)
            ->add('job', EntityType::class,[
                'class' => Job::class,
                'choice_label' => 'description'
            ])
            ->add('valider', SubmitType::class);

        $form = $formbuilder->getForm();
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Candidature modifiée avec succès');

            return $this->redirectToRoute('app_candidature');
        }
        return $this->render('candidature/edit.html.twig', [
            'form' => $form->createView()
        ]);
    }
    #[Route('/candidature/delete/{id}', name: 'delete_candidature')]
    public function deleteCandidature(EntityManagerInterface $em, int $id): Response
    {
        $cand = $em->getRepository(Candidature::class)->find($id);
        if (!$cand) {
            throw $this->createNotFoundException('Candidature non trouvée');
        }

        $em->remove($cand);
        $em->flush();

        $this->addFlash('success', 'Candidature supprimée avec succès');

        return $this->redirectToRoute('app_candidature');
    }
}
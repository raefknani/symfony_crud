<?php

namespace App\Controller;

use App\Entity\Candidature;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Job;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Image;
use Dom\Text;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

final class JobController extends AbstractController

{
    #[Route("/job",name:'job_index')]
    public function index(EntityManagerInterface $entity): Response
    {
        $listjobs = $entity->getRepository(Job::class)->findAll();
        return $this->render('job/index.html.twig', ["jobs" => $listjobs]);
    }
    
#[Route('/job/create-demo', name: 'app_job')]
  public function demo( EntityManagerInterface $em): Response
{
$job=new Job();

$job->setType('CDI');
$job->setCompany('Polytechnique');
$job->setDescription('Ingenieur Gl');
$job->setExpiresAt(new \DateTimeImmutable('+45days'));
$job->setEmail('contact@gmail.com');
//creation de l'image
$img=new Image();
$img->setUrl('https://img.magnific.com/vecteurs-premium/rechercher-emploi-trouver-emploi-vacant-aller-carriere-gens-recherchent-poste-vacant-rechercher-nouveau-travail-internet_352905-871.jpg?semt=ais_hybrid&w=740&q=80');
$img->setAlt('job de reve');
//association de l'image au job
$job->setImage($img);
$em->persist($job);

$condidature1 = new  Candidature();
$condidature1->setCandidat('John Doe');
$condidature1->setContenu('Je suis intéressé par ce poste');
$condidature1->setDate(new \DateTime('now'));
$condidature1->setJob($job);
$em->persist($condidature1); 

$condidature2 = new  Candidature();
$condidature2->setCandidat('Raef Knani');
$condidature2->setContenu('Je suis intéressé par ce poste');
$condidature2->setDate(new \DateTime('now'));
$condidature2->setJob($job);
$em->persist($condidature2);
$em->flush();
$job->getId();
return $this->render('job/createjob.html.twig', ["id" => $job->getId()] );


}
   #[Route('/job/{id}', name: 'job_detail')]
    public function show( int $id,EntityManagerInterface $em): Response
    {
        $job = $em->getRepository(Job::class)->find($id);
        $listcandidatures = $em->getRepository(Candidature::class)->findBy(['relation' => $job]);


        return $this->render('job/show.html.twig', [
            'job' => $job,
            'candidatures' => $listcandidatures
        ]);
    }
    
}
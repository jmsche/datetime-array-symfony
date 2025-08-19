<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\MyEntity;
use App\Repository\MyEntityRepository;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MainController extends AbstractController
{
    #[Route('/')]
    public function create(
        EntityManagerInterface $em,
        MyEntityRepository $myEntityRepository,
    ): Response
    {
        $entity = new MyEntity()
            ->setSingleDate(new DateTimeImmutable())
            ->setMultiDates([
                new DateTimeImmutable("last monday"),
                new DateTimeImmutable("last friday"),
            ]);
        $em->persist($entity);
        $em->flush();

        return $this->json($entity);
    }

    #[Route('/{id<\d+>}')]
    public function get(
        int $id,
        MyEntityRepository $myEntityRepository,
    ): Response
    {
        $entity = $myEntityRepository->find($id);

        return $this->json($entity);
    }
}

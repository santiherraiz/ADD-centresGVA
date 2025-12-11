<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Centre;
use App\Entity\Cicle;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\SerializerInterface;

class CicleController extends AbstractController
{
    public function cicles(SerializerInterface $serializer): Response
    {
        $cicles = $this->getDoctrine()
            ->getRepository(Cicle::class)
            ->findAll();

        $cicles = $serializer->serialize(
            $cicles , 'json', ['groups' => ['cicle_centre', 'provincia', 'regim']]
        );

        return new Response($cicles);
    }

    public function cicle(Request $request, SerializerInterface $serializer): Response
    {
        $id = $request->get('id');

        $cicle = $this->getDoctrine()
            ->getRepository(Cicle::class)
            ->findOneBy(['id' => $id]);


        $cicleJson = $serializer->serialize($cicle, 'json', ['groups' => ['cicle_centre', 'provincia', 'regim']]);

        return new Response($cicleJson);
    }

    public function newCicle(SerializerInterface $serializer): Response {
        $cicle = new Cicle();

        $cicle->setNom('Cicle Nou');
        $cicle->setCodi('1234');

    /*   MAÑANA LO VEMOS

            $centre = $this->getDoctrine()
            ->getRepository(Centre::class)
            ->findOneBy(['id' => 1]); */

        $entityManager = $this->getDoctrine()->getManager();
        $entityManager->persist($cicle);
        $entityManager->flush();

        $cicle = $serializer->serialize(
            $cicle, 'json', ['groups' => ['cicle_centre', 'provincia', 'regim']]
        );

        return new Response($cicle);
    }

    public function updateCicle(Request $request, SerializerInterface $serializer): Response {
        $id = $request->get('id');

        $cicle = $this->getDoctrine()
            ->getRepository(Cicle::class)
            ->findOneBy(['id' => $id]);

        if (!empty($cicle)) {
            $cicle->setNom('Desarrollo de Aplicaciones Multiplataforma');

            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($cicle);
            $entityManager->flush();

            $cicle = $serializer->serialize(
                $cicle, 'json', ['groups' => ['cicle_centre', 'provincia', 'regim']]
            );

            return new Response($cicle);
        }

        return new Response('No existeix el cicle', Response::HTTP_NOT_FOUND);
    }

    public function deleteCicle(Request $request, SerializerInterface $serializer): Response {
        $id = $request->get('id');

        $cicle = $this->getDoctrine()
            ->getRepository(Cicle::class)
            ->findOneBy(['id' => $id]);

        if (!empty($cicle)) {
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->remove($cicle);
            $entityManager->flush();

            return new Response('Cicle eliminat', Response::HTTP_OK);
        }

        return new Response('No existeix el cicle', Response::HTTP_NOT_FOUND);
    }

}

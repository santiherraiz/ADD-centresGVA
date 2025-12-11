<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Regim;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\SerializerInterface;

class RegimController extends AbstractController
{
    public function regims(SerializerInterface $serializer): Response
    {
        $regims = $this->getDoctrine()
            ->getRepository(Regim::class)
            ->findAll();

        $regims = $serializer->serialize(
            $regims, 'json', ['groups' => ['cicle_centre', 'provincia', 'regim']]
        );

        return new Response($regims);
    }

    public function regim(Request $request, SerializerInterface $serializer): Response
    {
        $id = $request->get('id');

        $regim = $this->getDoctrine()
            ->getRepository(Regim::class)
            ->findOneBy(['id' => $id]);

        $regimJson = $serializer->serialize(
            $regim, 'json', ['groups' => ['cicle_centre', 'provincia', 'regim']]
        );

        return new Response($regimJson);
    }


    public function newRegim(SerializerInterface $serializer): Response
    {
        $regim = new Regim();

        $regim->setNom('Regim Nou');

        $entityManager = $this->getDoctrine()->getManager();
        $entityManager->persist($regim);
        $entityManager->flush();

        $regim = $serializer->serialize(
            $regim, 'json', ['groups' => ['cicle_centre', 'provincia', 'regim']]
        );

        return new Response($regim);
    }

    public function updateRegim(Request $request, SerializerInterface $serializer): Response
    {
        $id = $request->get('id');

        $regim = $this->getDoctrine()
            ->getRepository(Regim::class)
            ->findOneBy(['id' => $id]);

        if (!empty($regim)) {
            $regim->setNom('Regim Actualitzat');

            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($regim);
            $entityManager->flush();

            $regim = $serializer->serialize(
                $regim, 'json', ['groups' => ['cicle_centre', 'provincia', 'regim']]
            );

            return new Response($regim);
        }

        return new Response('No existeix el règim', Response::HTTP_NOT_FOUND);
    }

    public function deleteRegim(Request $request, SerializerInterface $serializer): Response
    {
        $id = $request->get('id');

        $regim = $this->getDoctrine()
            ->getRepository(Regim::class)
            ->findOneBy(['id' => $id]);

        if (!empty($regim)) {
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->remove($regim);
            $entityManager->flush();

            return new Response('Règim eliminat', Response::HTTP_OK);
        }

        return new Response('No existeix el règim', Response::HTTP_NOT_FOUND);
    }
}
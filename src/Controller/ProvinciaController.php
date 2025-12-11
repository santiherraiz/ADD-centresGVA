<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Provincia;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\SerializerInterface;

class ProvinciaController extends AbstractController
{
    public function provincias(SerializerInterface $serializer): Response
    {
        $provincias = $this->getDoctrine()
            ->getRepository(Provincia::class)
            ->findAll();

        $provincias = $serializer->serialize(
            $provincias, 'json', ['groups' => ['provincia']]
        );

        return new Response(
            $provincias
         //   Response::HTTP_OK, ['content-type' => 'application/json']
        );
    }

    public function provincia(string $id, SerializerInterface $serializer): Response
    {
        $provincia = $this->getDoctrine()
            ->getRepository(Provincia::class)
            ->findOneBy(['id' => $id]);

        return new Response($serializer->serialize($provincia, 'json', ['groups' => ['provincia']]));
    }

    public function newProvincia(SerializerInterface $serializer): Response
    {
        $provincia = new Provincia();
        $provincia->setNom('Barcelona');

        $entityManager = $this->getDoctrine()->getManager();
        $entityManager->persist($provincia);
        $entityManager->flush();

        return new Response($serializer->serialize($provincia, 'json', ['groups' => ['provincia']]));
    }

    public function updateProvincia(Request $request, SerializerInterface $serializer): Response {
        $id = $request->get('id');

        $provincia = $this->getDoctrine()
            ->getRepository(Provincia::class)
            ->findOneBy(['id' => $id]);

        if (!empty($provincia)) {
            $provincia->setNom('Tarragona');

            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($provincia);
            $entityManager->flush();

            $provincia = $serializer->serialize($provincia, 'json', ['groups' => ['provincia']]);

            return new Response($provincia);
        }
        return new Response('No existeix la provincia', Response::HTTP_NOT_FOUND);
    }

    public function deleteProvincia(Request $request, SerializerInterface $serializer): Response{
        $id = $request->get('id');

        $provincia = $this->getDoctrine()
            ->getRepository(Provincia::class)
            ->findOneBy(['id' => $id]);

        if (!empty($provincia)) {
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->remove($provincia);
            $entityManager->flush();

            return new Response('Provincia eliminada', Response::HTTP_OK);
        }
        return new Response('No existeix la provincia', Response::HTTP_NOT_FOUND);
    }
}

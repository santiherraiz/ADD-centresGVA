<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Centre;
use App\Entity\Cicle;
use App\Entity\Provincia;
use App\Entity\Regim;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\SerializerInterface;


class CentreController extends AbstractController
{
    public function centres(SerializerInterface $serializer): Response
    {
        $centres = $this->getDoctrine()
            ->getRepository(Centre::class)
            ->findAll();

        $centres = $serializer->serialize(
            $centres,
            'json',
            ['groups' => ['centre', 'provincia', 'regim', 'cicle']]
        );

//        foreach ($centres as $centre) {
//            dump($centre->getId(), $centre->getCentre(), $centre->getCodi());
//            dump($centre->getProvincia()->getNom(), $centre->getRegim()->getNom());
//            foreach($centre->getCicle() as $cicle) {
//                dump($cicle->getNom(), $cicle->getCodi());
//            }
//        }
//        die;

        return new Response($centres);
    }

    public function centre(Request $request, SerializerInterface $serializer): Response
    {
        $id = $request->get('id');

        $centre = $this->getDoctrine()
            ->getRepository(Centre::class)
            ->findOneBy(['id' => $id]);

        dump($centre->getCentre(), $centre->getCodi());
        dump($centre->getProvincia()->getNom(), $centre->getRegim()->getNom());
        foreach($centre->getCicle() as $cicle) {
            dump($cicle->getNom(), $cicle->getCodi());
        }

        $centre = $serializer->serialize(
            $centre, 'json', ['groups' => ['centre', 'provincia', 'regim', 'cicle']]
        );

        return new Response($centre);
    }

    public function newCentre(SerializerInterface $serializer): Response {
        $centre = new Centre();

        $centre->setCentre('Centre Nou');
        $centre->setCodi('1234');
        $centre->setDireccio('Carrer Nou, 1');
        $centre->setLocalitat('Localitat Nova');
        $centre->setTelefon('987654321');

        $provincia = $this->getDoctrine()
            ->getRepository(Provincia::class)
            ->findOneBy(['id' => 1]);
        $centre->setProvincia($provincia);

        $regim = $this->getDoctrine()
            ->getRepository(Regim::class)
            ->findOneBy(['id' => 1]);
        $centre->setRegim($regim);

        $entityManager = $this->getDoctrine()->getManager();
        $entityManager->persist($centre);
        $entityManager->flush();

        $centre = $serializer->serialize(
            $centre, 'json', ['groups' => ['centre', 'provincia', 'regim', 'cicle']]
        );

        return new Response($centre);
    }

    public function updateCentre(Request $request, SerializerInterface $serializer): Response {
        $id = $request->get('id');

        $centre = $this->getDoctrine()
            ->getRepository(Centre::class)
            ->findOneBy(['id' => $id]);

        if (!empty($centre)) {
            $centre->setDireccio('Carrer Nou, 2');

            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($centre);
            $entityManager->flush();

            $centre = $serializer->serialize(
                $centre, 'json', ['groups' => ['centre', 'provincia', 'regim', 'cicle']]
            );

            return new Response($centre);
        }

        return new Response('No existeix el centre', Response::HTTP_NOT_FOUND);
    }

    public function deleteCentre(Request $request, SerializerInterface $serializer): Response {
        $id = $request->get('id');

        $centre = $this->getDoctrine()
            ->getRepository(Centre::class)
            ->findOneBy(['id' => $id]);

        if (!empty($centre)) {
            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->remove($centre);
            $entityManager->flush();

            return new Response('Centre eliminat', Response::HTTP_OK);
        }
        return new Response('No existeix el centre', Response::HTTP_NOT_FOUND);
    }


    public function addCicleCentre(Request $request,SerializerInterface $serializer): Response
    {
        $centreId = $request->get('centre_id');
        $cicleId = $request->get('cicle_id');

        $centre = $this->getDoctrine()
            ->getRepository(Centre::class)
            ->findOneBy(['id' => $centreId]);

        $cicle = $this->getDoctrine()
            ->getRepository(Cicle::class)
            ->findOneBy(['id' => $cicleId]);

        if (!empty($centre) && !empty($cicle)) {
            $centre->addCicle($cicle);

            $entityManager = $this->getDoctrine()->getManager();
            $entityManager->persist($centre);
            $entityManager->flush();

            $centre = $serializer->serialize($centre, 'json',
                ['groups' => ['centre', 'provincia', 'regim', 'cicle']]
            );

            return new Response($centre);
        }
        return new Response('No existeix el centre o el cicle', Response::HTTP_NOT_FOUND);
    }

    public function centresProvincia(Request $request, SerializerInterface $serializer): Response {
        $centre = $this->getDoctrine()
            ->getRepository(Centre::class)
            ->findCentreByProvincia('Prov. de València');

//        $centres = json_encode($centres);

        $centres = $serializer->serialize($centre, 'json');

        return new Response($centres);
    }

//    public function centre2(Request $request) {
//        $id = $request->get('id');
//
//        $centre = $this->getDoctrine()
//            ->getRepository(Centre::class)
//            ->findBy(['id' => $id, ]);
//
//        dump($centre->getCentre(), $centre->getCodi());
//        dump($centre->getProvincia()->getNom(), $centre->getRegim()->getNom());
//        foreach($centre->getCicle() as $cicle) {
//            dump($cicle->getNom(), $cicle->getCodi());
//        }
//        die;
//
//        return new Response();
//    }
}

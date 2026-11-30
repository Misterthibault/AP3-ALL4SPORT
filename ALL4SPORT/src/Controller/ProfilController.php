<?php

namespace App\Controller;

use App\Entity\Client;
use App\Form\ProfilType;
use App\Repository\CommandeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class ProfilController extends AbstractController
{
    #[Route('/profil', name: 'app_profil')]
    public function index(CommandeRepository $commandeRepository): Response
    {
        $client = $this->getUser();
        if (!$client instanceof Client) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('profil/index.html.twig', [
            'commandes' => $commandeRepository->findBy(
                ['client' => $client],
                ['date_commande' => 'DESC'],
            ),
        ]);
    }

    #[Route('/profil/modifier', name: 'app_profil_modifier', methods: ['GET', 'POST'])]
    public function modifier(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher,
    ): Response {
        $client = $this->getUser();
        if (!$client instanceof Client) {
            throw $this->createAccessDeniedException();
        }

        $form = $this->createForm(ProfilType::class, $client);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $currentPassword = $form->get('currentPassword')->getData();
            $newPassword = $form->get('newPassword')->getData();

            if ($newPassword !== null && $newPassword !== '') {
                if (!$passwordHasher->isPasswordValid($client, $currentPassword ?? '')) {
                    $form->get('currentPassword')->addError(new FormError('Le mot de passe actuel est incorrect.'));
                } else {
                    $client->setPassword($passwordHasher->hashPassword($client, $newPassword));
                }
            } elseif ($currentPassword !== null && $currentPassword !== '') {
                $form->get('newPassword')->addError(new FormError('Saisissez un nouveau mot de passe.'));
            }

            if ($form->isValid()) {
                $entityManager->flush();
                $this->addFlash('success', 'Vos informations ont été mises à jour.');

                return $this->redirectToRoute('app_profil');
            }
        }

        return $this->render('profil/modifier.html.twig', [
            'form' => $form,
        ]);
    }
}

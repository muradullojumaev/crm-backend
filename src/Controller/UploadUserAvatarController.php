<?php

declare(strict_types=1);

namespace App\Controller;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
class UploadUserAvatarController extends AbstractController
{
    #[Route('/api/users/{id}/avatar', name: 'upload_user_avatar', methods: ['POST'])]
    public function __invoke(int $id, Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $user = $entityManager->getRepository(User::class)->find($id);

        if (!$user) {
            return new JsonResponse(['message' => 'User not found'], 404);
        }

        /** @var UploadedFile|null $avatarFile */
        $avatarFile = $request->files->get('avatar');

        if ($avatarFile) {
            $uploadDir = $this->getParameter('kernel.project_dir') . '/public/uploads/avatars';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $ext = pathinfo($avatarFile->getClientOriginalName(), PATHINFO_EXTENSION) ?: 'png';
            $fileName = uniqid('avatar_') . '.' . $ext;
            $avatarFile->move($uploadDir, $fileName);

            $user->setAvatar('/uploads/avatars/' . $fileName);
            $entityManager->flush();
        }

        return new JsonResponse([
            'id' => $user->getId(),
            'avatar' => $user->getAvatar(),
        ]);
    }
}

<?php

namespace App\Controller;

use ApiPlatform\Validator\ValidatorInterface;
use App\Component\User\UserFactory;
use App\Component\User\UserManager;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Serializer\SerializerInterface;

class CreateUserController extends AbstractController
{
    public function __construct(
        private UserFactory $userFactory,
        private UserManager $userManager,
        private ValidatorInterface $validator
    ) {
    }

    public function __invoke(
        Request $request,
        SerializerInterface $serializer,
    ): JsonResponse {
        if (str_contains($request->headers->get('Content-Type', ''), 'multipart/form-data')) {
            $email = $request->request->get('email');
            $password = $request->request->get('password');
            $ageRaw = $request->request->get('age');
            $age = ($ageRaw === null || $ageRaw === '') ? null : (int) $ageRaw;
            $phone = $request->request->get('phone');
            $gender = $request->request->get('gender');
            $givenname = $request->request->get('givenname');
            $familyname = $request->request->get('familyname');
            $ismarried = filter_var($request->request->get('ismarried', false), FILTER_VALIDATE_BOOLEAN);

            $user = $this->userFactory->create(
                $email,
                $password,
                $age,
                $phone,
                $gender,
                $givenname,
                $familyname,
                $ismarried
            );
            $this->validator->validate($user);
        } else {
            /** @var User $data */
            $data = $serializer->deserialize(
                $request->getContent(),
                User::class,
                'json'
            );
            $this->validator->validate($data);
            $user = $this->userFactory->create(
                $data->getEmail(),
                $data->getPassword(),
                $data->getAge(),
                $data->getPhone(),
                $data->getGender(),
                $data->getGivenname(),
                $data->getFamilyname(),
                $data->isIsmarried()
            );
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
        }

        $this->userManager->save($user, isNeedFlush: true);

        return new JsonResponse([
            'id' => $user->getId(),
            'email' => $user->getEmail(),
            'age' => $user->getAge(),
            'phone' => $user->getPhone(),
            'gender' => $user->getGender(),
            'givenname' => $user->getGivenname(),
            'avatar' => $user->getAvatar(),
        ], 201);
    }
}

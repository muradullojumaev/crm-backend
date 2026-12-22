<?php

namespace App\Controller;

use ApiPlatform\Validator\ValidatorInterface;
use App\Component\User\UserFactory;
use App\Component\User\UserManager;
use App\Entity\User;
use phpDocumentor\Reflection\Types\This;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Constraints as Assert;


class CreateUserController extends AbstractController
{
    public function __construct(
        private UserFactory $userFactory,
        private UserManager $userManager,
        private ValidatorInterface $validator
    )
    {
    }
    public function __invoke(
        Request $request,
        UserFactory $userFactory,
        UserManager $userManager,
        SerializerInterface $serializer,

    ): jsonResponse {
        /** @var User $data */
        $data = $serializer->deserialize(
            $request->getContent(),
            User::class,
            'json'
        );
        $this->validator->validate($data);
        $user = $userFactory->create(
            $data->getEmail(),
            $data->getPassword(),
            $data->getAge(),
            $data->getPhone(),
            $data->getGender(),
            $data->getGivenname(),
            $data->getFamilyname(),
            $data->isIsmarried()
        );

        $userManager->save($user, isNeedFlush: true);

        return new JsonResponse([
            'id' => $user->getId(),
            'email' => $user->getEmail(),
            'age' => $user->getAge(),
            'phone' => $user->getPhone(),
            'gender' => $user->getGender(),
            'givenname' => $user->getGivenname(),
        ], 201);

    }
}

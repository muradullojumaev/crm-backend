<?php

declare(strict_types=1);

namespace App\Component\User;

use App\Entity\User;
use DateTimeZone;
use DateTimeImmutable;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
readonly class UserFactory
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }
    public function create(string $email, string $password, int $age, string $phone, string $gender, string $givenname, string $familyname, bool $isMarried): User
    {
        $user = new User($familyname, $isMarried);

        $hashedPassword = $this->passwordHasher->hashPassword($user, $password);

        $user->setEmail($email);
        $user->setPassword($hashedPassword);
        $user->setAge($age);
        $user->setPhone($phone);
        $user->setGender($gender);
        $user->setGivenName($givenname);
        $user->setCreatedAt(new DateTimeImmutable('now', new DateTimeZone('Asia/Tashkent')));

        return $user;
    }
}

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
    public function create(string $email, string $password, ?string $phone = null, string $givenname = null, ?string $gender = male, bool $isMarried = false): User
    {
        $user = new User();

        $hashedPassword = $this->passwordHasher->hashPassword($user, $password);

        $user->setEmail($email);
        $user->setPassword($hashedPassword);
        $user->setPhone($phone);
        $user->setGivenName($givenname);
        $user->setGender($gender);
        $user->setCreatedAt(new DateTimeImmutable('now', new DateTimeZone('Asia/Tashkent')));

        return $user;
    }
}

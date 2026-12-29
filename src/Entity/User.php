<?php

declare(strict_types=1);

namespace App\Entity;
use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use App\Component\User\UserInfoDto;
use App\Controller\UserGetMaxAgeAction;
use App\Controller\UserinfoAction;
use App\Controller\CreateUserController;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use ApiPlatform\Doctrine\Orm\Filter\OrderFilter;
use ApiPlatform\Doctrine\Orm\Filter\DateFilter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Annotation\Groups;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[ORM\Table(name: 'user')]
#[UniqueEntity(fields: ['email'], message: 'The email is already used')]
#[ApiResource(
    operations: [
        new GetCollection(),
        new Get(), // Bitta foydalanuvchini olish uchun
        new Post(
            uriTemplate: '/users/create',
            controller: CreateUserController::class,
            name: 'createUser'
        ),
        new Post(
            uriTemplate: '/users/auth',
            name: 'auth'
        ),
        new Patch(), // Foydalanuvchini tahrirlash (4-band)
        new Delete(),
    ],
    normalizationContext: ['groups' => ['user:read']],
    denormalizationContext: ['groups' => ['user:write']],
    paginationItemsPerPage: 50
)]
#[UniqueEntity('email', message: 'The email is already used')]
#[ApiFilter(
    SearchFilter::class,
    properties: [
        'id' => 'exact',
        'email' => 'partial',
        'phone' => 'start'
    ]
)]
#[ApiFilter(OrderFilter:: class, properties: ['id'])]
#[ApiFilter(DateFilter::class, properties: ['createdAt'])]
class User implements PasswordAuthenticatedUserInterface, UserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Email kiritilishi shart')]
    #[Assert\Email(message: 'Email formati noto‘g‘ri')]
    #[Groups(['user:read', 'user:write'])]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Parol kiritilishi shart')]
    #[Assert\Length(min: 6, minMessage: 'Parol kamida 6 ta belgidan iborat bo‘lishi kerak')]
    #[Groups(['user:write'])]
    private ?string $password = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Ism kiritilishi shart')]
    #[Groups(['user:read', 'user:write'])]
    private ?string $givenname = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Jins kiritilishi shart')]
    #[Assert\Choice(choices: ['male', 'fermale'], message: 'Jins faqat erkak yoki ayol bo‘lishi kerak')]
    #[Groups(['user:read', 'user:write'])]
    private ?string $gender = null;

    #[ORM\Column(type: 'integer', nullable: true)]
    #[Assert\Range(min: 1, max: 120, notInRangeMessage: 'Yosh 1 dan 120 gacha bo‘lishi kerak')]
    #[Groups(['user:read', 'user:write'])]
    private ?int $age = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Regex(pattern: '/^\+998\d{9}$/', message: 'Telefon raqami +998XXXXXXXXX formatida bo‘lishi kerak')]
    #[Groups(['user:read', 'user:write'])]
    private ?string $phone = null;

    public function __construct(
        #[Groups(['user:read', 'user:write'])]
        private ?string $familyname = null,
        #[Groups(['user:read', 'user:write'])]
        private bool $ismarried = false,
    ) {
    }

    #[ORM\Column]
    private array $roles = [];

    #[ORM\Column]
    #[Groups(['user:read'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\PrePersist]
    public function setCreatedAt(): void
    {
        if ($this->createdAt === null) {
            $this->createdAt = new \DateTimeImmutable();
        }
    }
    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['user:read'])]
    private ?string $avatar = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAge(): ?int
    {
        return $this->age;
    }

    /**
     * @return string|null
     */
    public function getAvatar(): ?string
    {
        return $this->avatar;
    }

    /**
     * @param string|null $avatar
     */
    public function setAvatar(?string $avatar): void
    {
        $this->avatar = $avatar;
    }

    public function setAge(?int $age): self
    {
        $this->age = $age;
        return $this;
    }

    public function getGivenname(): ?string
    {
        return $this->givenname;
    }

    public function setGivenname(string $givenname): static
    {
        $this->givenname = $givenname;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getGender(): ?string
    {
        return $this->gender;
    }

    public function setGender(string $gender): static
    {
        $this->gender = $gender;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    public function getRoles(): array
    {
        return $this->roles;
    }

    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }


    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    public function getFamilyname(): string
    {
        return $this->familyname;
    }

    public function isIsmarried(): bool
    {
        return $this->ismarried;
    }

    public function eraseCredentials(): void
    {
    }
}

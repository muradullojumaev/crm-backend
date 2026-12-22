<?php

declare(strict_types=1);

namespace App\Component\User;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use Symfony\Component\Serializer\Attribute\Groups;
#[ApiResource]
class UserInfoDto
{
  public function __construct(
      #[Groups(['user:write', 'user:read'])]
      private string $familyname,
      #[Groups(['user:write', 'user:read'])]
      private bool $ismarried
  )
  {
  }

    public function Ismarried(): bool
    {
        return $this->ismarried;
    }

    public function getFamilyname(): string
    {
        return $this->familyname;
    }
}

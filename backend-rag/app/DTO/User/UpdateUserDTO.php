<?php

namespace App\DTO\User;

class UpdateUserDTO
{
    public function __construct(
        public ?string $name = null,
        public ?string $email = null,
        public ?string $password = null,
        public ?int    $roleId = null,
    ) {}
}

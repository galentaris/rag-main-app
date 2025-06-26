<?php

namespace App\DTO\Request\User;

class UpdateUserDTO
{
    public function __construct(
        public ?string $name = null,
        public ?string $email = null,
        public ?int    $roleId = null,
    ) {}
}

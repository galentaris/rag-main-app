<?php

namespace App\DTO\Auth;

class LoginUserDTO
{
    public function __construct(
        public string $email,
        public string $password,
    ) {}
}
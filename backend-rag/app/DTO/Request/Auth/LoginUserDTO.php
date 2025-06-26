<?php

namespace App\DTO\Request\Auth;

class LoginUserDTO
{
    public function __construct(
        public string $email,
        public string $password,
    ) {}
}
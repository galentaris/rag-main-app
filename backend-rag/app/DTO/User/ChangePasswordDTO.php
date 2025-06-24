<?php

namespace App\DTO\User;

class ChangePasswordDTO
{
    public function __construct(
        public string $newPassword,
        public string $confirmPassword
    ) {}
}
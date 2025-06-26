<?php

namespace App\DTO\Request\User;

class ChangePasswordDTO
{
    public function __construct(
        public string $newPassword,
        public string $confirmPassword
    ) {}
}
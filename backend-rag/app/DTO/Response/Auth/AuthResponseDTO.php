<?php

namespace App\DTO\Response\Auth;

use App\Models\User;

class AuthResponseDTO
{
    public function __construct(
        public string $message,
        public ?User $user = null,
        public ?string $token = null,
        public ?string $token_type = null
    ) {}

    public function toArray(): array
    {
        $response = [
            'message' => $this->message
        ];

        if ($this->user) {
            $response['user'] = $this->user;
        }

        if ($this->token) {
            $response['token'] = $this->token;
            $response['token_type'] = $this->token_type ?? 'Bearer';
        }

        return $response;
    }
}

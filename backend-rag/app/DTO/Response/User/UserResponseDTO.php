<?php

namespace App\DTO\Response\User;

use App\Models\User;
use Illuminate\Support\Collection;

class UserResponseDTO
{
    public function __construct(
        public string $message,
        public ?User $user = null,
        public ?Collection $users = null
    ) {}

    public function toArray(): array
    {
        $response = [
            'message' => $this->message
        ];

        if ($this->user) {
            $response['user'] = $this->user;
        }

        if ($this->users) {
            $response['user'] = $this->users;
        }

        return $response;
    }
}

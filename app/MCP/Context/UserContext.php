<?php

namespace App\MCP\Context;

use App\Models\User;
use Illuminate\Http\Request;

class UserContext
{
    public function __construct(
        public User $user,
        public array $meta = []
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            user: $request->user(),
            meta: [
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]
        );
    }

    public function user(): User
    {
        if (! $this->user || ! $this->user->id) {
            throw new \Exception('Unauthenticated user in MCP context');
        }

        if (! $this->user->slug) {
            throw new \Exception('Missing user slug');
        }

        return $this->user;
    }

    public function isSuperAdmin(): bool
    {
        return (bool) $this->user->super_admin;
    }

    public function isPartner(): bool
    {
        return (bool) $this->user->is_partner;
    }

    public function isNormalUser(): bool
    {
        return ! $this->isSuperAdmin() && ! $this->isPartner();
    }
}

<?php

namespace App\Contracts;

use App\Models\User;

interface CustomerContract
{
    //

    public function create(array $input, User $user, $isApi = false);

    public function get(User $user, $name);
}

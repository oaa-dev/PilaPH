<?php

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class RegisterData extends Data
{
    public function __construct(
        public string|Optional|null $lastname = new Optional(),
        public string|Optional|null $firstname = new Optional(),
        public string|Optional|null $middlename = new Optional(),
        public string|Optional|null $email = new Optional(),
        public string|Optional|null $password = new Optional()
    ) {}

    public function getFullname(): string
    {
        return trim(implode(' ', array_filter([
            $this->firstname,
            $this->middlename,
            $this->lastname,
        ])));
    }
}

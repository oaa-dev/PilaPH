<?php

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class ProfileData extends Data
{
    public function __construct(
        public string|Optional|null $firstname = new Optional,
        public string|Optional|null $middlename = new Optional,
        public string|Optional|null $lastname = new Optional,
        public string|Optional|null $address = new Optional,
        public string|Optional|null $birthday = new Optional,
    ) {}

    public function getFullname(): string
    {
        return trim(implode(' ', array_filter([
            $this->firstname instanceof Optional ? null : $this->firstname,
            $this->middlename instanceof Optional ? null : $this->middlename,
            $this->lastname instanceof Optional ? null : $this->lastname,
        ])));
    }
}

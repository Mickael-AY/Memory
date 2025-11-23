<?php

namespace App\Models;

class Card
{
    public int $id;
    public string $value; // identifiant de la paire (ex: "cat", "dog")
    public bool $revealed = false;
    public bool $matched = false;

    public function __construct(int $id, string $value)
    {
        $this->id = $id;
        $this->value = $value;
    }

    public function toArray(): array
    {
        return ['id' => $this->id, 'value' => $this->value, 'revealed' => $this->revealed, 'matched' => $this->matched];
    }
}

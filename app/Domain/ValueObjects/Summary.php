<?php

namespace App\Domain\ValueObjects;

readonly class Summary
{
    public function __construct(
        private string $content,
        private string $languageStyle = 'first_person'
    ) {}

    public function content(): string
    {
        return $this->content;
    }

    public function languageStyle(): string
    {
        return $this->languageStyle;
    }

    public function isInFirstPerson(): bool
    {
        $firstPersonIndicators = ['Tengo', 'Me', 'Mi', 'Mis', 'Me han', 'Me gusta', 'No me'];
        
        foreach ($firstPersonIndicators as $indicator) {
            if (str_starts_with($this->content, $indicator)) {
                return true;
            }
        }

        return false;
    }

    public function __toString(): string
    {
        return $this->content;
    }
}

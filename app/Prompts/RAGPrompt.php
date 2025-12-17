<?php

namespace App\Prompts;

class RAGPrompt
{
    public static function getPrompt(string $userQuery, string $context): string
    {
        return "Eres un manager personal inteligente. Usa el siguiente contexto de memorias pasadas 
del usuario para dar una respuesta personalizada y útil.

Consulta del usuario: {$userQuery}

Contexto relevante de memorias pasadas:
{$context}

Responde de forma natural y útil, usando la información del contexto cuando sea relevante.";
    }
}

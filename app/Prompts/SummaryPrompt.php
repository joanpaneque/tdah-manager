<?php

namespace App\Prompts;

class SummaryPrompt
{
    public static function getPrompt(): string
    {
        return "Resume esta conversación EN PRIMERA PERSONA, como si fueras el usuario recordando 
lo que dijo. Preserva exactamente el lenguaje, expresiones y estilo del usuario.

Ejemplos:
- Si el usuario dice 'tengo una quedada' → escribe 'Tengo una quedada'
- Si el usuario dice 'me han propuesto' → escribe 'Me han propuesto'
- Mantén las palabras exactas del usuario cuando sean importantes

Destaca información importante como:
- Eventos, citas, compromisos
- Tareas o recordatorios
- Preferencias o gustos
- Decisiones o planes

Escribe como si fueras el usuario recordando su propia conversación.";
    }
}

<?php

declare(strict_types=1);

// Hook PreToolUse : refuse à l'agent les commandes de terminal qui citent tests/Acceptance.
// Complète la règle « deny » de settings.json, qui vise les outils d'édition.
// Le code de sortie 2 bloque la commande ; stderr est transmis à l'agent.

$appel = json_decode((string) stream_get_contents(STDIN), true);
$entree = is_array($appel) ? ($appel['tool_input'] ?? null) : null;

if (!is_array($entree)) {
    fwrite(STDERR, "Hook proteger-acceptance : entrée illisible, commande refusée par prudence.\n");
    exit(2);
}

unset($entree['description']);

$texte = '';
array_walk_recursive($entree, static function (mixed $valeur) use (&$texte): void {
    if (is_string($valeur)) {
        $texte .= $valeur."\n";
    }
});

// Ramène les écritures équivalentes d'un chemin à une seule : guillemets, « \ », « // », « /./ ».
$texte = str_replace(['"', "'", '`'], '', $texte);
$texte = str_replace('\\', '/', $texte);
$texte = (string) preg_replace('~/(?:\.?/)+~', '/', $texte);

if (1 === preg_match('~tests/acceptance\b|\bacceptance/~i', $texte)) {
    fwrite(STDERR, "Refusé : tests/Acceptance/ appartient au développeur. Ne contourne pas ce refus, demande-lui.\n");
    exit(2);
}

exit(0);

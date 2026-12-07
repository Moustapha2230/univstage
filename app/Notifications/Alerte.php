<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

/**
 * Notification interne affichée dans la cloche de la barre de navigation.
 * Le titre et le message sont des modèles traduits à l'affichage ; $params remplit les :variables.
 */
class Alerte extends Notification
{
    public function __construct(
        public string $titre,
        public string $message,
        public ?string $url = null,
        public string $icone = 'bell',
        public string $couleur = 'primary',
        public array $params = [],
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'titre' => $this->titre,
            'message' => $this->message,
            // Lien relatif : reste valide quel que soit le domaine du site.
            'url' => $this->url ? (parse_url($this->url, PHP_URL_PATH) . (parse_url($this->url, PHP_URL_QUERY) ? '?' . parse_url($this->url, PHP_URL_QUERY) : '')) : null,
            'icone' => $this->icone,
            'couleur' => $this->couleur,
            'params' => $this->params,
        ];
    }
}

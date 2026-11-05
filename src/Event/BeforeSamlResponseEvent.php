<?php

declare(strict_types=1);

namespace Umanit\SamlBundle\Event;

/**
 * Dispatché avant la génération d’une réponse SAML en mode « IdP initiated » : les listeners renseignent le NameID et
 * les attributs à transmettre au SP.
 */
final class BeforeSamlResponseEvent
{
    public function __construct(
        public readonly string $provider,
        public ?string $nameIdFormat = null,
        /** @var array<string, mixed> */
        public array $attributes = [],
    ) {
    }
}

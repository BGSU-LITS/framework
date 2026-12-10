<?php

declare(strict_types=1);

namespace Lits;

/**
 * @extends \ArrayObject<string, mixed>
 * @psalm-capabilities read-props|write-this-props
 */
final class Settings extends \ArrayObject
{
    public function __construct()
    {
        parent::__construct([]);
    }
}

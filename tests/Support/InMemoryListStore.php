<?php

declare(strict_types=1);

namespace AshAllenDesign\EmailUtilities\Tests\Support;

use AshAllenDesign\EmailUtilities\Contracts\ListStore;
use AshAllenDesign\EmailUtilities\Exceptions\ListStorageException;
use AshAllenDesign\EmailUtilities\Lists\ListType;

/**
 * A custom list store, as an application might register via "extend".
 */
class InMemoryListStore implements ListStore
{
    /**
     * @var array<string, list<string>>
     */
    public array $lists = [];

    public ?string $putFailureMessage = null;

    public function get(ListType $listType): ?array
    {
        return $this->lists[$listType->value] ?? null;
    }

    public function put(ListType $listType, array $items): void
    {
        if ($this->putFailureMessage !== null) {
            throw new ListStorageException($this->putFailureMessage);
        }

        $this->lists[$listType->value] = $items;
    }

    public function ensureCanStore(ListType $listType): void
    {
        //
    }

    public function location(ListType $listType): string
    {
        return 'in memory: '.$listType->value;
    }
}

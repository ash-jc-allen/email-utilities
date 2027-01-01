<?php

declare(strict_types=1);

namespace AshAllenDesign\EmailUtilities\Stores;

use AshAllenDesign\EmailUtilities\Contracts\ListStore;
use AshAllenDesign\EmailUtilities\Exceptions\ListStorageException;
use AshAllenDesign\EmailUtilities\Lists\ListType;
use AshAllenDesign\EmailUtilities\Stores\Concerns\CastsStoredLists;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\FilesystemException;
use League\Flysystem\UnableToReadFile;

class DiskListStore implements ListStore
{
    use CastsStoredLists;

    public function get(ListType $listType): ?array
    {
        try {
            $contents = $this->disk()->get($this->path($listType));
        } catch (UnableToReadFile $exception) {
            // Disks using the "throw" option also throw if the file is missing,
            // which only means that the list hasn't been stored yet.
            if ($this->disk()->exists($this->path($listType))) {
                throw $exception;
            }

            return null;
        }

        if ($contents === null) {
            return null;
        }

        return $this->castToStringList(json_decode($contents, associative: true));
    }

    public function put(ListType $listType, array $items): void
    {
        try {
            $stored = $this->disk()->put(
                $this->path($listType),
                json_encode($items, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT),
            );
        } catch (FilesystemException $exception) {
            throw ListStorageException::unableToStore($listType, $this->location($listType), $exception);
        }

        if (! $stored) {
            throw ListStorageException::unableToStore($listType, $this->location($listType));
        }
    }

    public function ensureCanStore(ListType $listType): void
    {
        //
    }

    public function location(ListType $listType): string
    {
        $disk = $this->diskName();

        return "disk '".($disk ?? 'default')."': ".$this->path($listType);
    }

    protected function disk(): Filesystem
    {
        return Storage::disk($this->diskName());
    }

    protected function diskName(): ?string
    {
        $disk = config('email-utilities.storage.disk.disk');

        return is_string($disk) && $disk !== '' ? $disk : null;
    }

    protected function path(ListType $listType): string
    {
        $path = config('email-utilities.storage.disk.'.$listType->filePathConfigKey());

        return is_string($path) && $path !== ''
            ? $path
            : 'email-utilities/'.$listType->value.'.json';
    }
}

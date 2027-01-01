<?php

declare(strict_types=1);

namespace AshAllenDesign\EmailUtilities\Tests\Feature;

use AshAllenDesign\EmailUtilities\Contracts\ListStore;
use AshAllenDesign\EmailUtilities\ListStoreManager;
use AshAllenDesign\EmailUtilities\Stores\DiskListStore;
use AshAllenDesign\EmailUtilities\Stores\FileListStore;
use AshAllenDesign\EmailUtilities\Tests\Support\InMemoryListStore;
use InvalidArgumentException;
use stdClass;
use PHPUnit\Framework\Attributes\Test;

class ListStoreManagerTest extends TestCase
{
    #[Test]
    public function file_driver_is_used_by_default(): void
    {
        $this->assertInstanceOf(FileListStore::class, app(ListStoreManager::class)->store());
    }

    #[Test]
    public function file_driver_is_used_if_the_published_config_has_no_storage_options(): void
    {
        config(['email-utilities.storage' => null]);

        $this->assertInstanceOf(FileListStore::class, app(ListStoreManager::class)->store());
    }

    #[Test]
    public function drivers_can_be_resolved_explicitly(): void
    {
        $manager = app(ListStoreManager::class);

        $this->assertInstanceOf(FileListStore::class, $manager->store('file'));
        $this->assertInstanceOf(DiskListStore::class, $manager->store('disk'));
    }

    #[Test]
    public function exception_is_thrown_for_an_unknown_driver(): void
    {
        $this->expectException(InvalidArgumentException::class);

        app(ListStoreManager::class)->store('unknown');
    }

    #[Test]
    public function custom_driver_is_resolved_from_the_config(): void
    {
        $custom = new InMemoryListStore();

        app(ListStoreManager::class)->extend('custom', fn (): ListStore => $custom);

        config(['email-utilities.storage.driver' => 'custom']);

        $this->assertSame($custom, app(ListStoreManager::class)->store());
        $this->assertSame($custom, app(ListStore::class));
    }

    #[Test]
    public function exception_is_thrown_if_a_custom_driver_does_not_implement_the_contract(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('List store driver [custom] must implement ['.ListStore::class.'].');

        app(ListStoreManager::class)->extend('custom', fn (): stdClass => new stdClass());

        app(ListStoreManager::class)->store('custom');
    }
}

<?php

declare(strict_types=1);

namespace AshAllenDesign\EmailUtilities\Tests\Feature\Commands;

use AshAllenDesign\EmailUtilities\Commands\FetchDisposableEmailDomains;
use AshAllenDesign\EmailUtilities\Lists\DisposableDomainList;
use AshAllenDesign\EmailUtilities\Lists\ListType;
use AshAllenDesign\EmailUtilities\ListStoreManager;
use AshAllenDesign\EmailUtilities\Stores\DiskListStore;
use AshAllenDesign\EmailUtilities\Tests\Feature\TestCase;
use AshAllenDesign\EmailUtilities\Tests\Support\InMemoryListStore;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;

class FetchDisposableEmailDomainsTest extends TestCase
{
    #[Test]
    public function command_fails_when_config_not_set(): void
    {
        config(['email-utilities.disposable_email_list_path' => null]);

        $this->artisan(FetchDisposableEmailDomains::class)
            ->expectsOutputToContain("The configuration 'email-utilities.disposable_email_list_path' is not set. Please set it to a valid file path.")
            ->assertExitCode(Command::FAILURE);
    }

    #[Test]
    public function command_fetches_stores_and_logs_blocklist(): void
    {
        // Use a file path inside Testbench's temporary storage directory
        $path = storage_path('app/disposable-domains.json');

        config(['email-utilities.disposable_email_list_path' => $path]);

        // Fake a valid blocklist with > 1000 lines
        $domains = array_fill(0, 1200, 'example.com');
        $expectedJson = json_encode($domains, JSON_PRETTY_PRINT);

        Http::fake([
            FetchDisposableEmailDomains::BLOCKLIST_URL => implode(PHP_EOL, $domains),
        ]);

        $this->artisan(FetchDisposableEmailDomains::class)
            ->expectsOutputToContain('Blocklist successfully fetched and stored.')
            ->expectsOutputToContain('Stored at: ')
            ->expectsOutputToContain('Previous domain count:')
            ->expectsOutputToContain('New domain count:')
            ->expectsOutputToContain('Added domains:')
            ->expectsOutputToContain('Removed domains:')
            ->assertExitCode(Command::SUCCESS);

        // Assert file was written and contains correct contents
        $this->assertFileExists($path);
        $this->assertSame($expectedJson, File::get($path));
        $this->assertSame(strlen($expectedJson), File::size($path));

        // Cleanup
        File::delete($path);
    }

    #[Test]
    public function command_stores_the_blocklist_using_the_configured_driver(): void
    {
        $store = $this->useInMemoryStore();

        // Load the list before fetching, to check the command refreshes it.
        DisposableDomainList::flushCachedList();
        DisposableDomainList::get();

        $domains = $this->fakeBlocklist();

        $this->artisan(FetchDisposableEmailDomains::class)
            ->expectsOutputToContain('Blocklist successfully fetched and stored.')
            ->expectsOutputToContain('in memory: disposable-domains')
            ->assertExitCode(Command::SUCCESS);

        $this->assertSame($domains, $store->get(ListType::DisposableDomains));
        $this->assertSame($domains, DisposableDomainList::get());

        DisposableDomainList::flushCachedList();
    }

    #[Test]
    public function command_fails_if_the_blocklist_cannot_be_stored(): void
    {
        $this->useInMemoryStore()->putFailureMessage = 'The list could not be stored.';

        $this->fakeBlocklist();

        $this->artisan(FetchDisposableEmailDomains::class)
            ->expectsOutputToContain('The list could not be stored.')
            ->doesntExpectOutputToContain('Blocklist successfully fetched and stored.')
            ->assertExitCode(Command::FAILURE);
    }

    #[Test]
    public function command_stores_the_blocklist_using_the_disk_driver(): void
    {
        Storage::fake();

        config(['email-utilities.storage.driver' => 'disk']);

        $domains = $this->fakeBlocklist();

        $this->artisan(FetchDisposableEmailDomains::class)
            ->expectsOutputToContain('Blocklist successfully fetched and stored.')
            ->assertExitCode(Command::SUCCESS);

        Storage::assertExists('email-utilities/disposable-domains.json');

        $this->assertSame($domains, (new DiskListStore())->get(ListType::DisposableDomains));
    }

    private function useInMemoryStore(): InMemoryListStore
    {
        $store = new InMemoryListStore();

        app(ListStoreManager::class)->extend('custom', fn (): InMemoryListStore => $store);

        config(['email-utilities.storage.driver' => 'custom']);

        return $store;
    }

    /**
     * @return list<string>
     */
    private function fakeBlocklist(): array
    {
        $domains = array_fill(0, 1200, 'example.com');

        Http::fake([
            FetchDisposableEmailDomains::BLOCKLIST_URL => implode(PHP_EOL, $domains),
        ]);

        return $domains;
    }
}

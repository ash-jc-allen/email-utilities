<?php

declare(strict_types=1);

namespace AshAllenDesign\EmailUtilities\Commands;

use AshAllenDesign\EmailUtilities\Contracts\ListStore;
use AshAllenDesign\EmailUtilities\Exceptions\ListStorageException;
use AshAllenDesign\EmailUtilities\Lists\DisposableDomainList;
use AshAllenDesign\EmailUtilities\Lists\ListType;
use AshAllenDesign\EmailUtilities\ListStoreManager;
use Illuminate\Console\Command;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'email-utilities:fetch-disposable-domains')]
class FetchDisposableEmailDomains extends Command
{
    public const string BLOCKLIST_URL = 'https://raw.githubusercontent.com/disposable-email-domains/disposable-email-domains/master/disposable_email_blocklist.conf';

    protected $signature = 'email-utilities:fetch-disposable-domains';

    protected $description = 'Fetch and store the blocklist of disposable email domains.';

    /**
     * @throws ConnectionException
     * @throws \JsonException
     */
    public function handle(ListStoreManager $listStores): int
    {
        $store = $listStores->store();

        try {
            $store->ensureCanStore(ListType::DisposableDomains);
        } catch (ListStorageException $exception) {
            $this->components->error($exception->getMessage());

            return self::FAILURE;
        }

        /** @var Response $response */
        $response = Http::get(self::BLOCKLIST_URL);

        if (! $response->successful()) {
            $this->components->error('Failed to fetch the blocklist. Status code: ' . $response->status());
            return self::FAILURE;
        }

        $lines = $this->readLinesFromResponse(trim($response->body()));

        if (!$this->linesAreValid($lines)) {
            return self::FAILURE;
        }

        $domains = $this->readDomainsFromLines($lines);

        $existingList = $this->getExistingList($store);

        try {
            $store->put(ListType::DisposableDomains, $domains);
        } catch (ListStorageException $exception) {
            $this->components->error($exception->getMessage());

            return self::FAILURE;
        }

        DisposableDomainList::flushCachedList();

        $this->summary(location: $store->location(ListType::DisposableDomains), existingList: $existingList, newList: $domains);

        return self::SUCCESS;
    }

    /**
     * Read the domains from the given lines and then return them for storing.
     * We'll trim each line, filter out any empty lines, and validate the
     * domains.
     *
     * @param list<string> $lines
     * @return list<string>
     */
    protected function readDomainsFromLines(array $lines): array
    {
        return array_values(collect($lines)
            ->map(fn (string $line): string => trim($line))
            ->filter()
            ->filter(fn (string $domain): bool => filter_var($domain, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false)
            ->all());
    }

    /**
     * Split the response body into an array of lines. If we fail to split the
     * lines, we'll just return an empty array and let the "linesAreValid"
     * method handle the error.
     *
     * @return list<string>
     */
    protected function readLinesFromResponse(string $responseBody): array
    {
        return preg_split('/\R/', $responseBody) ?: [];
    }

    /**
     * @param string[] $lines
     * @return bool
     */
    protected function linesAreValid(array $lines): bool
    {
        $lineCount = count(array_filter($lines));

        if ($lineCount < 1000) {
            $this->components->error('The blocklist contains fewer than 1000 lines. Aborting.');

            return false;
        }

        return true;
    }

    /**
     * @param string[] $existingList
     * @param string[] $newList
     */
    protected function summary(string $location, array $existingList, array $newList): void
    {
        $this->components->success('Blocklist successfully fetched and stored.');

        $this->components->twoColumnDetail('Stored at: ', $location);

        $this->newLine();

        $this->components->twoColumnDetail('Previous domain count: ', (string) count($existingList));
        $this->components->twoColumnDetail('New domain count: ', (string) count($newList));

        $this->newLine();

        // Find the domains that are present in the new list but weren't in the existing list
        $addedDomains = array_diff($newList, $existingList);

        // Find the domains that are present in the existing list but aren't in the new list
        $removedDomains = array_diff($existingList, $newList);

        $this->components->twoColumnDetail('Added domains: ', (string) count($addedDomains));

        if (count($addedDomains)) {
            $this->components->bulletList($addedDomains, verbosity: OutputInterface::VERBOSITY_VERBOSE);
        }

        $this->components->twoColumnDetail('Removed domains: ', (string) count($removedDomains));

        if (count($removedDomains)) {
            $this->components->bulletList($removedDomains, verbosity: OutputInterface::VERBOSITY_VERBOSE);
        }
    }

    /**
     * Read the existing list before we overwrite it. We are doing this so we can build
     * a summary of what has changed in the list.
     *
     * @return list<string>
     */
    protected function getExistingList(ListStore $store): array
    {
        try {
            return $store->get(ListType::DisposableDomains) ?? [];
        } catch (FileNotFoundException) {
            return [];
        }
    }
}

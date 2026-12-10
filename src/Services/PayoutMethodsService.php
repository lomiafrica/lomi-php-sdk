<?php

namespace Lomi\Services;

use Lomi\LomiClient;

/**
 * Public merchant API (PayoutMethodsService)
 */
class PayoutMethodsService
{
    private LomiClient $client;

    public function __construct(LomiClient $client)
    {
        $this->client = $client;
    }

    /**
     * Add a payout method
     */
    public function create(?array $body = null): array
    {
        $path = '/payout-methods';

        return $this->client->request('POST', $path, ['json' => $body]);
    }


    /**
     * Delete a payout method
     */
    public function delete(string $id): array
    {
        $path = '/payout-methods/{id}';
        $path = str_replace('{id}', $id, $path);

        return $this->client->request('DELETE', $path);
    }


    /**
     * Retrieve a payout method
     */
    public function get(string $id): array
    {
        $path = '/payout-methods/{id}';
        $path = str_replace('{id}', $id, $path);

        return $this->client->request('GET', $path);
    }


    /**
     * List payout methods
     */
    public function list(): array
    {
        $path = '/payout-methods';

        return $this->client->request('GET', $path);
    }


    /**
     * Set the default payout method
     */
    public function setDefault(string $id): array
    {
        $path = '/payout-methods/{id}/default';
        $path = str_replace('{id}', $id, $path);

        return $this->client->request('POST', $path);
    }


    /**
     * Update a payout method
     */
    public function update(string $id, ?array $body = null): array
    {
        $path = '/payout-methods/{id}';
        $path = str_replace('{id}', $id, $path);

        return $this->client->request('PATCH', $path, ['json' => $body]);
    }

}

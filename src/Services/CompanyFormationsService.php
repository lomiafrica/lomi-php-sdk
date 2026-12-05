<?php

namespace Lomi\Services;

use Lomi\LomiClient;

/**
 * Create a company through the public merchant API.
 *
 * Identity document text is sent to the API and stored encrypted.
 * Responses contain document metadata only. This client does not decrypt them.
 * Pass $idempotencyKey on create, submit, and createCheckout.
 * update and uploadDocument are the founder reply: while status is
 * needs_founder, either call returns the file to in_progress.
 */
class CompanyFormationsService
{
    private LomiClient $client;

    public function __construct(LomiClient $client)
    {
        $this->client = $client;
    }

    /**
     * Create a company file. Requires $idempotencyKey.
     */
    public function create(?array $body = null, ?string $idempotencyKey = null): array
    {
        $path = '/company-formations';

        return $this->client->request('POST', $path, $this->jsonOptions($body, $idempotencyKey));
    }

    /**
     * Pay the company file. Requires $idempotencyKey.
     */
    public function createCheckout(string $id, ?array $body = null, ?string $idempotencyKey = null): array
    {
        $path = '/company-formations/{id}/checkout';
        $path = str_replace('{id}', $id, $path);

        return $this->client->request('POST', $path, $this->jsonOptions($body, $idempotencyKey));
    }

    /**
     * Retrieve a company file
     */
    public function get(string $id): array
    {
        $path = '/company-formations/{id}';
        $path = str_replace('{id}', $id, $path);

        return $this->client->request('GET', $path);
    }

    /**
     * Company file quote
     */
    public function getQuote(string $id): array
    {
        $path = '/company-formations/{id}/quote';
        $path = str_replace('{id}', $id, $path);

        return $this->client->request('GET', $path);
    }

    /**
     * Company formation requirements
     */
    public function getRequirements(?array $params = null): array
    {
        $path = '/company-formations/requirements';

        return $this->client->request('GET', $path, ['query' => $params ?? []]);
    }

    /**
     * List company files
     */
    public function list(?array $params = null): array
    {
        $path = '/company-formations';

        return $this->client->request('GET', $path, ['query' => $params ?? []]);
    }

    /**
     * Every company file, following next_cursor.
     *
     * @return array<int, array<string, mixed>>
     */
    public function listAll(?array $params = null): array
    {
        $cursor = is_array($params) ? ($params['cursor'] ?? null) : null;
        $items = [];
        while (true) {
            $query = $params ?? [];
            if ($cursor !== null && $cursor !== '') {
                $query['cursor'] = $cursor;
            }
            $page = $this->list($query);
            foreach ($page['data'] ?? [] as $item) {
                $items[] = $item;
            }
            $next = $page['next_cursor'] ?? null;
            if (($page['has_more'] ?? false) !== true || $next === null || $next === '') {
                break;
            }
            $cursor = $next;
        }

        return $items;
    }

    /**
     * Submit a company file. Requires $idempotencyKey.
     */
    public function submit(string $id, ?array $body = null, ?string $idempotencyKey = null): array
    {
        $path = '/company-formations/{id}/submit';
        $path = str_replace('{id}', $id, $path);

        return $this->client->request('POST', $path, $this->jsonOptions($body, $idempotencyKey));
    }

    /**
     * Update a company file draft.
     *
     * A file in needs_founder can be updated too. That reply returns it to in_progress.
     */
    public function update(string $id, ?array $body = null): array
    {
        $path = '/company-formations/{id}';
        $path = str_replace('{id}', $id, $path);

        return $this->client->request('PATCH', $path, ['json' => $body]);
    }

    /**
     * Upload a company document.
     *
     * The API encrypts identity document text. The response is metadata only.
     * A file in needs_founder accepts this upload and returns to in_progress.
     */
    public function uploadDocument(string $id, ?array $body = null): array
    {
        $path = '/company-formations/{id}/documents';
        $path = str_replace('{id}', $id, $path);

        return $this->client->request('POST', $path, ['json' => $body]);
    }

    /**
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    private function jsonOptions(?array $body, ?string $idempotencyKey): array
    {
        $options = ['json' => $body];
        if ($idempotencyKey !== null && $idempotencyKey !== '') {
            $options['headers'] = ['Idempotency-Key' => $idempotencyKey];
        }

        return $options;
    }
}

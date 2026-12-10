<?php

namespace Lomi\Services;

use Lomi\LomiClient;

/**
 * Public merchant API (NetworkService)
 */
class NetworkService
{
    private LomiClient $client;

    public function __construct(LomiClient $client)
    {
        $this->client = $client;
    }

    /**
     * Activate a Member Account
     */
    public function activate(string $account, ?array $body = null): array
    {
        $path = '/network/accounts/{account}/activate';
        $path = str_replace('{account}', $account, $path);

        return $this->client->request('POST', $path, ['json' => $body]);
    }


    /**
     * Cancel a Network enrollment
     */
    public function cancelEnrollment(string $id): array
    {
        $path = '/network/enrollments/{id}/cancel';
        $path = str_replace('{id}', $id, $path);

        return $this->client->request('POST', $path);
    }


    /**
     * Create an account session for embedded components
     */
    public function createAccountSession(?array $body = null): array
    {
        $path = '/network/account-sessions';

        return $this->client->request('POST', $path, ['json' => $body]);
    }


    /**
     * Create a Network enrollment
     */
    public function createEnrollment(?array $body = null): array
    {
        $path = '/network/enrollments';

        return $this->client->request('POST', $path, ['json' => $body]);
    }


    /**
     * Create a Network fee rule
     */
    public function createFeeRule(?array $body = null): array
    {
        $path = '/network/fee-rules';

        return $this->client->request('POST', $path, ['json' => $body]);
    }


    /**
     * Create a login link for a Member Account
     */
    public function createLoginLink(string $account): array
    {
        $path = '/network/accounts/{account}/login_links';
        $path = str_replace('{account}', $account, $path);

        return $this->client->request('POST', $path);
    }


    /**
     * Add a payout method to a Member Account
     */
    public function createPayoutMethod(string $account, ?array $body = null): array
    {
        $path = '/network/accounts/{account}/payout-methods';
        $path = str_replace('{account}', $account, $path);

        return $this->client->request('POST', $path, ['json' => $body]);
    }


    /**
     * Delete a payout method of a Member Account
     */
    public function deletePayoutMethod(string $account, string $id): array
    {
        $path = '/network/accounts/{account}/payout-methods/{id}';
        $path = str_replace('{account}', $account, $path);
        $path = str_replace('{id}', $id, $path);

        return $this->client->request('DELETE', $path);
    }


    /**
     * Retrieve a Member Account
     */
    public function getAccount(string $account): array
    {
        $path = '/network/accounts/{account}';
        $path = str_replace('{account}', $account, $path);

        return $this->client->request('GET', $path);
    }


    /**
     * Read KYC status for a Member Account
     */
    public function getKyc(string $account): array
    {
        $path = '/network/accounts/{account}/kyc';
        $path = str_replace('{account}', $account, $path);

        return $this->client->request('GET', $path);
    }


    /**
     * Read your Network profile
     */
    public function getProfile(): array
    {
        $path = '/network/profile';

        return $this->client->request('GET', $path);
    }


    /**
     * List Member Accounts
     */
    public function listAccounts(?array $params = null): array
    {
        $path = '/network/accounts';

        return $this->client->request('GET', $path, ['query' => $params ?? []]);
    }


    /**
     * List Network enrollments or look one up by email
     */
    public function listEnrollments(?array $params = null): array
    {
        $path = '/network/enrollments';

        return $this->client->request('GET', $path, ['query' => $params ?? []]);
    }


    /**
     * List Network fee rules
     */
    public function listFeeRules(): array
    {
        $path = '/network/fee-rules';

        return $this->client->request('GET', $path);
    }


    /**
     * List payout methods of a Member Account
     */
    public function listPayoutMethods(string $account): array
    {
        $path = '/network/accounts/{account}/payout-methods';
        $path = str_replace('{account}', $account, $path);

        return $this->client->request('GET', $path);
    }


    /**
     * Request live access for your Network
     */
    public function requestLive(?array $body = null): array
    {
        $path = '/network/live-requests';

        return $this->client->request('POST', $path, ['json' => $body]);
    }


    /**
     * Send a Network enrollment invite email again
     */
    public function sendEnrollment(string $id, ?array $body = null): array
    {
        $path = '/network/enrollments/{id}/send';
        $path = str_replace('{id}', $id, $path);

        return $this->client->request('POST', $path, ['json' => $body]);
    }


    /**
     * Grant or revoke a Member Account capability
     */
    public function setCapability(string $account, ?array $body = null): array
    {
        $path = '/network/accounts/{account}/capabilities';
        $path = str_replace('{account}', $account, $path);

        return $this->client->request('POST', $path, ['json' => $body]);
    }


    /**
     * Set the fee rule for a Member Account
     */
    public function setFeeRule(string $account, ?array $body = null): array
    {
        $path = '/network/accounts/{account}/fee-rule';
        $path = str_replace('{account}', $account, $path);

        return $this->client->request('POST', $path, ['json' => $body]);
    }


    /**
     * Set up your Network
     */
    public function setupProfile(?array $body = null): array
    {
        $path = '/network/profile';

        return $this->client->request('POST', $path, ['json' => $body]);
    }


    /**
     * Restrict, suspend, or terminate a Member Account
     */
    public function updateAccount(string $account, ?array $body = null): array
    {
        $path = '/network/accounts/{account}';
        $path = str_replace('{account}', $account, $path);

        return $this->client->request('PATCH', $path, ['json' => $body]);
    }


    /**
     * Update a Network fee rule
     */
    public function updateFeeRule(string $id, ?array $body = null): array
    {
        $path = '/network/fee-rules/{id}';
        $path = str_replace('{id}', $id, $path);

        return $this->client->request('PATCH', $path, ['json' => $body]);
    }


    /**
     * Update your Network profile
     */
    public function updateProfile(?array $body = null): array
    {
        $path = '/network/profile';

        return $this->client->request('PATCH', $path, ['json' => $body]);
    }


    /**
     * Upload a KYC document for a Member Account
     */
    public function uploadDocument(string $account, ?array $body = null): array
    {
        $path = '/network/accounts/{account}/documents';
        $path = str_replace('{account}', $account, $path);

        return $this->client->request('POST', $path, ['json' => $body]);
    }

}

<?php

namespace Lomi\Tests;

use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Lomi\LomiClient;
use PHPUnit\Framework\TestCase;

class CompanyFormationsTest extends TestCase
{
    /** @var array<int, array<string, mixed>> */
    private array $history = [];

    /**
     * @param array<int, Response> $responses
     */
    private function client(array $responses): LomiClient
    {
        $this->history = [];
        $mock = new MockHandler($responses);
        $stack = HandlerStack::create($mock);
        $stack->push(Middleware::history($this->history));

        return new LomiClient('lomi_sk_test_x', [
            'base_url' => 'https://api.lomi.africa',
            'handler' => $stack,
        ]);
    }

    private function jsonResponse(array $payload, int $status = 200): Response
    {
        return new Response($status, ['Content-Type' => 'application/json'], json_encode($payload));
    }

    public function testWritesSendIdempotencyKey(): void
    {
        $formation = $this->formation('draft');
        $client = $this->client([
            $this->jsonResponse($formation, 201),
            $this->jsonResponse($formation, 200),
            $this->jsonResponse($formation, 200),
        ]);

        $client->companyFormations->create(
            ['country' => 'BJ', 'legal_form' => 'SARL'],
            'idem-create'
        );
        $client->companyFormations->submit(
            'frm_BENINFILE',
            ['signer_name' => 'Awa Dossou'],
            'idem-submit'
        );
        $client->companyFormations->createCheckout(
            'frm_BENINFILE',
            ['payout_account_name' => 'Awa Dossou'],
            'idem-pay'
        );

        $this->assertSame('POST', $this->history[0]['request']->getMethod());
        $this->assertSame(
            'https://api.lomi.africa/company-formations',
            (string) $this->history[0]['request']->getUri()
        );
        $this->assertSame('idem-create', $this->history[0]['request']->getHeaderLine('Idempotency-Key'));
        $this->assertSame(
            ['country' => 'BJ', 'legal_form' => 'SARL'],
            json_decode((string) $this->history[0]['request']->getBody(), true)
        );

        $this->assertSame(
            'https://api.lomi.africa/company-formations/frm_BENINFILE/submit',
            (string) $this->history[1]['request']->getUri()
        );
        $this->assertSame('idem-submit', $this->history[1]['request']->getHeaderLine('Idempotency-Key'));

        $this->assertSame(
            'https://api.lomi.africa/company-formations/frm_BENINFILE/checkout',
            (string) $this->history[2]['request']->getUri()
        );
        $this->assertSame('idem-pay', $this->history[2]['request']->getHeaderLine('Idempotency-Key'));
        $this->assertSame(
            ['payout_account_name' => 'Awa Dossou'],
            json_decode((string) $this->history[2]['request']->getBody(), true)
        );
    }

    public function testOmittedIdempotencyKeyIsNotInvented(): void
    {
        $client = $this->client([
            $this->jsonResponse($this->formation('draft'), 201),
        ]);

        $client->companyFormations->create(['country' => 'BJ', 'legal_form' => 'SARL']);

        $this->assertSame('', $this->history[0]['request']->getHeaderLine('Idempotency-Key'));
    }

    public function testFounderReplyAndDocumentsStayMetadata(): void
    {
        $replied = $this->formation('in_progress');
        $client = $this->client([
            $this->jsonResponse($replied),
            $this->jsonResponse($replied),
            $this->jsonResponse($replied),
            $this->jsonResponse($replied),
            $this->jsonResponse($replied),
            $this->jsonResponse($replied),
        ]);

        $got = $client->companyFormations->get('frm_BENINFILE');
        $updated = $client->companyFormations->update('frm_BENINFILE', ['draft_step' => 'people']);
        $uploaded = $client->companyFormations->uploadDocument('frm_BENINFILE', [
            'kind' => 'passport',
            'filename' => 'passport.txt',
            'mime' => 'text/plain',
            'text' => 'PASSPORT-BJ-998877',
        ]);
        $client->companyFormations->getQuote('frm_BENINFILE');
        $client->companyFormations->getRequirements(['country' => 'BJ', 'legal_form' => 'SARL']);
        $client->companyFormations->list(['limit' => 20]);

        $this->assertTrue($got['documents'][0]['encrypted']);
        $this->assertArrayNotHasKey('text', $got['documents'][0]);
        $this->assertSame('in_progress', $updated['status']);
        $this->assertSame($replied['documents'], $uploaded['documents']);

        $this->assertSame('GET', $this->history[0]['request']->getMethod());
        $this->assertSame(
            'https://api.lomi.africa/company-formations/frm_BENINFILE',
            (string) $this->history[0]['request']->getUri()
        );
        $this->assertSame('PATCH', $this->history[1]['request']->getMethod());
        $this->assertSame(
            ['draft_step' => 'people'],
            json_decode((string) $this->history[1]['request']->getBody(), true)
        );
        $this->assertSame('POST', $this->history[2]['request']->getMethod());
        $this->assertSame(
            'https://api.lomi.africa/company-formations/frm_BENINFILE/documents',
            (string) $this->history[2]['request']->getUri()
        );
        $this->assertSame(
            'PASSPORT-BJ-998877',
            json_decode((string) $this->history[2]['request']->getBody(), true)['text']
        );
        $this->assertSame('', $this->history[2]['request']->getHeaderLine('Idempotency-Key'));
        $this->assertSame(
            'https://api.lomi.africa/company-formations/frm_BENINFILE/quote',
            (string) $this->history[3]['request']->getUri()
        );
        $this->assertSame(
            'https://api.lomi.africa/company-formations/requirements?country=BJ&legal_form=SARL',
            (string) $this->history[4]['request']->getUri()
        );
        $this->assertSame(
            'https://api.lomi.africa/company-formations?limit=20',
            (string) $this->history[5]['request']->getUri()
        );
    }

    public function testListAllFollowsNextCursor(): void
    {
        $client = $this->client([
            $this->jsonResponse([
                'object' => 'list',
                'data' => [['id' => 'frm_1', 'documents' => [$this->document()]]],
                'has_more' => true,
                'next_cursor' => 'c2',
            ]),
            $this->jsonResponse([
                'object' => 'list',
                'data' => [['id' => 'frm_2', 'documents' => []]],
                'has_more' => false,
                'next_cursor' => null,
            ]),
        ]);

        $rows = $client->companyFormations->listAll(['limit' => 1]);

        $this->assertSame(['frm_1', 'frm_2'], array_column($rows, 'id'));
        $this->assertTrue($rows[0]['documents'][0]['encrypted']);
        $this->assertSame(
            'https://api.lomi.africa/company-formations?limit=1',
            (string) $this->history[0]['request']->getUri()
        );
        $this->assertSame(
            'https://api.lomi.africa/company-formations?limit=1&cursor=c2',
            (string) $this->history[1]['request']->getUri()
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function document(): array
    {
        return [
            'id' => 'doc_PASSPORT01',
            'kind' => 'passport',
            'filename' => 'passport.txt',
            'mime' => 'text/plain',
            'source' => 'uploaded',
            'encrypted' => true,
            'sha256' => 'a1b2c3',
            'signed_at' => null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formation(string $status): array
    {
        return [
            'id' => 'frm_BENINFILE',
            'status' => $status,
            'documents' => [$this->document()],
        ];
    }
}

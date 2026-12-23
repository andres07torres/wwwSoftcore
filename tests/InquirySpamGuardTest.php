<?php

namespace App\Tests;

use App\Entity\ServiceInquiry;
use App\Service\InquirySpamGuard;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;

final class InquirySpamGuardTest extends TestCase
{
    private InquirySpamGuard $guard;

    protected function setUp(): void
    {
        $this->guard = new InquirySpamGuard('test-secret-key', 'prod');
    }

    public function testRejectsFastSubmissionAndInvalidSignature(): void
    {
        $ts = 1_700_000_000;
        $sig = $this->guard->signTimestamp($ts);

        // Menos de 3 segundos: bot
        $fastRequest = new Request([], [
            '_form_ts' => (string) $ts,
            '_form_sig' => $sig,
            'js_guard' => 'verified',
        ]);
        $this->assertTrue($this->guard->isChallengeFailed($fastRequest, $ts + 1));

        // Firma alterada: bot
        $tamperedRequest = new Request([], [
            '_form_ts' => (string) $ts,
            '_form_sig' => 'invalid-signature',
            'js_guard' => 'verified',
        ]);
        $this->assertTrue($this->guard->isChallengeFailed($tamperedRequest, $ts + 10));

        // Sin js_guard: bot
        $noJsRequest = new Request([], [
            '_form_ts' => (string) $ts,
            '_form_sig' => $sig,
            'js_guard' => '',
        ]);
        $this->assertTrue($this->guard->isChallengeFailed($noJsRequest, $ts + 10));

        // Válido (>= 3s, firma correcta, js_guard verified)
        $validRequest = new Request([], [
            '_form_ts' => (string) $ts,
            '_form_sig' => $sig,
            'js_guard' => 'verified',
        ]);
        $this->assertFalse($this->guard->isChallengeFailed($validRequest, $ts + 5));
    }

    public function testDetectsSpamContent(): void
    {
        $spamName = (new ServiceInquiry())
            ->setName('Telegram https://t.me/darymarket')
            ->setEmail('spam@example.com')
            ->setService('software')
            ->setMessage('Hola');
        $this->assertTrue($this->guard->isSpamContent($spamName));

        $spamMessage = (new ServiceInquiry())
            ->setName('Bot User')
            ->setEmail('spam@example.com')
            ->setService('software')
            ->setMessage('Visita https://a.com https://b.com https://c.com');
        $this->assertTrue($this->guard->isSpamContent($spamMessage));

        $legit = (new ServiceInquiry())
            ->setName('Carlos Torres')
            ->setEmail('carlos@empresa.com')
            ->setCompany('Empresa S.A.')
            ->setService('software')
            ->setMessage('Necesitamos desarrollar una API REST en Symfony.');
        $this->assertFalse($this->guard->isSpamContent($legit));
    }
}

<?php

namespace App\Service;

use App\Entity\ServiceInquiry;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;

final readonly class InquirySpamGuard
{
    private const int MIN_SUBMIT_SECONDS = 3;
    private const int MAX_FORM_AGE_SECONDS = 86400;

    public function __construct(
        #[Autowire('%kernel.secret%')]
        private string $appSecret,
        #[Autowire('%kernel.environment%')]
        private string $environment,
    ) {
    }

    public function signTimestamp(int $timestamp): string
    {
        return hash_hmac('sha256', (string) $timestamp, $this->appSecret);
    }

    public function isHoneypotTriggered(Request $request): bool
    {
        return '' !== trim((string) $request->request->get('website_url'))
            || '' !== trim((string) $request->request->get('fax_number'));
    }

    public function isChallengeFailed(Request $request, ?int $now = null): bool
    {
        if ('test' === $this->environment && !$request->request->has('_form_ts') && !$request->request->has('js_guard')) {
            return false;
        }

        if ('verified' !== (string) $request->request->get('js_guard')) {
            return true;
        }

        $rawTs = (string) $request->request->get('_form_ts');
        $sig = (string) $request->request->get('_form_sig');

        if (!ctype_digit($rawTs) || '' === $sig) {
            return true;
        }

        $timestamp = (int) $rawTs;
        if (!hash_equals($this->signTimestamp($timestamp), $sig)) {
            return true;
        }

        $currentTime = $now ?? time();
        $elapsed = $currentTime - $timestamp;

        return $elapsed < self::MIN_SUBMIT_SECONDS || $elapsed > self::MAX_FORM_AGE_SECONDS;
    }

    public function isSpamContent(ServiceInquiry $inquiry): bool
    {
        $urlInTextPattern = '/(?:https?:\/\/|www\.|t\.me\/)/i';

        if (1 === preg_match($urlInTextPattern, $inquiry->getName())) {
            return true;
        }

        $company = $inquiry->getCompany() ?? '';
        if ('' !== $company && 1 === preg_match($urlInTextPattern, $company)) {
            return true;
        }

        $message = $inquiry->getMessage();
        if (1 === preg_match('/t\.me\//i', $message)) {
            return true;
        }

        $urlCount = preg_match_all('/https?:\/\//i', $message);
        if (false !== $urlCount && $urlCount >= 3) {
            return true;
        }

        return false;
    }
}

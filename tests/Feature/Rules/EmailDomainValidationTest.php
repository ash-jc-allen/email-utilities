<?php

declare(strict_types=1);

namespace AshAllenDesign\EmailUtilities\Tests\Feature\Rules;

use AshAllenDesign\EmailUtilities\Rules\EmailDomainIs;
use AshAllenDesign\EmailUtilities\Rules\EmailDomainIsNot;
use AshAllenDesign\EmailUtilities\Tests\Feature\TestCase;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;

class EmailDomainValidationTest extends TestCase
{
    #[TestWith(['not-an-email'])]
    #[TestWith(['@example.com'])]
    #[TestWith(['hello@'])]
    #[TestWith([['hello@example.com']])]
    #[Test]
    public function domain_rules_fail_gracefully_without_bail(mixed $value): void
    {
        foreach ([new EmailDomainIs(['example.com']), new EmailDomainIsNot(['example.com'])] as $rule) {
            $validator = Validator::make(
                ['email' => $value],
                ['email' => ['required', 'email', $rule]],
            );

            $this->assertTrue($validator->fails());
            $this->assertArrayHasKey('Email', $validator->failed()['email']);
            $this->assertArrayHasKey($rule::class, $validator->failed()['email']);
        }
    }

    #[Test]
    public function a_quoted_local_part_cannot_bypass_a_blocked_domain(): void
    {
        $validator = Validator::make(
            ['email' => '"hello@world"@example.com'],
            ['email' => ['bail', 'required', 'email', new EmailDomainIsNot(['example.com'])]],
        );

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey(EmailDomainIsNot::class, $validator->failed()['email']);
    }
}

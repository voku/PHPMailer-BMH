<?php

declare(strict_types=1);

namespace Test\BounceMailHandler;

use BounceMailHandler\BounceMailHandler;

/**
 * Real delivery reports of another project (Sisimai) with the reasons that it finds.
 *
 * @internal
 */
final class SisimaiTest extends \PHPUnit\Framework\TestCase
{
    const DIRECTORY = __DIR__ . '/fixtures/sisimai/';

    /**
     * Reasons that say nothing about the recipient, or only something temporary.
     */
    const OTHER_REASONS = [
        'authfailure',
        'badreputation',
        'blocked',
        'contenterror',
        'emailtoolarge',
        'expired',
        'failedstarttls',
        'mailboxfull',
        'mailererror',
        'networkerror',
        'norelaying',
        'notcompliantrfc',
        'onhold',
        'policyviolation',
        'ratelimited',
        'rejected',
        'requireptr',
        'securityerror',
        'spamdetected',
        'syntaxerror',
        'systemerror',
        'systemfull',
        'virusdetected',
    ];

    public function testDeliveryReports()
    {
        $expected = require self::DIRECTORY . 'expected.php';
        $results = $this->readDeliveryReports();

        static::assertCount(319, $expected);
        static::assertSame(\array_keys($expected), \array_keys($results));

        foreach ($expected as $mail => $values) {
            static::assertSame([$values[1], $values[2]], [$results[$mail]['rule_no'], $results[$mail]['remove']], $mail);
        }
    }

    public function testOtherReasonsDoNotRemoveTheRecipient()
    {
        $results = $this->readDeliveryReports();
        $removed = [];
        $count = 0;

        foreach (require self::DIRECTORY . 'expected.php' as $mail => $values) {
            if (\in_array($values[0], self::OTHER_REASONS, true)) {
                ++$count;

                if ($results[$mail]['remove'] !== 0) {
                    $removed[$mail] = \trim((string) \preg_replace('/\s+/', ' ', $results[$mail]['diagnostic_code']));
                }
            }
        }

        static::assertSame(181, $count);

        // the answer of the server says that there is no such user
        static::assertSame([
            'lhost-postfix-01' => 'x-unix; procmail: Couldn\'t create "/var/spool/mail/neko" id: r.example.org: No such user',
            'rfc3464-01'       => 'SMTP; 550 5.1.1 <userunknown@bouncehammer.jp>... User Unknown',
        ], $removed);
    }

    /**
     * @return array<string, array> the result of "bmhDSNRules()" for each mail
     */
    private function readDeliveryReports(): array
    {
        $file = (string) \realpath(self::DIRECTORY . 'delivery-reports.mbox');
        $home = \getenv('HOME') . \DIRECTORY_SEPARATOR;

        // imap_open() only opens local files below the home directory
        static::assertSame(0, \strpos($file, $home), 'Mailbox must be under home directory: ' . $home);

        \preg_match_all('/^X-Sample: (.+)\.eml$/m', (string) \file_get_contents($file), $mails);

        $results = [];
        $bmh = new BounceMailHandler();
        $bmh->testMode = true;
        $bmh->actionFunction = static function () {
            return true;
        };
        $bmh->customDSNRulesCallback = static function ($result) use (&$results) {
            $results[] = $result;

            return $result;
        };

        \ob_start();
        $isOpen = $bmh->openLocal(\substr($file, \strlen($home)));
        $isProcessed = $isOpen && $bmh->processMailbox();
        \ob_end_clean();
        // some of the mails have broken MIME parts, do not print a notice for each of them at the end
        \imap_errors();

        static::assertTrue($isProcessed);
        static::assertCount(\count($mails[1]), $results);

        return (array) \array_combine($mails[1], $results);
    }
}

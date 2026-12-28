<?php

declare(strict_types=1);

namespace Test\BounceMailHandler;

use BounceMailHandler\BounceMailHandler;

/**
 * Real bounces of another project (Sisimai), what it finds in them is the target for our results.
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

    /**
     * Reasons that are not compared: Sisimai is not sure about them ("filtered", "undefined") or they are no bounce of an address.
     */
    const UNCOMPARED_REASONS = [
        'delivered',
        'feedback',
        'filtered',
        'suspend',
        'undefined',
        'vacation',
    ];

    /**
     * Dead for Sisimai, but not removed by us.
     */
    const KEPT_ON_PURPOSE = [
        'lhost-domino-02'          => 'only Japanese text',
        'lhost-dragonfly-04'       => 'the address is a postmaster in a sentence',
        'lhost-dragonfly-16'       => 'no clear code: 521 5.3.2 System not accepting network messages',
        'lhost-exim-31'            => 'no clear text: the account or domain may not exist, they may be blacklisted',
        'lhost-messagingserver-05' => 'no clear code: 5.4.4, the text stands in the Status',
        'lhost-notes-02'           => 'only Japanese text',
        'lhost-opensmtpd-12'       => 'the notice says that it is only a temporary failure',
        'lhost-outlook-03'         => 'no clear text: the domain is not reachable',
        'lhost-postfix-05'         => 'temporary code 450 4.1.1',
        'lhost-sendmail-17'        => 'no clear text: 551 not our user',
        'lhost-trendmicro-02'      => 'no reason in the text',
        'lhost-trendmicro-03'      => 'no reason in the text',
        'lhost-verizon-01'         => 'the address only stands in the original mail',
        'lhost-x5-01'              => 'the address is not in the part that we read',
        'rfc3464-06'               => 'the text is not in the part that we read',
        'rhost-aol-06'             => 'no clear text: malformed or unexpected name server reply',
        'rhost-google-02'          => 'the text is not in the part that we read',
        'rhost-outlook-03'         => 'no clear text: the domain is not reachable',
    ];

    /**
     * Another reason for Sisimai, but removed by us: the answer of the server says that there is no such user.
     */
    const REMOVED_ON_PURPOSE = [
        'lhost-postfix-01' => 'procmail: Couldn\'t create "/var/spool/mail/neko" id: r.example.org: No such user',
        'rfc3464-01'       => '550 5.1.1 <userunknown@bouncehammer.jp>... User Unknown',
    ];

    /**
     * Sisimai cuts one character off the address.
     */
    const OTHER_ADDRESS = [
        'lhost-apachejames-01' => '000000000000@vtext.example.com',
        'lhost-mxlogic-01'     => 'kijitora@example.co.jp',
        'lhost-mxlogic-02'     => 'kijitora@example.jp',
        'lhost-mxlogic-03'     => 'kijitora@example.co.jp',
    ];

    /**
     * @var array<string, array>|null
     */
    private static $results;

    public function testDeadRecipientsAreRemoved()
    {
        $kept = [];
        $count = 0;

        foreach (require self::DIRECTORY . 'sisimai.php' as $mail => $recipients) {
            if ($this->returnedRecipient($mail, $recipients)[3]) {
                ++$count;

                if ($this->results()[$mail]['remove'] !== 1) {
                    $kept[] = $mail;
                }
            }
        }

        \sort($kept);

        static::assertSame(190, $count);
        static::assertSame(\array_keys(self::KEPT_ON_PURPOSE), $kept);
    }

    public function testOtherReasonsDoNotRemoveTheRecipient()
    {
        $removed = [];
        $count = 0;

        foreach (require self::DIRECTORY . 'sisimai.php' as $mail => $recipients) {
            list(, , $reason, $isDead) = $this->returnedRecipient($mail, $recipients);

            if ($isDead || \in_array($reason, self::UNCOMPARED_REASONS, true)) {
                continue;
            }

            ++$count;
            // each reason is in one of the lists, or Sisimai finds nothing, or a domain accepts no mail but the code is temporary
            static::assertContains($reason, \array_merge(['', 'notaccept'], self::OTHER_REASONS), $mail);

            if ($this->results()[$mail]['remove'] !== 0) {
                $removed[] = $mail;
            }
        }

        static::assertSame(365, $count);
        static::assertSame(\array_keys(self::REMOVED_ON_PURPOSE), $removed);
    }

    public function testTheRightAddressIsRemoved()
    {
        $other = [];

        foreach (require self::DIRECTORY . 'sisimai.php' as $mail => $recipients) {
            $result = $this->results()[$mail];
            $addresses = [];

            foreach ($recipients as $recipient) {
                $addresses[] = \strtolower(\trim($recipient[0]));
                $addresses[] = \strtolower(\trim($recipient[1]));
            }

            if ($result['remove'] === 1 && ($result['email'] === '' || !\in_array(\strtolower($result['email']), $addresses, true))) {
                $other[$mail] = $result['email'];
            }
        }

        static::assertSame(self::OTHER_ADDRESS, $other);
    }

    public function testRulesOfAllMails()
    {
        $expected = require self::DIRECTORY . 'expected.php';

        static::assertCount(630, $expected);
        static::assertSame(\array_keys($expected), \array_keys($this->results()));
        static::assertSame(\array_keys($expected), \array_keys(require self::DIRECTORY . 'sisimai.php'));

        foreach ($expected as $mail => $values) {
            $result = $this->results()[$mail];

            static::assertSame($values, [$result['rule_no'], $result['remove']], $mail);
        }
    }

    /**
     * @return array [address, alias, reason, hard bounce] of the recipient that we return, else of the first one
     */
    private function returnedRecipient(string $mail, array $recipients): array
    {
        $email = \strtolower($this->results()[$mail]['email']);

        foreach ($recipients as $recipient) {
            if ($email !== '' && \in_array($email, [\strtolower(\trim($recipient[0])), \strtolower(\trim($recipient[1]))], true)) {
                return $recipient;
            }
        }

        return $recipients[0] ?? ['', '', '', false];
    }

    /**
     * @return array<string, array> the result of the rules for each mail
     */
    private function results(): array
    {
        if (self::$results === null) {
            self::$results = $this->readMails('delivery-reports.mbox') + $this->readMails('other-bounces.mbox');
        }

        return self::$results;
    }

    /**
     * @return array<string, array>
     */
    private function readMails(string $fileName): array
    {
        $file = (string) \realpath(self::DIRECTORY . $fileName);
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
        $bmh->customDSNRulesCallback = $bmh->customBodyRulesCallback = static function ($result) use (&$results) {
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

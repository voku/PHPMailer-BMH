<?php

use BounceMailHandler\BounceMailHandler;

/**
 * Tests with a real IMAP server that no message is deleted or moved against the settings.
 *
 * Only mailboxes with the prefix "bmhsafety_" are changed. "globalDelete()" works on all mailboxes of the account,
 * so all dates that are used here are from the nineties, older than every other message of the test account.
 *
 * @internal
 */
final class MailboxSafetyTest extends \PHPUnit\Framework\TestCase
{
    const SERVER = '{127.0.0.1:143/imap/notls}';

    const PREFIX = 'bmhsafety_';

    const WORK = 'bmhsafety_work';

    const SOFT = 'bmhsafety_soft';

    const HARD = 'bmhsafety_hard';

    const UNPROCESSED = 'bmhsafety_unprocessed';

    // is created as "bmhsafety_&-APw-", so moving a message to this name fails
    const BROKEN = 'bmhsafety_&APw-';

    const OLD = '01-Jan-1990 12:00:00 +0000';

    const NEWER = '01-Jan-1996 12:00:00 +0000';

    /**
     * @var string
     */
    private $output = '';

    /**
     * @var array<string, mixed> the "$remove" parameter of the action function by subject
     */
    private $remove = [];

    /**
     * @var resource|\IMAP\Connection own connection of the test, without an opened mailbox
     */
    private $link;

    protected function setUp(): void
    {
        $this->link = \imap_open(self::SERVER, 'testuser', 'applesauce', OP_HALFOPEN);
        $this->deleteMailboxes();
    }

    protected function tearDown(): void
    {
        $this->deleteMailboxes();
        \imap_close($this->link);
        \imap_errors();
    }

    public function testTestModeDoesNotRunTheGlobalDelete()
    {
        $this->createMailbox(self::WORK, ['old' => self::OLD, 'newer' => self::NEWER, 'marked' => self::OLD]);
        $before = $this->mailboxes();

        $bmh = $this->handler(['testMode' => true, 'deleteMsgDate' => '1995-01-01']);
        static::assertTrue($this->process($bmh));

        static::assertSame($before, $this->mailboxes());
    }

    public function testTestModeProtectsThePublicMethods()
    {
        $this->createMailbox(self::WORK, ['old' => self::OLD, 'newer' => self::NEWER, 'marked' => self::NEWER]);
        $before = $this->mailboxes();

        $bmh = $this->handler(['testMode' => true, 'deleteMsgDate' => '1995-01-01']);
        $result = $this->call([$bmh, 'globalDelete']);
        static::assertSame($before, $this->mailboxes(), 'globalDelete');
        static::assertFalse($result);

        // the return values are the same as without the test mode
        static::assertTrue($bmh->mailboxExist(self::SOFT));
        static::assertFalse($bmh->mailboxExist(self::SOFT, false));
        static::assertFalse($bmh->mailboxExist(self::WORK));
        static::assertSame($before, $this->mailboxes(), 'mailboxExist');
    }

    public function testTestModeNeverChangesTheMailbox()
    {
        $this->createBounces();
        $before = $this->mailboxes();
        static::assertSame(['soft', 'hard', 'plain', 'marked [deleted]'], $before[self::WORK]);

        foreach ($this->settings() as $settings) {
            static::assertTrue($this->process($this->handler(['testMode' => true] + $settings)));
            static::assertSame($before, $this->mailboxes(), \json_encode($settings));
        }
    }

    public function testTestModeSwitchedOnAfterOpeningTheMailbox()
    {
        $this->createBounces();
        $before = $this->mailboxes();

        $bmh = $this->handler(['moveUnprocessed' => true]);
        $this->call([$bmh, 'openMailbox']);
        $bmh->testMode = true;
        static::assertTrue($this->call([$bmh, 'processMailbox']));
        static::assertSame($before, $this->mailboxes(), 'processMailbox');

        $bmh = $this->handler([]);
        $this->call([$bmh, 'openMailbox']);
        $bmh->testMode = true;
        $this->call(static function () use ($bmh) {
            return $bmh->processBounce(3, 'BODY', 4);
        });
        unset($bmh); // closes the mailbox
        static::assertSame($before, $this->mailboxes(), 'processBounce');
    }

    public function testTestModeSwitchedOnAfterOpeningALocalMailbox()
    {
        // a relative path is relative to the home directory
        $file = \realpath(__DIR__) . '/' . self::PREFIX . 'local';
        $path = \substr($file, \strlen((string) \getenv('HOME')) + 1);
        $mail = "From a@example.com Mon Jan  1 12:00:00 1990\nFrom: a@example.com\nSubject: plain\n%s\nhello\n\n";
        $content = \sprintf($mail, '') . \sprintf($mail, "X-Status: D\n");

        try {
            \file_put_contents($file, $content);
            $bmh = $this->handler([]);
            static::assertTrue($this->call([$bmh, 'openLocal'], $path));
            $bmh->testMode = true;
            static::assertTrue($this->call([$bmh, 'processMailbox']));
            static::assertStringContainsString('Read: 2 messages', $this->output);
            // the first opening already adds "O" (old), but no message is marked as read ("R") or purged
            \preg_match_all('/^(?:Subject|Status|X-Status): \S+/m', (string) \file_get_contents($file), $matches);
            static::assertSame(['Subject: plain', 'Status: O', 'Subject: plain', 'Status: O', 'X-Status: D'], $matches[0]);

            // nothing is processed if the mailbox cannot be opened read-only
            $bmh = $this->handler([]);
            static::assertTrue($this->call([$bmh, 'openLocal'], $path));
            $bmh->testMode = true;
            \unlink($file);
            static::assertFalse($this->call([$bmh, 'processMailbox']));
            static::assertStringContainsString('Cannot reopen the mailbox read-only', $bmh->errorMessage);
        } finally {
            unset($bmh);
            @\unlink($file);
        }
    }

    public function testMissingMailboxIsNotReportedAsOpened()
    {
        foreach ([false, true] as $testMode) {
            $bmh = $this->handler(['testMode' => $testMode]);

            static::assertFalse($this->call([$bmh, 'openMailbox']));
            static::assertStringNotContainsString('Connected to', $this->output);
            static::assertStringContainsString('Cannot create imap connection', $bmh->errorMessage);

            static::assertFalse($this->call([$bmh, 'processMailbox']));
            static::assertStringContainsString('Cannot create imap connection', $bmh->errorMessage);
        }
        static::assertSame([], $this->mailboxes());
    }

    public function testMessageRemovedByAnotherClientDoesNotHideTheNextOne()
    {
        $this->createMailbox(self::WORK, ['soft' => self::OLD, 'hard' => self::OLD, 'plain' => self::OLD, 'last' => self::OLD]);

        $subjects = [];
        $bmh = $this->handler(['purgeUnprocessed' => true]);
        $bmh->actionFunction = static function ($msgnum, $bounceType, $email, $subject) use (&$subjects) {
            $subjects[] = $subject;
            if ($subject === 'soft') {
                $link = \imap_open(self::SERVER . self::WORK, 'testuser', 'applesauce');
                \imap_delete($link, '1:2');
                \imap_close($link, CL_EXPUNGE);
            }
        };

        static::assertTrue($this->process($bmh));
        static::assertSame(['soft', 'plain', 'last'], $subjects);
        static::assertSame([self::WORK => []], $this->mailboxes());
        static::assertStringContainsString('Read: 3 messages', $this->output);
    }

    public function testNothingIsPurgedIfNothingWasMarked()
    {
        $this->createBounces();

        static::assertTrue($this->process($this->handler(['disableDelete' => true])));

        $expected = ['soft [seen]', 'hard [seen]', 'plain [seen]', 'marked [seen] [deleted]'];
        static::assertSame([self::WORK => $expected], $this->mailboxes());
    }

    public function testMoveSoftOnly()
    {
        $this->createBounces();

        $result = $this->process($this->handler(['moveSoft' => true]));

        static::assertSame([self::SOFT => ['soft [seen]'], self::WORK => ['plain [seen]']], $this->mailboxes());
        static::assertTrue($result);
        static::assertStringContainsString('1 messages deleted', $this->output);
        static::assertStringContainsString('1 messages moved', $this->output);
    }

    public function testCombinationsOfTheSettings()
    {
        foreach ($this->settings() as $settings) {
            $noDelete = $settings['disableDelete'] || $settings['moveHard'];
            $expected = [self::WORK => []];
            $deleted = 0;

            $target = ['soft' => $noDelete ? self::WORK : null, 'hard' => $noDelete ? self::WORK : null, 'plain' => self::WORK];
            if ($settings['moveSoft']) {
                $target['soft'] = self::SOFT;
            }
            if ($settings['moveHard']) {
                $target['hard'] = self::HARD;
            }
            if ($settings['moveUnprocessed']) {
                $target['plain'] = self::UNPROCESSED;
            } elseif ($settings['purgeUnprocessed'] && !$noDelete) {
                $target['plain'] = null;
            }
            foreach ($target as $subject => $mailbox) {
                if ($mailbox === null) {
                    ++$deleted;
                } else {
                    // e.g. not marked as deleted
                    $expected[$mailbox][] = $subject . ' [seen]';
                }
            }
            \ksort($expected);

            $this->deleteMailboxes();
            $this->createMailbox(self::WORK, ['soft' => self::OLD, 'hard' => self::OLD, 'plain' => self::OLD]);
            $message = \json_encode($settings);
            static::assertTrue($this->process($this->handler($settings)), $message);
            static::assertSame($expected, $this->mailboxes(), $message);
            static::assertStringContainsString($deleted . ' messages deleted', $this->output, $message);
            static::assertStringContainsString(($settings['moveSoft'] + $settings['moveHard']) . ' messages moved', $this->output, $message);
        }
    }

    public function testFailedMoveKeepsTheMessage()
    {
        $this->createBounces();

        $bmh = $this->handler([
            'moveSoft'         => true,
            'softMailbox'      => self::BROKEN,
            'moveUnprocessed'  => true,
            'unprocessedBox'   => self::BROKEN,
            'purgeUnprocessed' => true,
        ]);
        $result = $this->process($bmh);

        static::assertSame(['soft [seen]', 'plain [seen]', 'marked [seen]'], $this->mailboxes()[self::WORK]);
        static::assertFalse($result);
        static::assertStringContainsString('Msg #1 could not be moved to ' . self::BROKEN, $this->output);
        static::assertStringContainsString('Msg #3 could not be moved to ' . self::BROKEN, $this->output);
        static::assertStringContainsString('1 messages deleted', $this->output);
        static::assertStringContainsString('0 messages moved', $this->output);
        static::assertSame('Msg #4 could not be moved to ' . self::BROKEN, $bmh->errorMessage);
    }

    public function testRefusedOperationsAreNotReportedAsSuccessful()
    {
        $this->createMailbox(self::WORK, ['soft' => self::OLD, 'hard' => self::OLD]);
        $before = $this->mailboxes();

        // the server refuses all changes, because the mailbox is still opened read-only
        $bmh = $this->handler(['testMode' => true, 'moveSoft' => true]);
        $this->call([$bmh, 'openMailbox']);
        $bmh->testMode = false;
        static::assertFalse($this->call([$bmh, 'processMailbox']));

        static::assertSame($before, $this->mailboxes());
        static::assertSame('Msg #2 could not be deleted', $bmh->errorMessage);
        static::assertStringContainsString('0 messages deleted', $this->output);
        static::assertStringContainsString('0 messages moved', $this->output);
    }

    public function testBouncesAreKeptIfGmailCannotMoveThem()
    {
        $expected = [
            'moveSoft' => ['soft [seen]'],
            'moveHard' => ['soft [seen]', 'hard [seen]'],
        ];

        foreach ($expected as $setting => $messages) {
            $this->deleteMailboxes();
            $this->createMailbox(self::WORK, ['soft' => self::OLD, 'hard' => self::OLD]);

            // the first call only switches the moving off, the server does not exist
            $bmh = $this->handler([$setting => true, 'mailhost' => 'gmail.invalid']);
            static::assertFalse($this->call([$bmh, 'openMailbox']), $setting);
            static::assertFalse($bmh->{$setting}, $setting);
            $bmh->mailhost = '127.0.0.1';
            static::assertTrue($this->process($bmh), $setting);

            static::assertSame([self::WORK => $messages], $this->mailboxes(), $setting);
            static::assertSame(0, $this->remove['soft'], $setting);
        }
    }

    public function testGlobalDelete()
    {
        $messages = ['old' => self::OLD, 'newer' => self::NEWER, 'marked' => self::NEWER];
        $this->createMailbox(self::WORK, $messages);
        $this->createMailbox(self::PREFIX . 'Sent', $messages);
        $this->createMailbox(self::BROKEN, $messages);
        $before = $this->mailboxes();
        $inbox = \imap_status($this->link, self::SERVER . 'INBOX', SA_MESSAGES);

        // the result depends on the other mailboxes of the account, the INBOX fixture has a message with a wrong size
        $this->call([$this->handler(['deleteMsgDate' => '1995-01-01']), 'globalDelete']);

        $after = $this->mailboxes();
        static::assertSame(['newer', 'marked [deleted]'], $after[self::WORK]);
        static::assertSame($before[self::PREFIX . 'Sent'], $after[self::PREFIX . 'Sent']);
        static::assertSame($before[self::BROKEN], $after[self::BROKEN]);
        static::assertStringContainsString('Skipped by global delete, unsupported mailbox name: ' . self::BROKEN, $this->output);
        static::assertStringNotContainsString('failed for mailbox: ' . self::PREFIX, $this->output);
        static::assertEquals($inbox, \imap_status($this->link, self::SERVER . 'INBOX', SA_MESSAGES));
    }

    public function testGlobalDeleteIsCalledByOpenMailbox()
    {
        $this->createMailbox(self::WORK, ['old' => self::OLD, 'newer' => self::NEWER]);

        static::assertTrue($this->call([$this->handler(['deleteMsgDate' => '1995-01-01']), 'openMailbox']));

        static::assertSame(['newer'], $this->mailboxes()[self::WORK]);
    }

    public function testGlobalDeleteRefusesInvalidDates()
    {
        $this->createMailbox(self::WORK, ['old' => self::OLD, 'marked' => self::NEWER]);
        $before = $this->mailboxes();

        // mktime() would turn all of them into a real date after 1990
        $dates = ['', ' ', 'abc', '0000-00-00', '1995-02-30', '1994-13-45', '95-01-01', '1995-01', '01-01-1995', '1995-01-01-01', '1995-01-01 foo'];
        foreach ($dates as $date) {
            $bmh = $this->handler(['deleteMsgDate' => $date]);
            $result = $this->call([$bmh, 'globalDelete']);
            static::assertSame($before, $this->mailboxes(), $date);
            static::assertFalse($result, $date);
            static::assertStringContainsString('Invalid date for global delete', $bmh->errorMessage, $date);
        }

        // a valid date, but not a short form of 1995
        $this->call([$this->handler(['deleteMsgDate' => '0095-01-01']), 'globalDelete']);
        static::assertSame($before, $this->mailboxes(), '0095-01-01');
    }

    /**
     * @return array<int, array<string, bool>> all combinations
     */
    private function settings(): array
    {
        $names = ['moveSoft', 'moveHard', 'disableDelete', 'moveUnprocessed', 'purgeUnprocessed'];
        $settings = [];
        for ($i = 0; $i < 32; ++$i) {
            foreach ($names as $bit => $name) {
                $settings[$i][$name] = ($i >> $bit & 1) === 1;
            }
        }

        return $settings;
    }

    private function handler(array $settings): BounceMailHandler
    {
        $bmh = new BounceMailHandler();
        $settings += [
            'mailhost'        => '127.0.0.1',
            'mailboxUserName' => 'testuser',
            'mailboxPassword' => 'applesauce',
            'boxname'         => self::WORK,
            'softMailbox'     => self::SOFT,
            'hardMailbox'     => self::HARD,
            'moveUnprocessed' => false,
            'unprocessedBox'  => self::UNPROCESSED,
            'actionFunction'  => function ($msgnum, $bounceType, $email, $subject, $xheader, $remove) {
                $this->remove[$subject] = $remove;
            },
        ];
        foreach ($settings as $name => $value) {
            $bmh->{$name} = $value;
        }

        return $bmh;
    }

    private function process(BounceMailHandler $bmh): bool
    {
        static::assertTrue($this->call([$bmh, 'openMailbox']));

        return $this->call([$bmh, 'processMailbox']);
    }

    /**
     * @return mixed
     */
    private function call(callable $callable, ...$arguments)
    {
        \ob_start();

        try {
            return @$callable(...$arguments);
        } finally {
            $this->output = (string) \ob_get_clean();
            \imap_errors();
        }
    }

    private function createBounces()
    {
        $this->createMailbox(self::WORK, ['soft' => self::OLD, 'hard' => self::OLD, 'plain' => self::OLD, 'marked' => self::OLD]);
    }

    /**
     * @param array<string, string> $messages subject => date, "marked" is already marked as deleted
     */
    private function createMailbox(string $mailbox, array $messages)
    {
        $status = ['soft' => '5.2.2 Over quota', 'hard' => '5.1.1 User unknown'];

        static::assertTrue(\imap_createmailbox($this->link, self::SERVER . $mailbox));
        foreach ($messages as $subject => $date) {
            $mail = ['From: a@example.com', 'To: b@example.com', 'Subject: ' . $subject, 'MIME-Version: 1.0'];
            if (isset($status[$subject])) {
                $mail = \array_merge($mail, [
                    'Content-Type: multipart/report; report-type=delivery-status; boundary="B"',
                    '',
                    '--B',
                    'Content-Type: text/plain',
                    '',
                    'failed',
                    '--B',
                    'Content-Type: message/delivery-status',
                    '',
                    'Reporting-MTA: dns; mx.example.com',
                    '',
                    'Final-Recipient: rfc822; user@example.com',
                    'Action: failed',
                    'Status: ' . \substr($status[$subject], 0, 5),
                    'Diagnostic-Code: smtp; 550 ' . $status[$subject],
                    '',
                    '--B--',
                    '',
                ]);
            } else {
                $mail = \array_merge($mail, ['Content-Type: text/plain', '', 'hello', '']);
            }
            $flags = $subject === 'marked' ? '\\Deleted' : '';
            static::assertTrue(\imap_append($this->link, self::SERVER . $mailbox, \implode("\r\n", $mail), $flags, $date));
        }
    }

    /**
     * @return array<string, string[]> subjects and flags of the messages in all mailboxes of this test
     */
    private function mailboxes(): array
    {
        $mailboxes = [];
        $names = $this->mailboxNames();
        \sort($names);
        $link = \imap_open(self::SERVER, 'testuser', 'applesauce', OP_HALFOPEN);
        foreach ($names as $name) {
            static::assertTrue(\imap_reopen($link, self::SERVER . $name, OP_READONLY));
            $mailboxes[$name] = [];
            for ($i = 1, $count = \imap_num_msg($link); $i <= $count; ++$i) {
                $overview = \imap_fetch_overview($link, (string) $i)[0];
                $mailboxes[$name][] = $overview->subject
                                      . ($overview->seen ? ' [seen]' : '')
                                      . ($overview->flagged ? ' [flagged]' : '')
                                      . ($overview->deleted ? ' [deleted]' : '');
            }
        }
        \imap_close($link);

        return $mailboxes;
    }

    /**
     * @return string[]
     */
    private function mailboxNames(): array
    {
        $names = [];
        foreach (\imap_list($this->link, self::SERVER, self::PREFIX . '*') ?: [] as $name) {
            $names[] = (string) \substr($name, (int) \strpos($name, '}') + 1);
        }

        return $names;
    }

    private function deleteMailboxes()
    {
        foreach ($this->mailboxNames() as $name) {
            \imap_deletemailbox($this->link, self::SERVER . $name);
        }
    }
}

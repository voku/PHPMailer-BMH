<?php

use BounceMailHandler\BounceMailHandler;

/**
 * @group functional
 *
 * @internal
 */
final class MultipleMessageTest extends \PHPUnit\Framework\TestCase
{
    public function testProcessMailbox()
    {
        $testData = [
            // 'filename' => array(
            //     $fetched, $processed, $unprocessed, $deleted, $moved,
            // ),

            // @todo review
            'bouncehammer/17-messages.eml' => [
                37,
                27,
                10,
                27,
                0,
            ],
            // @todo review
            'bouncehammer/double-messages.eml' => [
                2,
                2,
                0,
                2,
                0,
            ],
        ];

        $bmh = new BounceMailHandler();
        $bmh->testMode = true;

        foreach ($testData as $testFile => $expected) {
            list($fetched, $processed, $unprocessed, $deleted, $moved) = $expected;

            \ob_start();
            $rc = $bmh->openLocal($this->getMailboxPath(__DIR__ . '/fixtures/' . $testFile));
            \ob_end_clean();

            static::assertTrue($rc, $testFile . ': openLocal');

            $bmh->actionFunction =
                static function ($msgnum, $bounceType, $email, $subject, $xheader, $remove, $ruleNo, $ruleCat, $totalFetched, $body) use ($expected) {
                    return $remove === true || $remove === 1;
                };

            \ob_start();
            $rc = $bmh->processMailbox();
            $output = \ob_get_contents();
            \ob_end_clean();

            static::assertTrue($rc, $testFile . ': processMailbox');

            \preg_match('/Read: ([0-9]+) messages/', $output, $matches);
            static::assertSame((string) $fetched, $matches[1], $testFile . ': messages read');

            \preg_match('/([0-9]+) action taken/', $output, $matches);
            static::assertSame((string) $processed, $matches[1], $testFile . ': action taken');

            \preg_match('/([0-9]+) no action taken/', $output, $matches);
            static::assertSame((string) $unprocessed, $matches[1], $testFile . ': no action taken');

            \preg_match('/([0-9]+) messages deleted/', $output, $matches);
            static::assertSame((string) $deleted, $matches[1], $testFile . ': messages deleted');

            \preg_match('/([0-9]+) messages moved/', $output, $matches);
            static::assertSame((string) $moved, $matches[1], $testFile . ': messages moved');
        }
    }

    protected function getMailboxPath($localMailboxPath)
    {
        if (!\file_exists($localMailboxPath)) {
            throw new \Exception('Local mailbox doesn\'t exist: ' . $localMailboxPath);
        }

        $localMailboxPath = \realpath($localMailboxPath);

        $homeDirectory = \getenv('HOME');
        if (\strncmp($localMailboxPath, $homeDirectory . \DIRECTORY_SEPARATOR, \strlen($homeDirectory) + 1)) {
            throw new \Exception('Mailbox must be under home directory: ' . $homeDirectory);
        }

        return \substr($localMailboxPath, \strlen($homeDirectory) + 1);
    }
}

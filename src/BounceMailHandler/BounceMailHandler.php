<?php

declare(strict_types=1);

/**
 * Bounce Mail Handler (formerly known as BMH and PHPMailer-BMH)
 *
 * @copyright 2008-2009 Andry Prevost. All Rights Reserved.
 * @copyright 2011-2012 Anthon Pang.
 * @copyright 2015-2019 Lars Moelleken.
 * @license   GPL
 */
namespace BounceMailHandler;

use function bmhBodyRules;
use function bmhDSNRules;
use const CL_EXPUNGE;
use const CP_UID;
use const FT_UID;
use const LATT_NOSELECT;
use const OP_HALFOPEN;
use const OP_READONLY;
use const SE_UID;

/**
 * BounceMailHandler class
 *
 * BounceMailHandler is a PHP program to check your IMAP/POP3 inbox and
 * delete all 'hard' bounced emails. It features a callback function where
 * you can create a custom action. This provides you the ability to write
 * a script to match your database records and either set inactive or
 * delete records with email addresses that match the 'hard' bounce results.
 */
class BounceMailHandler
{
    const SECONDS_TIMEOUT = 6000;

    const VERBOSE_DEBUG = 3; // detailed report plus debug info

    const VERBOSE_QUIET = 0; // suppress output

    const VERBOSE_REPORT = 2; // detailed report

    const VERBOSE_SIMPLE = 1; // simple report

    /**
     * mail-server
     *
     * @var string
     */
    public $mailhost = 'localhost';

    /**
     * the username of mailbox
     *
     * @var string
     */
    public $mailboxUserName = '';

    /**
     * the password needed to access mailbox
     *
     * @var string
     */
    public $mailboxPassword = '';

    /**
     * the last error msg
     *
     * @var string
     */
    public $errorMessage = '';

    /**
     * maximum limit messages processed in one batch
     *
     * @var int
     */
    public $maxMessages = 3000;

    /**
     * callback Action function name the function that handles the bounce mail. Parameters:
     *
     * int     $msgnum        the message number returned by Bounce Mail Handler
     * string  $bounce_type   the bounce type:
     *       'antispam',
     *       'autoreply',
     *       'concurrent',
     *       'content_reject',
     *       'command_reject',
     *       'internal_error',
     *       'defer',
     *       'delayed'
     *       =>
     *       array(
     *           'remove' => 0,
     *           'bounce_type' => 'temporary'
     *       ),
     *       'dns_loop',
     *       'dns_unknown',
     *       'full',
     *       'inactive',
     *       'latin_only',
     *       'other',
     *       'oversize',
     *       'outofoffice',
     *       'unknown',
     *       'unrecognized',
     *       'user_reject',
     *       'warning'
     * string  $email         the target email address
     * string  $subject       the subject, ignore now
     * string  $xheader       the XBounceHeader from the mail
     * 1 or 0  $remove        delete status, 0 is not deleted, 1 is deleted
     * string  $rule_no       bounce mail detect rule no.
     * string  $rule_cat      bounce mail detect rule category
     * int     $totalFetched  total number of messages in the mailbox
     *
     * @var mixed
     */
    public $actionFunction = 'callbackAction';

    /**
     * Callback custom body rules
     * ```
     * function customBodyRulesCallback( $result, $body, $structure, $debug )
     * {
     *    return $result;
     * }
     * ```
     *
     * @var callable|null
     */
    public $customBodyRulesCallback;

    /**
     * Callback custom DSN (Delivery Status Notification) rules
     * ```
     * function customDSNRulesCallback( $result, $dsnMsg, $dsnReport, $debug )
     * {
     *    return $result;
     * }
     * ```
     *
     * @var callable|null
     */
    public $customDSNRulesCallback;

    /**
     * test-mode, if true will not delete messages
     *
     * @var bool
     */
    public $testMode = false;

    /**
     * purge the unknown messages (or not)
     *
     * @var bool
     */
    public $purgeUnprocessed = false;

    /**
     * control the debug output, default is VERBOSE_SIMPLE
     *
     * @var int
     */
    public $verbose = self::VERBOSE_SIMPLE;

    /**
     * control the failed DSN rules output
     *
     * @var bool
     */
    public $debugDsnRule = false;

    /**
     * control the failed BODY rules output
     *
     * @var bool
     */
    public $debugBodyRule = false;

    /**
     * Control the method to process the mail header
     * if set true, uses the imap_fetchstructure function
     * otherwise, detect message type directly from headers,
     * a bit faster than imap_fetchstructure function and take less resources.
     *
     * however - the difference is negligible
     *
     * @var bool
     */
    public $useFetchstructure = true;

    /**
     * If disableDelete is equal to true, it will disable the delete function.
     *
     * @var bool
     */
    public $disableDelete = false;

    /**
     * defines new line ending
     *
     * @var string
     */
    public $bmhNewLine = "<br />\n";

    /**
     * defines port number, default is '143', other common choices are '110' (pop3), '993' (gmail)
     *
     * @var int
     */
    public $port = 143;

    /**
     * defines service, default is 'imap', choice includes 'pop3'
     *
     * @var string
     */
    public $service = 'imap';

    /**
     * defines service option, default is 'notls', other choices are 'tls', 'ssl'
     *
     * @var string
     */
    public $serviceOption = 'notls';

    /**
     * mailbox type, default is 'INBOX', other choices are (Tasks, Spam, Replies, etc.)
     *
     * @var string
     */
    public $boxname = 'INBOX';

    /**
     * determines if soft bounces will be moved to another mailbox folder
     *
     * @var bool
     */
    public $moveSoft = false;

    /**
     * mailbox folder to move soft bounces to, default is 'soft'
     *
     * @var string
     */
    public $softMailbox = 'INBOX.soft';

    /**
     * determines if hard bounces will be moved to another mailbox folder
     *
     * NOTE: If true, this will disable delete and perform a move operation instead
     *
     * @var bool
     */
    public $moveHard = false;

    /**
     * mailbox folder to move hard bounces to, default is 'hard'
     *
     * @var string
     */
    public $hardMailbox = 'INBOX.hard';

    /**
     * determines if unprocessed bounces will be moved to another mailbox folder
     *
     * @var bool
     */
    public $moveUnprocessed = true;

    /*
     * Mailbox folder to move unprocessed mails
     * @var string
     */
    public $unprocessedBox = 'INBOX.unprocessed';

    /**
     * deletes messages globally prior to date in variable
     *
     * NOTE: excludes any message folder that includes 'sent' in mailbox name
     * format is same as MySQL: 'yyyy-mm-dd'
     * if variable is blank, will not process global delete
     *
     * @var string
     */
    public $deleteMsgDate = '';

    /**
     * (internal variable)
     *
     * The resource handler for the opened mailbox (POP3/IMAP/NNTP/etc.)
     *
     * @var resource|\IMAP\Connection|false
     */
    protected $mailboxLink = false;

    /**
     * Holds Bounce Mail Handler version.
     *
     * @var string
     */
    private $version = '6.0-dev';

    /**
     * soft bounces should have been moved, but the server does not support it: keep them
     *
     * @var bool
     */
    private $keepSoft = false;

    /**
     * the opened mailbox cannot be changed through "$mailboxLink"
     *
     * @var bool
     */
    private $mailboxReadOnly = false;

    /**
     * the name that was used to open the mailbox
     *
     * @var string
     */
    private $mailboxName = '';

    /**
     * @return string
     */
    public function getVersion(): string
    {
        return $this->version;
    }

    /**
     * Function to delete messages in a mailbox, based on date
     *
     * NOTE: this is global ... will affect all mailboxes except any that have 'sent' in the mailbox name
     * and any that have '&' (used to encode non-ASCII characters) or '}' in the mailbox name, these are skipped
     *
     * @return bool false if nothing was done (test mode, invalid date, no connection) or if something failed
     */
    public function globalDelete(): bool
    {
        if ($this->testMode) {
            $this->output('Running in test mode, skipping global delete');

            return false;
        }

        $date = \trim($this->deleteMsgDate);
        $dateTime = \preg_match('/\A\d{4}-\d{2}-\d{2}\z/', $date) === 1 ? \DateTime::createFromFormat('!Y-m-d', $date) : false;

        // PHP turns e.g. "2023-02-30" into "2023-03-02", so compare it with the input
        if ($dateTime === false || $dateTime->format('Y-m-d') !== $date) {
            return $this->fail('Invalid date for global delete, nothing was deleted: ' . $this->deleteMsgDate);
        }

        $delDate = $dateTime->getTimestamp();
        $success = true;

        $port = $this->port . '/' . $this->service . '/' . $this->serviceOption;
        $mboxt = \imap_open('{' . $this->mailhost . ':' . $port . '}', $this->mailboxUserName, $this->mailboxPassword, OP_HALFOPEN);

        if ($mboxt === false) {
            return false;
        }

        $list = \imap_getmailboxes($mboxt, '{' . $this->mailhost . ':' . $port . '}', '*');

        if (\is_array($list)) {
            foreach ($list as $key => $val) {
                // get the mailbox name only
                $nameRaw = (string) \substr($val->name, (int) \strpos($val->name, '}') + 1);

                if (\stripos($nameRaw, 'sent') !== false || ($val->attributes & LATT_NOSELECT) !== 0) {
                    continue;
                }

                if (\strpbrk($nameRaw, '&}') !== false) {
                    $this->output('Skipped by global delete, unsupported mailbox name: ' . $nameRaw);

                    continue;
                }

                if (!$this->deleteOldMessages('{' . $this->mailhost . ':' . $port . '}' . $nameRaw, $delDate)) {
                    $success = $this->fail('Global delete failed for mailbox: ' . $nameRaw);
                }

                /** @noinspection UnusedFunctionResultInspection */
                \imap_errors();
                /** @noinspection UnusedFunctionResultInspection */
                \imap_alerts();
            }

            /** @noinspection UnusedFunctionResultInspection */
            \imap_errors();
            /** @noinspection UnusedFunctionResultInspection */
            \imap_alerts();
            \imap_close($mboxt);

            return $success;
        }

        /** @noinspection UnusedFunctionResultInspection */
        \imap_errors();
        /** @noinspection UnusedFunctionResultInspection */
        \imap_alerts();
        \imap_close($mboxt);

        return false;
    }

    /**
     * Function to determine if a particular value is found in a imap_fetchstructure key.
     *
     * @param array  $currParameters imap_fetstructure parameters
     * @param string $varKey         imap_fetstructure key
     * @param string $varValue       value to check for
     *
     * @return bool
     */
    public function isParameter(array $currParameters, string $varKey, string $varValue): bool
    {
        foreach ($currParameters as $object) {
            if (
                \strtoupper($object->attribute) == \strtoupper($varKey)
                &&
                \strtoupper($object->value) == \strtoupper($varValue)
            ) {
                return true;
            }
        }

        return false;
    }

    /**
     * Function to check if a mailbox exists - if not found, it will create it (not in test mode).
     *
     * @param string $mailbox the mailbox name, must be in 'INBOX.checkmailbox' format
     * @param bool   $create  whether or not to create the checkmailbox if not found, defaults to true
     *
     * @return bool
     */
    public function mailboxExist(string $mailbox, bool $create = true): bool
    {
        if (\trim($mailbox) === '') {
            // this is a critical error with either the mailbox name blank or an invalid mailbox name
            // need to stop processing and exit at this point
            echo 'Invalid mailbox name for move operation. Cannot continue: ' . $mailbox . "<br />\n";
            exit();
        }

        $port = $this->port . '/' . $this->service . '/' . $this->serviceOption;
        /** @noinspection PhpUsageOfSilenceOperatorInspection */
        $mbox = @\imap_open('{' . $this->mailhost . ':' . $port . '}', $this->mailboxUserName, $this->mailboxPassword, OP_HALFOPEN);

        if ($mbox === false) {
            return false;
        }

        $list = \imap_getmailboxes($mbox, '{' . $this->mailhost . ':' . $port . '}', '*');
        $mailboxFound = false;

        if (\is_array($list)) {
            foreach ($list as $key => $val) {
                // get the mailbox name only
                $nameArr = \explode('}', \imap_utf7_decode($val->name));
                $nameRaw = $nameArr[\count($nameArr) - 1];
                if ($mailbox == $nameRaw) {
                    $mailboxFound = true;
                }
            }

            if ($mailboxFound === false && $create) {
                if (!$this->testMode) {
                    /** @noinspection PhpUsageOfSilenceOperatorInspection */
                    @\imap_createmailbox($mbox, \imap_utf7_encode('{' . $this->mailhost . ':' . $port . '}' . $mailbox));
                }
                /** @noinspection UnusedFunctionResultInspection */
                \imap_errors();
                /** @noinspection UnusedFunctionResultInspection */
                \imap_alerts();
                \imap_close($mbox);

                return true;
            }

            /** @noinspection UnusedFunctionResultInspection */
            \imap_errors();
            /** @noinspection UnusedFunctionResultInspection */
            \imap_alerts();
            \imap_close($mbox);

            return false;
        }

        /** @noinspection UnusedFunctionResultInspection */
        \imap_errors();
        /** @noinspection UnusedFunctionResultInspection */
        \imap_alerts();
        \imap_close($mbox);

        return false;
    }

    /**
     * open a mail box in local file system
     *
     * @param string $filePath The local mailbox file path
     *
     * @return bool
     */
    public function openLocal(string $filePath): bool
    {
        \set_time_limit(self::SECONDS_TIMEOUT);

        if (!$this->testMode) {
            $this->mailboxLink = \imap_open($filePath, '', '', CL_EXPUNGE);
        } else {
            $this->mailboxLink = \imap_open($filePath, '', '', OP_READONLY);
        }

        if (!$this->mailboxLink) {
            $this->errorMessage = 'Cannot open the mailbox file to ' . $filePath . $this->bmhNewLine . 'Error MSG: ' . \imap_last_error();
            $this->output();

            return false;
        }

        $this->mailboxName = $filePath;
        $this->mailboxReadOnly = $this->testMode;
        $this->output('Opened ' . $filePath);

        return true;
    }

    /**
     * open a mail box
     *
     * @return bool
     */
    public function openMailbox(): bool
    {
        // before starting the processing, let's check the delete flag and do global deletes if true
        if (\trim($this->deleteMsgDate) !== '') {
            echo 'processing global delete based on date of ' . $this->deleteMsgDate . '<br />';
            $this->globalDelete();
        }

        // disable move operations if server is Gmail ... Gmail does not support mailbox creation
        if (\stripos($this->mailhost, 'gmail') !== false) {
            // keep the messages that should have been moved, instead of deleting them
            $this->keepSoft = $this->keepSoft || $this->moveSoft;
            $this->disableDelete = $this->disableDelete || $this->moveHard;
            $this->moveSoft = false;
            $this->moveHard = false;
        }

        $port = $this->port . '/' . $this->service . '/' . $this->serviceOption;

        \set_time_limit(self::SECONDS_TIMEOUT);

        if (!$this->testMode) {
            $this->mailboxLink = \imap_open('{' . $this->mailhost . ':' . $port . '}' . $this->boxname, $this->mailboxUserName, $this->mailboxPassword, CL_EXPUNGE);
        } else {
            $this->mailboxLink = \imap_open('{' . $this->mailhost . ':' . $port . '}' . $this->boxname, $this->mailboxUserName, $this->mailboxPassword, OP_READONLY);
        }

        if ($this->mailboxLink && !$this->isMailboxSelected($this->mailboxLink)) {
            \imap_close($this->mailboxLink);
            $this->mailboxLink = false;
        }

        if (!$this->mailboxLink) {
            $this->errorMessage = 'Cannot create ' . $this->service . ' connection to ' . $this->mailhost . $this->bmhNewLine . 'Error MSG: ' . \imap_last_error();
            $this->output();

            return false;
        }

        $this->mailboxName = '{' . $this->mailhost . ':' . $port . '}' . $this->boxname;
        $this->mailboxReadOnly = $this->testMode;
        $this->output('Connected to: ' . $this->mailhost . ' (' . $this->mailboxUserName . ')');

        return true;
    }

    /**
     * output additional msg for debug
     *
     * @param mixed $msg          if not given, output the last error msg
     * @param int   $verboseLevel the output level of this message
     */
    public function output($msg = '', int $verboseLevel = self::VERBOSE_SIMPLE)
    {
        if ($this->verbose >= $verboseLevel) {
            if ($msg) {
                echo $msg . $this->bmhNewLine;
            } else {
                echo $this->errorMessage . $this->bmhNewLine;
            }
        }
    }

    /**
     * Function to process each individual message.
     *
     * @param int    $pos          message number
     * @param string $type         DNS or BODY type
     * @param int    $totalFetched total number of messages in mailbox
     *
     * @return array|false <p>"$result"-array or false</p>
     */
    public function processBounce(int $pos, string $type, int $totalFetched)
    {
        if ($this->testMode && !$this->ensureReadOnly()) {
            return false;
        }

        $header = \imap_headerinfo($this->mailboxLink, $pos);
        $subject = isset($header->subject) ? \strip_tags($header->subject) : '[NO SUBJECT]';
        $body = '';
        $headerFull = \imap_fetchheader($this->mailboxLink, $pos);
        $bodyFull = \imap_body($this->mailboxLink, $pos);

        if ($type == 'DSN') {
            // first part of DSN (Delivery Status Notification), human-readable explanation
            $dsnMsg = \imap_fetchbody($this->mailboxLink, $pos, '1');
            $dsnMsgStructure = \imap_bodystruct($this->mailboxLink, $pos, '1');

            if ($dsnMsgStructure->encoding == 4) {
                $dsnMsg = \quoted_printable_decode($dsnMsg);
            } elseif ($dsnMsgStructure->encoding == 3) {
                $dsnMsg = \base64_decode($dsnMsg, true);
            }

            // second part of DSN (Delivery Status Notification), delivery-status
            $dsnReport = \imap_fetchbody($this->mailboxLink, $pos, '2');

            // process bounces by rules
            $result = bmhDSNRules($dsnMsg, $dsnReport, $this->debugDsnRule);
            // the report is not in the second part, or it does not name the recipient
            $is_failed = \in_array($result['action'], ['', 'failed'], true) && \strpos((string) $result['status_code'], '4') !== 0;
            if ($result['rule_no'] === '0000' && $result['email'] === '' && $is_failed) {
                $result = bmhBodyRules($dsnMsg, null, $this->debugBodyRule, $header);
            }
            $result = \is_callable($this->customDSNRulesCallback) ? \call_user_func($this->customDSNRulesCallback, $result, $dsnMsg, $dsnReport, $this->debugDsnRule) : $result;
        } elseif ($type == 'BODY') {
            /** @noinspection PhpUsageOfSilenceOperatorInspection */
            $structure = @\imap_fetchstructure($this->mailboxLink, $pos);

            if (!\is_object($structure)) {
                return false;
            }

            switch ($structure->type) {
                case 0: // Content-type = text
                    $body = \imap_fetchbody($this->mailboxLink, $pos, '1');
                    $result = bmhBodyRules($body, $structure, $this->debugBodyRule, $header);
                    $result = \is_callable($this->customBodyRulesCallback) ? \call_user_func($this->customBodyRulesCallback, $result, $body, $structure, $this->debugBodyRule) : $result;

                    break;

                case 1: // Content-type = multipart
                    $body = \imap_fetchbody($this->mailboxLink, $pos, '1');

                    // Detect encoding and decode - only base64
                    if ($structure->parts[0]->encoding == 4) {
                        $body = \quoted_printable_decode($body);
                    } elseif ($structure->parts[0]->encoding == 3) {
                        $body = \base64_decode($body, true);
                    }

                    $result = bmhBodyRules($body, $structure, $this->debugBodyRule, $header);
                    $result = \is_callable($this->customBodyRulesCallback) ? \call_user_func($this->customBodyRulesCallback, $result, $body, $structure, $this->debugBodyRule) : $result;

                    break;

                case 2: // Content-type = message
                    $body = \imap_body($this->mailboxLink, $pos);

                    if ($structure->encoding == 4) {
                        $body = \quoted_printable_decode($body);
                    } elseif ($structure->encoding == 3) {
                        $body = \base64_decode($body, true);
                    }

                    $body = \substr($body, 0, 1000);
                    $result = bmhBodyRules($body, $structure, $this->debugBodyRule, $header);
                    $result = \is_callable($this->customBodyRulesCallback) ? \call_user_func($this->customBodyRulesCallback, $result, $body, $structure, $this->debugBodyRule) : $result;

                    break;

                default: // un-support Content-type
                    $this->output('Msg #' . $pos . ' is unsupported Content-Type:' . $structure->type, self::VERBOSE_REPORT);

                    return false;
            }
        } else {
            // internal error
            $this->errorMessage = 'Internal Error: unknown type';

            return false;
        }

        $email = $result['email'];
        $bounceType = $result['bounce_type'];

        // workaround: I think there is a error in one of the reg-ex in "phpmailer-bmh_rules.php".
        if ($email && \strpos($email, 'TO:<') !== false) {
            $email = \str_replace('TO:<', '', $email);
        }

        if ($this->moveHard && $result['bounce_type'] == 'hard') {
            $remove = 'moved (hard)';
        } elseif ($this->moveSoft && $result['bounce_type'] == 'soft') {
            $remove = 'moved (soft)';
        } elseif ($this->disableDelete || ($this->keepSoft && $result['bounce_type'] == 'soft')) {
            $remove = 0;
        } else {
            $remove = $result['remove'];
        }

        $ruleNumber = $result['rule_no'];
        $ruleCategory = $result['rule_cat'];
        $status_code = $result['status_code'];
        $action = $result['action'];
        $diagnostic_code = $result['diagnostic_code'];
        $xheader = false;

        if ($ruleNumber === '0000') {
            // unrecognized
            if (
                \trim($email) === ''
                &&
                \property_exists($header, 'fromaddress') === true
            ) {
                $email = $header->fromaddress;
            }

            if ($this->testMode) {
                $this->output('Match: ' . $ruleNumber . ':' . $ruleCategory . '; ' . $bounceType . '; ' . $email);
            } else {
                // code below will use the Callback function, but return no value
                $params = [
                    $pos,
                    $bounceType,
                    $email,
                    $subject,
                    $header,
                    $remove,
                    $ruleNumber,
                    $ruleCategory,
                    $totalFetched,
                    $body,
                    $headerFull,
                    $bodyFull,
                    $status_code,
                    $action,
                    $diagnostic_code,
                ];
                \call_user_func_array($this->actionFunction, $params);
            }
        } else {
            // match rule, do bounce action
            if ($this->testMode) {
                $this->output('Match: ' . $ruleNumber . ':' . $ruleCategory . '; ' . $bounceType . '; ' . $email);

                return $result;
            }

            $params = [
                $pos,
                $bounceType,
                $email,
                $subject,
                $xheader,
                $remove,
                $ruleNumber,
                $ruleCategory,
                $totalFetched,
                $body,
                $headerFull,
                $bodyFull,
                $status_code,
                $action,
                $diagnostic_code,
            ];
            \call_user_func_array($this->actionFunction, $params);

            return $result;
        }

        return false;
    }

    /**
     * process the messages in a mailbox
     *
     * @param bool|int $max $max maximum limit messages processed in one batch,
     *                      if not given uses the property $maxMessages
     *
     * @return bool false if the messages could not be processed or if a message could not be moved or deleted
     */
    public function processMailbox($max = false): bool
    {
        if (
            empty($this->actionFunction)
            ||
            !\is_callable($this->actionFunction)
        ) {
            $this->errorMessage = 'Action function not found!';
            $this->output();

            return false;
        }

        if (!$this->mailboxLink) {
            return $this->fail($this->errorMessage ?: 'No mailbox is opened');
        }

        if ($this->testMode && !$this->ensureReadOnly()) {
            return false;
        }

        if ($this->moveHard && ($this->disableDelete === false)) {
            $this->disableDelete = true;
        }

        if (!empty($max)) {
            $this->maxMessages = $max;
        }

        // initialize counters
        $totalCount = \imap_num_msg($this->mailboxLink);
        $fetchedCount = $totalCount;
        $processedCount = 0;
        $unprocessedCount = 0;
        $deleted = []; // UIDs
        $moved = []; // UIDs
        $marked = []; // UIDs of all messages that have to be purged
        $notMoved = []; // UIDs
        $success = true;
        $this->output('Total: ' . $totalCount . ' messages ');

        // process maximum number of messages
        if ($fetchedCount > $this->maxMessages) {
            $fetchedCount = $this->maxMessages;
            $this->output('Processing first ' . $fetchedCount . ' messages ');
        }

        if ($this->testMode) {
            $this->output('Running in test mode, not deleting messages from mailbox<br />');
        } else {
            if ($this->disableDelete) {
                if ($this->moveHard) {
                    $this->output('Running in move mode<br />');
                } else {
                    $this->output('Running in disableDelete mode, not deleting messages from mailbox<br />');
                }
            } else {
                $this->output('Processed messages will be deleted from mailbox<br />');
            }
        }

        // the message numbers can change during the run, the UIDs do not
        $uids = [];
        for ($x = 1; $x <= $fetchedCount; ++$x) {
            /** @noinspection PhpUsageOfSilenceOperatorInspection */
            $uids[] = (int) @\imap_uid($this->mailboxLink, $x);
        }

        foreach ($uids as $uid) {
            $x = $uid > 0 ? (int) \imap_msgno($this->mailboxLink, $uid) : 0;

            if ($x <= 0) {
                // removed by someone else, a lost connection is checked at the end
                --$fetchedCount;

                continue;
            }

            // fetch the messages one at a time
            if ($this->useFetchstructure) {
                /** @noinspection PhpUsageOfSilenceOperatorInspection */
                $structure = @\imap_fetchstructure($this->mailboxLink, $x);

                if (
                    $structure
                    &&
                    $structure->type == 1
                    &&
                    $structure->ifsubtype
                    &&
                    $structure->ifparameters
                    &&
                    \strtoupper($structure->subtype) == 'REPORT'
                    &&
                    $this->isParameter($structure->parameters, 'REPORT-TYPE', 'delivery-status')
                ) {
                    $processedResult = $this->processBounce($x, 'DSN', $totalCount);
                } else {
                    // not standard DSN msg
                    $this->output('Msg #' . $x . ' is not a standard DSN message', self::VERBOSE_REPORT);

                    if ($this->debugBodyRule) {
                        if ($structure->ifdescription) {
                            $this->output("  Content-Type : {$structure->description}", self::VERBOSE_DEBUG);
                        } else {
                            $this->output('  Content-Type : unsupported', self::VERBOSE_DEBUG);
                        }
                    }

                    $processedResult = $this->processBounce($x, 'BODY', $totalCount);
                }
            } else {
                $header = \imap_fetchheader($this->mailboxLink, $x);

                // Could be multi-line, if the new line begins with SPACE or HTAB
                if ($header && \preg_match("/Content-Type:((?:[^\n]|\n[\t ])+)(?:\n[^\t ]|$)/i", $header, $match)) {
                    if (
                        \preg_match("/multipart\/report/i", $match[1])
                        &&
                        \preg_match("/report-type=[\"']?delivery-status[\"']?/i", $match[1])
                    ) {
                        // standard DSN msg
                        $processedResult = $this->processBounce($x, 'DSN', $totalCount);
                    } else {
                        // not standard DSN msg
                        $this->output('Msg #' . $x . ' is not a standard DSN message', self::VERBOSE_REPORT);

                        if ($this->debugBodyRule) {
                            $this->output("  Content-Type : {$match[1]}", self::VERBOSE_DEBUG);
                        }

                        $processedResult = $this->processBounce($x, 'BODY', $totalCount);
                    }
                } else {
                    // didn't get content-type header
                    $this->output('Msg #' . $x . ' is not a well-formatted MIME mail, missing Content-Type', self::VERBOSE_REPORT);

                    if ($this->debugBodyRule) {
                        $this->output('  Headers: ' . $this->bmhNewLine . $header . $this->bmhNewLine, self::VERBOSE_DEBUG);
                    }

                    $processedResult = $this->processBounce($x, 'BODY', $totalCount);
                }
            }

            $moveTo = null;
            $delete = false;

            if ($processedResult !== false) {
                ++$processedCount;

                if ($this->moveHard && $processedResult['bounce_type'] === 'hard') {
                    $moveTo = $this->hardMailbox;
                } elseif ($this->moveSoft && $processedResult['bounce_type'] === 'soft') {
                    $moveTo = $this->softMailbox;
                } elseif (!$this->keepSoft || $processedResult['bounce_type'] !== 'soft') {
                    $delete = !$this->disableDelete;
                }
            } else {
                // not processed
                ++$unprocessedCount;

                if ($this->moveUnprocessed) {
                    $moveTo = $this->unprocessedBox;
                } else {
                    $delete = !$this->disableDelete && $this->purgeUnprocessed;
                }
            }

            if ($moveTo !== null) {
                if (!$this->testMode && !$this->moveMessage($uid, $moveTo)) {
                    // never delete the message if this fails, also if it was already marked as deleted before
                    /** @noinspection PhpUsageOfSilenceOperatorInspection */
                    @\imap_undelete($this->mailboxLink, (string) $uid, FT_UID);
                    $notMoved[] = $uid;
                    $success = $this->fail('Msg #' . $x . ' could not be moved to ' . $moveTo);
                } else {
                    $marked[] = $uid;
                    if ($processedResult !== false) {
                        $moved[] = $uid;
                    }
                }
            } elseif ($delete) {
                if (!$this->testMode && !$this->markAsDeleted($this->mailboxLink, $uid)) {
                    $success = $this->fail('Msg #' . $x . ' could not be deleted');
                } else {
                    $marked[] = $uid;
                    $deleted[] = $uid;
                }
            }

            \flush();
        }

        $this->output($this->bmhNewLine . 'Closing mailbox, and purging messages');

        /** @noinspection PhpUsageOfSilenceOperatorInspection */
        if (!@\imap_ping($this->mailboxLink)) {
            $success = $this->fail('The connection to the mailbox was lost');
        }

        $notPurged = [];
        if (!$this->testMode) {
            $notPurged = $this->purge($this->mailboxLink, $marked, $notMoved);
            if ($notPurged !== []) {
                $success = $this->fail(\count($notPurged) . ' messages could not be purged');
                $deleted = \array_diff($deleted, $notPurged);
                $moved = \array_diff($moved, $notPurged);
            }
        }

        // CL_EXPUNGE from the opening would also purge the mailbox on close, only reopening it removes that flag
        // (not for POP3: it cannot be opened read-only, and it has no messages that were marked by someone else)
        $check = \imap_check($this->mailboxLink);
        $reopen = !$this->testMode && ($marked === [] || $notPurged !== []) && $check !== false && $check->Driver !== 'pop3';

        // if the reopening fails, PHP already closed the connection
        /** @noinspection PhpUsageOfSilenceOperatorInspection */
        if (!$reopen || @\imap_reopen($this->mailboxLink, $this->mailboxName, OP_READONLY)) {
            /** @noinspection PhpUsageOfSilenceOperatorInspection */
            @\imap_close($this->mailboxLink);
        }

        $this->output('Read: ' . $fetchedCount . ' messages');
        $this->output($processedCount . ' action taken');
        $this->output($unprocessedCount . ' no action taken');
        $this->output(\count($deleted) . ' messages deleted');
        $this->output(\count($moved) . ' messages moved');

        return $success;
    }

    /**
     * Function to delete the messages of one mailbox that are older than the given time.
     *
     * @param string $mailbox the full mailbox name, including the server
     * @param int    $delDate unix timestamp
     *
     * @return bool false if something could not be deleted
     */
    private function deleteOldMessages(string $mailbox, int $delDate): bool
    {
        /** @noinspection PhpUsageOfSilenceOperatorInspection */
        $mboxd = @\imap_open($mailbox, $this->mailboxUserName, $this->mailboxPassword);

        if ($mboxd === false) {
            return false;
        }

        // "imap_search()" returns false for no result and for an error, so clear the old errors first
        /** @noinspection UnusedFunctionResultInspection */
        \imap_errors();
        $markedBefore = \imap_search($mboxd, 'DELETED', SE_UID) ?: [];

        if (\imap_last_error() !== false || !$this->isMailboxSelected($mboxd)) {
            \imap_close($mboxd);

            return false;
        }

        $success = true;
        $old = [];
        $marked = [];

        for ($message = 1, $count = \imap_num_msg($mboxd); $message <= $count; ++$message) {
            /** @noinspection PhpUsageOfSilenceOperatorInspection */
            $uid = (int) @\imap_uid($mboxd, $message);
            /** @noinspection PhpUsageOfSilenceOperatorInspection */
            $header = @\imap_headerinfo($mboxd, $message);

            if ($header === false) {
                $success = false;

                continue;
            }

            // purge if prior to global delete date, "0" means that there is no readable date
            if ($header->udate > 0 && $header->udate < $delDate) {
                $old[] = $uid;
            }
        }

        // not in the loop above, because this can change the message numbers
        foreach ($old as $uid) {
            if ($this->markAsDeleted($mboxd, $uid)) {
                $marked[] = $uid;
            } else {
                $success = false;
            }
        }

        if ($marked !== []) {
            // the purge removes all marked messages, so unmark the newer ones for that moment
            $keep = \array_diff($markedBefore, $marked);
            foreach ($keep as $uid) {
                \imap_undelete($mboxd, (string) $uid, FT_UID);
            }

            if ($this->purge($mboxd, $marked, $keep) !== []) {
                $success = false;
            }

            foreach ($keep as $uid) {
                \imap_delete($mboxd, (string) $uid, FT_UID);
            }
        }

        \imap_close($mboxd);

        return $success;
    }

    /**
     * Function to make sure that the test mode cannot change the opened mailbox,
     * also if the test mode was switched on after the mailbox was opened.
     *
     * @return bool
     */
    private function ensureReadOnly(): bool
    {
        if (!$this->mailboxReadOnly) {
            // this also removes CL_EXPUNGE, which would purge the mailbox on close,
            // the return value is also true if it failed and the mailbox is still writable, so check the errors
            /** @noinspection UnusedFunctionResultInspection */
            \imap_errors();
            /** @noinspection PhpUsageOfSilenceOperatorInspection */
            $this->mailboxReadOnly = @\imap_reopen($this->mailboxLink, $this->mailboxName, OP_READONLY) && \imap_last_error() === false;
        }

        return $this->mailboxReadOnly || $this->fail('Cannot reopen the mailbox read-only for the test mode');
    }

    /**
     * "imap_open()" also returns a connection if only the login worked, but not the mailbox.
     *
     * @param resource|\IMAP\Connection $link
     *
     * @return bool
     */
    private function isMailboxSelected($link): bool
    {
        $check = \imap_check($link);

        return $check !== false && \strpos($check->Mailbox, '<no_mailbox>') === false;
    }

    /**
     * @param string $errorMessage
     *
     * @return bool always false
     */
    private function fail(string $errorMessage): bool
    {
        $this->errorMessage = $errorMessage;
        $this->output();

        return false;
    }

    /**
     * Function to mark a message as deleted, "purge()" removes it.
     *
     * @param resource|\IMAP\Connection $link
     * @param int                       $uid
     *
     * @return bool
     */
    private function markAsDeleted($link, int $uid): bool
    {
        if ($uid <= 0) {
            return false;
        }

        // the return value is always true, so check the message itself
        /** @noinspection PhpUsageOfSilenceOperatorInspection */
        @\imap_delete($link, (string) $uid, FT_UID);

        return $this->isMarkedOrGone($link, $uid);
    }

    /**
     * @param resource|\IMAP\Connection $link
     * @param int                       $uid
     *
     * @return bool
     */
    private function isMarkedOrGone($link, int $uid): bool
    {
        /** @noinspection PhpUsageOfSilenceOperatorInspection */
        $overview = @\imap_fetch_overview($link, (string) $uid, FT_UID);

        // some servers remove a message as soon as it is marked
        return $overview === [] || !empty($overview[0]->deleted);
    }

    /**
     * Function to move a message, the mailbox is created if it does not exist.
     *
     * @param int    $uid
     * @param string $mailbox
     *
     * @return bool false if the message was not moved
     */
    private function moveMessage(int $uid, string $mailbox): bool
    {
        // a read-only mailbox would keep the message, but still copy it
        if ($uid <= 0 || $this->mailboxReadOnly) {
            return false;
        }

        // check if the move directory exists, if not create it
        $this->mailboxExist($mailbox);

        // the return value is also true if the message no longer exists (so ask the server first)
        // or if it was copied, but could not be marked as deleted
        /** @noinspection PhpUsageOfSilenceOperatorInspection */
        return @\imap_ping($this->mailboxLink)
               &&
               \imap_msgno($this->mailboxLink, $uid) > 0
               &&
               @\imap_mail_move($this->mailboxLink, (string) $uid, $mailbox, CP_UID)
               &&
               $this->isMarkedOrGone($this->mailboxLink, $uid);
    }

    /**
     * Function to remove all messages that are marked as deleted, it does nothing if "$uids" is empty.
     *
     * @param resource|\IMAP\Connection $link
     * @param int[]                     $uids the messages that have to be removed
     * @param int[]                     $keep nothing is removed if one of these messages is still marked
     *
     * @return int[] the UIDs that are not removed
     */
    private function purge($link, array $uids, array $keep): array
    {
        if ($uids === []) {
            return [];
        }

        if ($keep !== []) {
            /** @noinspection UnusedFunctionResultInspection */
            \imap_errors();
            $keep = \array_intersect($keep, \imap_search($link, 'DELETED', SE_UID) ?: []);
            if ($keep !== [] || \imap_last_error() !== false) {
                return $uids;
            }
        }

        /** @noinspection PhpUsageOfSilenceOperatorInspection */
        @\imap_expunge($link);

        // the return value is always true, so check the messages, and first if the connection still works
        /** @noinspection PhpUsageOfSilenceOperatorInspection */
        if (!@\imap_ping($link)) {
            return $uids;
        }

        return \array_intersect($uids, \imap_search($link, 'DELETED', SE_UID) ?: []);
    }
}

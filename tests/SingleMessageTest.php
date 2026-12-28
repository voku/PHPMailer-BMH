<?php

namespace Test\BounceMailHandler;

use BounceMailHandler\BounceMailHandler;

/**
 * @group functional
 *
 * @internal
 */
final class SingleMessageTest extends \PHPUnit\Framework\TestCase
{
    public function testProcessMailbox()
    {
        $testData = [
            // 'filename' => array(
            //     $fetched, $processed, $unprocessed, $deleted, $moved,
            //     $ruleNo, $ruleCat, $bounceType, $email,
            // ),

            'bounce-email/tt_1234175799.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0238',
                'dns_unknown',
                'hard',
                'agris.ameriks@amerimailzzz.lv',
            ],
            'bounce-email/tt_1234177688.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0148',
                'unknown',
                'hard',
                'aaaaagggrrriiiizz@inbox.lv',
            ],
            'bounce-email/tt_1234210655.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0103',
                'unknown',
                'hard',
                'this_doesnotexistinAAc@accenture.com',
            ],
            /*
                  // @todo outofoffice if body matches /out.*of.*office/ ?
                  'bounce-email/tt_1234210666.txt' => array(
                      1, 0, 1, 0, 0,
                      '0000', 'unrecognized', false, 'agris.ameriks@accenture.com',
                  ),
                  // @todo any header with Autoreply, e.g., X-AutoReply-From, X-Mail-Autoreply, X-Autoreply
                  'bounce-email/tt_1234211024.txt' => array(
                      1, 0, 1, 0, 0,
                      '0000', 'unrecognized', false, 'agris.ameriks@gmail.com',
                  ),
             */
            'bounce-email/tt_1234211357.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0205',
                'unknown',
                'hard',
                'agris.ameriksNEEXISTEE@gmail.com',
            ],
            'bounce-email/tt_1234211929.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0105',
                'full',
                'soft',
                'jekaterina@tv5.lv',
            ],
            'bounce-email/tt_1234211931.txt' => [
                1,
                0,
                1,
                0,
                0,
                '0000',
                'unrecognized',
                false,
                'info.rietumuradio.lv@mail.studio7.lv',
            ],
            'bounce-email/tt_1234211932.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0123',
                'unknown',
                'hard',
                'dace.balode@rigasvilni.lv',
            ],
            // this is a non-English auto-reply without an Autoreply header
            'bounce-email/tt_1234241664.txt' => [
                1,
                0,
                1,
                0,
                0,
                '0000',
                'unrecognized',
                false,
                'ameriks@amerimail.lv',
            ],
            'bounce-email/tt_1234241665.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0128',
                'unknown',
                'hard',
                'annas@sfl.lv',
            ],
            'bounce-email/tt_1234285532.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0127',
                'unknown',
                'hard',
                'doesntexistthisemaill@yahoo.com',
            ],
            'bounce-email/tt_1234285668.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0246',
                'full',
                'soft',
                'agrisa@one.lv',
            ],
            'bounce-email/tt_bounce_01.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0247',
                'dns_unknown',
                'hard',
                'thornborrow@connect4free.net',
            ],
            /*
                  // duplicates tt_bounce_01.txt
                  'bounce-email/tt_bounce_02.txt' => array(
                      1, 1, 0, 1, 0,
                      '0247', 'dns_unknown', 'hard', 'thornborrow@connect4free.net',
                  ),
             */
            'bounce-email/tt_bounce_03.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0248',
                'content_reject',
                'soft',
                'agrisa@apollo.lv',
            ],
            /*
                  // duplicates tt_bounce_03.txt
                  'bounce-email/tt_bounce_04.txt' => array(
                      1, 1, 0, 1, 0,
                      '0248', 'content_reject', 'soft', 'agrisa@apollo.lv',
                  ),
             */
            'bounce-email/tt_bounce_05.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0249',
                'unknown',
                'hard',
                'evor@apollo.lv',
            ],
            'bounce-email/tt_bounce_05.eml' => [
                1,
                1,
                0,
                1,
                0,
                '0128',
                'unknown',
                'hard',
                'evor@apollo.lv',
            ],
            'bounce-email/tt_bounce_06.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0250',
                'antispam',
                'blocked',
                'info@koblenz.lv',
            ],
            'bounce-email/tt_bounce_07.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0236',
                'unknown',
                'hard',
                'ilona.kalnina@citrus.lv',
            ],
            'bounce-email/tt_bounce_08.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0251',
                'dns_unknown',
                'hard',
                'jauatkales@gmial.com',
            ],
            /*
                  // duplicates tt_bounce_08.txt
                  'bounce-email/tt_bounce_09.txt' => array(
                      1, 1, 0, 1, 0,
                      '0251', 'dns_unknown', 'hard', 'gintsgrube@pop.ml.lv',
                  ),
             */
            /*
                  // @todo review (diag_code contains "X-Postfix; temporary failure)
                  'bounce-email/tt_bounce_10.txt' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', 'info.rietumuradio.lv@mail.studio7.lv',
                  ),
             */
            /*
                  // body contains "did not reach the following recipient(s)"; email unparseable
                  // @todo why is $email == $_ENV['USER'].'@'.$_ENV['HOSTNAME'] ?
                  'bounce-email/tt_bounce_11.txt' => array(
                      1, 0, 1, 0, 0,
                      '0000', 'unrecognized', false, '',
                  ),
             */
            'bounce-email/tt_bounce_12_soft.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0252',
                'delayed',
                'temporary',
                'info@radioliepaja.lv',
            ],
            'bounce-email/tt_bounce_13.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0267',
                'full',
                'soft',
                'ilzeB@lvaei.lv',
            ],
            'bounce-email/tt_bounce_14.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0253',
                'full',
                'soft',
                'jolanta_putnina@ogreszinas.lv',
            ],
            'bounce-email/tt_bounce_15.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0255',
                'unknown',
                'hard',
                'info@rimibaltic.com',
            ],
            'bounce-email/tt_bounce_16.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0105',
                'full',
                'soft',
                'notikums@tv5.lv',
            ],
            'bounce-email/tt_bounce_17.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0157',
                'unknown',
                'hard',
                'agris.brivers@motosports.lv',
            ],
            'bounce-email/tt_bounce_18.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0256',
                'delayed',
                'temporary',
                'welcome6_@one.lv',
            ],
            /*
                  // @todo review
                  'bounce-email/tt_bounce_19.txt' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'bounce-email/tt_bounce_20.txt' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'bounce-email/tt_bounce_21.txt' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'bounce-email/tt_bounce_22.txt' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
             */
            // @todo review
            'bounce-email/tt_bounce_23.txt' => [
                1,
                1,
                0,
                1,
                0,
                '0143',
                'unknown',
                'hard',
                'Rihards_Freimanis@exigengroup.com',
            ],
            /*
                  // @todo review
                  'bouncehammer/cannot-parse.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'bouncehammer/single-message.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'instaclick/google-550.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'instaclick/google-dns.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'instaclick/google-permanent-failure.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'instaclick/google-temporary-failure.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'instaclick/dotster-430.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/aol-senderblock.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/aol-vacation.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/aol.attachment.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/aol.unknown.msg' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/att-via-sendmail.unknown.msg' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/autoreply.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/badrcptto.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/bluebottle.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/boxbe-cr.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/boxbe-cr2.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/cam-unknown.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/comcast-via-sendmail.unknown.msg' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/cox-via-sendmail.unknown.msg' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/deactivated-mailbox.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/doesnotexist.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/doesnotexist2.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/domino.unknown.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/exchange.unknown.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/generic-postfix-via-sendmail.unknown.msg' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/gmail-via-sendmail.unknown.msg' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/hotmail-via-sendmail.unknown.msg' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/iis-multiple-bounce.msg' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/junkemailfilter.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/mailbox-unknown.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/malformed-dns.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/me-user-unknown.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/message-too-large-2.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/message-too-large-3.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/message-too-large.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/misidentified-recipient.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/msn-via-sendmail.unknown.msg' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/no-message-collected.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/no-such-domain.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/nomailbox.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/non-autoreply.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/not-a-relay.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/novell-with-rhs.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/polish-autoreply.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/polish-unknown.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/postfix-host-unknown.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/postfix-malformed.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/postfix-orig.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/postfix-smtp-550.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/postfix.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/qmail.unknown.msg' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/quota-2.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/quota-4.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/quota-5.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/quota-6.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/quota.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/rcpt-dne.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/rcpthosts.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/relaying-denied.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/sendmail-host-unknown.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-bogus-email-in-report.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-lots-of-bogus-addresses.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection-uribl.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection10.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection11.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection12.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection13.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection14.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection15.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection16.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection17.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection18.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection19.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection2.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection20.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection21.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection22.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection23.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection24.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection25.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection26.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection27.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection3.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection4.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection5.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection6.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection7.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection8.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-rejection9.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-with-badly-parsed-email.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spam-with-image.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spamassassin.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/spambouncer.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/surfcontrol-extra-newline.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/user-unknown-disabled.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/user-unknown-dne.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/user-unknown-not-active.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/user-unknown-not.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/user-unknown-polish.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/virus-caused-multiple-weird-reports.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/warning-1.msg' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/warning-2.msg' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/warning-3.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/warning-4.msg' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/warning-5.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/warning-6.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/warning-7.msg' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/warning-8.msg' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/whitelist.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/yahoo-user-unknown.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'mail-deliverystatus-bounceparser/yahoo-via-sendmail.unknown.msg' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'node-baunsu/auto_earthlink.txt' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'node-baunsu/bounce_aol.txt' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'node-baunsu/bounce_att.txt' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'node-baunsu/bounce_charter.txt' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'node-baunsu/bounce_cox.txt' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'node-baunsu/bounce_earthlink.txt' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'node-baunsu/bounce_exchange.txt' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'node-baunsu/bounce_gmail.txt' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'node-baunsu/bounce_hotmail.txt' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'node-baunsu/bounce_me.txt' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'node-baunsu/bounce_postfix.txt' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'node-baunsu/bounce_spam.txt' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'node-baunsu/bounce_yahoo.txt' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'node-baunsu/encoded_spam.txt' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/1.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/10.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/11.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/12.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/13.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/14.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/15.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/16.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/17.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/18.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/19.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/2.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/20.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/21.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/22.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/23.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/24.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/25.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/26.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/27.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/28.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/29.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/3.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/30.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/31.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/32.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/33.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/34.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/35.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/36.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/37.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/38.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/39.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/4.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/40.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/41.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/42.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/43.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/44.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/45.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/46.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/47.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/48.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/49.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/5.1.1.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/5.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/50.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/51.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/52.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/53.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/54.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/55.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/56.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/57.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/58.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/59.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/6.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/60.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/7.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/8.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/9.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/arf1.txt' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/arf2.txt' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/arf3.txt' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/arf4.txt' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/arf5.txt' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/arf6.txt' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/exchange1.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/exchange2.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/exchange3.eml' => array(
                      1, 1, 0, 1, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/hotmailbounce.txt' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/testfile.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'PHP-Bounce-Handler/unsubscribe.txt' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'tmail_bouncer/aol.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'tmail_bouncer/box_full.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'tmail_bouncer/legit_multipart.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'tmail_bouncer/legit_with_quota.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'tmail_bouncer/out_of_office.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'tmail_bouncer/verizon.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'tmail_bouncer/yahoo.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
                  // @todo review
                  'tmail_bouncer/yahoo_legit.eml' => array(
                      1, 0, 1, 0, 0,
                      '', '', '', '',
                  ),
             */
        ];

        $self = $this;
        $bmh = new BounceMailHandler();
        $bmh->testMode = true;

        foreach ($testData as $testFile => $expected) {
            list($fetched, $processed, $unprocessed, $deleted, $moved, $ruleNo, $ruleCat, $bounceType, $email) = $expected;

            \ob_start();
            $rc = $bmh->openLocal($this->getMailboxPath(__DIR__ . '/fixtures/' . $testFile));
            \ob_end_clean();

            static::assertTrue($rc, $testFile . ': openLocal');

            $bmh->actionFunction = static function ($msgnum, $bounceType, $email, $subject, $xheader, $remove, $ruleNo, $ruleCat, $totalFetched, $body) use ($self, $testFile, $expected) {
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

            \preg_match('/Match: ([^:]+):([^;]+); ([^;]*); <?([^<]*)/', $output, $matches);
            static::assertSame((string) $ruleNo, $matches[1], $testFile . ': rule_no');
            static::assertSame((string) $ruleCat, $matches[2], $testFile . ': rule_cat');
            static::assertSame((string) $bounceType, $matches[3], $testFile . ': bounce_type'); // false
            static::assertSame((string) $email, $matches[4], $testFile . ': email');
        }
    }

    /**
     * @see https://github.com/voku/PHPMailer-BMH/issues/23
     */
    public function testDsnFolderFull()
    {
        $dsnReport = "Final-Recipient: rfc822; user@example.com\r\n"
            . "Action: failed\r\n"
            . "Status: 5.2.5\r\n"
            . "Diagnostic-Code:550 5.2.5 %s\r\n";

        $result = \bmhDSNRules('Delivery failed.', \sprintf($dsnReport, 'Folder full'));

        static::assertSame('0257', $result['rule_no']);
        static::assertSame('full', $result['rule_cat']);
        static::assertSame('soft', $result['bounce_type']);
        static::assertSame(0, $result['remove']);
        static::assertSame('user@example.com', $result['email']);

        // "full" as part of another word says nothing about the size of the folder
        $result = \bmhDSNRules('Delivery failed.', \sprintf($dsnReport, 'Folder fully synchronized'));

        static::assertSame('unrecognized', $result['rule_cat']);
    }

    /**
     * The recipient is fine if the server rejected the sender or only asked to try it again later.
     */
    public function testSenderProblemsDoNotRemoveTheRecipient()
    {
        // 'diagnostic text' => 'rule_no'
        $senderRejected = [
            // sender not authenticated or blocked
            "550-5.7.26 Your email has been blocked because the sender is unauthenticated.\r\n 550-5.7.26 Gmail requires all senders to authenticate with either SPF or DKIM." => '0259',
            "550-5.7.1 [192.0.2.1] Gmail has detected that this message is likely suspicious\r\n due to the very low reputation of the sending IP address. To best protect our\r\n users from spam, the message has been blocked." => '0259',
            '550 5.1.8 Access denied, bad outbound sender' => '0259',
            '550 5.7.501 Access denied, spam abuse detected' => '0259',
            '550 5.7.506 Access Denied, Bad HELO' => '0259',
            '550 5.7.507 Access denied, rejected by recipient' => '0259',
            '550 5.7.509 Access denied, sending domain example.com does not pass DMARC verification and has a DMARC policy of reject.' => '0259',
            '550 5.7.511 Access denied, banned sender[192.0.2.1].' => '0259',
            "550 5.7.515 Access denied, sending domain example.com doesn't meet the required authentication level." => '0259',
            '550 5.7.606 Access denied, banned sending IP [192.0.2.1].' => '0259',
            '550 5.7.708 Service unavailable. Access denied, traffic not accepted from this IP.' => '0259',
            '554 5.7.1 <unknown[192.0.2.1]>: Client host rejected: Access denied' => '0259',
            "550-5.7.26 This mail is unauthenticated, which poses a security risk to the\r\n sender and Gmail users, and has been blocked. The sender must authenticate with\r\n at least one of SPF or DKIM." => '0259',
            '550 5.7.1 <jane@example.net>: Recipient address rejected: Rejected by SPF: 192.0.2.1 is not a designated mailserver for news@example.com' => '0259',
            '550 5.7.510 Access denied, example.net does not accept email over IPv6' => '0259',
            // sender address refused
            '450 4.1.8 <news@example.com>: Sender address rejected: Domain not found' => '0259',
            '550 5.1.8 <news@example.com>: Sender address rejected: Domain not found' => '0259',
            '553 5.7.1 <news@example.com>: Sender address rejected: not owned by user news' => '0259',
            '553 5.7.1 <news@example.com>: Sender address rejected: not logged in' => '0259',
            "554 5.7.1 <news@example.com>: Sender address\r\n rejected: Access denied" => '0259',
            '550 5.1.0 <news@example.com>: Sender address rejected: User unknown in virtual mailbox table' => '0259',
            '553 5.1.8 <news@example.com>... Domain of sender address news@example.com does not exist' => '0259',
            '451 4.1.8 Domain of sender address news@example.com does not resolve' => '0259',
            '550 5.7.23 <jane@example.net>: Recipient address rejected: Message rejected due to: SPF fail - not authorized. Please see http://www.openspf.net/Why?s=mfrom;id=news@example.com;ip=192.0.2.1;r=<UNKNOWN>' => '0259',
            '550 5.7.1 <jane@example.net>: Recipient address rejected: Please see http://www.openspf.org/Why?id=news@example.com&ip=192.0.2.1' => '0259',
            // relay denied
            '554 5.7.1 <jane@example.net>: Relay access denied' => '0260',
            "454 4.7.1 <jane@example.net>: Relay access\r\n denied" => '0260',
            '550 5.7.64 TenantAttribution; Relay Access Denied' => '0260',
            '550 5.7.1 <jane@example.net>... Relaying denied' => '0260',
            '550 5.7.1 Unable to relay for jane@example.net' => '0260',
            '550 relay not permitted' => '0260',
        ];

        foreach ($senderRejected as $text => $ruleNo) {
            $this->assertRule($ruleNo, 'antispam', 0, $this->dsnRules($text), $text);

            // without a delivery report, only the catch-all rules for "550 ..." are affected
            $body = \bmhBodyRules($this->bounceBody($text), '');

            if (\strpos($text, '550') !== 0) {
                $this->assertRule('0000', 'unrecognized', 0, $body, $text);
            } elseif (\strpos($text, 'low reputation') !== false) {
                $this->assertRule('0250', 'antispam', 0, $body, $text);
            } elseif (\strpos($text, 'User unknown') !== false) {
                // an earlier rule than the catch-all rules, not changed
                $this->assertRule('0236', 'unknown', 1, $body, $text);
            } else {
                $this->assertRule('0258', 'antispam', 0, $body, $text);
                static::assertSame('jane@example.net', $body['email'], $text);
            }
        }

        foreach ([
            '450 4.2.0 <jane@example.net>: Recipient address rejected: Greylisted, see http://postgrey.schweikert.ch/help/example.net.html',
            "451 4.7.1 <jane@example.net>: Recipient address rejected:\r\n Greylisting in effect, please come back later",
            '450 4.2.0 <jane@example.net>: Recipient address rejected: Service is unavailable, try again later (greylisted)',
            "450 4.1.1 <jane@example.net>: Recipient address rejected: unverified\r\n address: Address verification in progress",
            '450 4.1.1 <jane@example.net>: Recipient address rejected: unverified address: connect to mx.example.net[192.0.2.3]:25: Connection timed out',
        ] as $text) {
            $this->assertRule('0261', 'defer', 0, $this->dsnRules($text), $text);
            $this->assertRule('0000', 'unrecognized', 0, \bmhBodyRules($this->bounceBody($text), ''), $text);
        }
    }

    public function testSenderProblemsInBodiesWithoutDeliveryReport()
    {
        foreach ([
            "550-5.7.26 Unauthenticated email from example.com is not accepted due to domain's\r\n DMARC policy.",
            '550-5.7.25 [192.0.2.1] The IP address sending this message does not have a PTR record setup',
            '550 5.7.1 Service unavailable; Client host [192.0.2.1] blocked using zen.spamhaus.org',
            "550 5.7.1 Unfortunately, messages from [192.0.2.1] weren't sent. Please contact your Internet service provider since part of their network is on our block list (S3150).",
            '550 5.7.750 Service unavailable. Client blocked from sending from unregistered domains',
            '550 SPF check failed.',
            '550 Sender verify failed',
        ] as $text) {
            $body = \bmhBodyRules($this->bounceBody($text), '');

            $this->assertRule('0258', 'antispam', 0, $body, $text);
            static::assertSame('jane@example.net', $body['email'], $text);

            // a delivery report with only this text did not remove the recipient before
            static::assertSame(0, $this->dsnRules($text)['remove'], $text);

            // the result belongs to the first recipient, also if its answer is wrapped
            foreach (['in reply to', "in reply\r\n    to"] as $words) {
                $dead = \str_replace('in reply to', $words, $this->bounceBody('550 5.4.1 Recipient address rejected: Access denied'));

                $this->assertRule('0048', 'unknown', 1, \bmhBodyRules($dead . $this->bounceBody($text), ''), $dead . $text);
            }
        }
    }

    /**
     * Gmail repeats the code in each line of its answer, so it can be at every position of the text.
     */
    public function testSenderProblemsWithRepeatedCode()
    {
        foreach ([
            ['5.7.26', 'Your email has been blocked because the sender is unauthenticated. Gmail requires all senders to authenticate'],
            ['5.7.26', 'This mail is unauthenticated, which poses a security risk to the sender and Gmail users, and has been blocked. The sender must authenticate'],
            ['5.7.26', 'This mail has been blocked because the sender is unauthenticated. Gmail requires all senders to authenticate with either SPF or DKIM. Authentication results: DKIM = did not pass'],
            ['5.7.26', "Unauthenticated email from example.com is not accepted due to domain's DMARC policy. Please contact the administrator of example.com domain if this was a legitimate mail. To learn about the DMARC initiative, go to https://support.google.com/mail/?p=DmarcRejection"],
            ['5.7.1', "Unauthenticated email from example.com is not accepted due to domain's DMARC policy."],
            ['5.7.25', 'The IP address sending this message does not have a PTR record setup'],
            ['5.7.1', 'The IP address sending this message does not have a PTR record setup'],
            ['5.7.1', 'Gmail has detected that this message is likely suspicious due to the very low reputation of the sending IP address. To best protect our users from spam, the message has been blocked.'],
        ] as list($code, $text)) {
            $words = \explode(' ', $text);

            for ($i = 1, $count = \count($words); $i < $count; ++$i) {
                foreach ([' ', "\r\n    "] as $space) {
                    $answer = '550-' . $code . ' ' . \implode(' ', \array_slice($words, 0, $i))
                        . $space . '550-' . $code . ' ' . \implode(' ', \array_slice($words, $i));

                    static::assertSame(0, $this->dsnRules($answer)['remove'], $answer);

                    $body = \bmhBodyRules($this->bounceBody($answer), '');

                    static::assertSame('antispam', $body['rule_cat'], $answer);
                    static::assertSame(0, $body['remove'], $answer);
                }
            }
        }

        // no broad rule removes the recipient here, only the code counts
        foreach ([
            "550-5.7.1 this message is likely suspicious due to the very low\r\n 550 5.7.1 reputation of the sending IP address.",
            "550-5.7.26 Unauthenticated email from example.com is not accepted due to domain's DMARC policy.",
        ] as $text) {
            $this->assertRule('0269', 'antispam', 0, $this->dsnRules($text), $text);
        }
    }

    public function testKnownSenderTextsDoNotRemoveTheRecipient()
    {
        foreach ($this->knownSenderTexts() as $text => $ruleNo) {
            $this->assertRule('0262', 'antispam', 0, $this->dsnRules($text), $text);

            // wrapped at each position, also with the repeated code
            $words = \explode(' ', $text);

            for ($i = 2, $count = \count($words); $i < $count; ++$i) {
                foreach (["\r\n    ", ' 550-', "\r\n 550-5.7.1 "] as $space) {
                    $wrapped = \implode(' ', \array_slice($words, 0, $i)) . $space . \implode(' ', \array_slice($words, $i));

                    $this->assertRule('0262', 'antispam', 0, $this->dsnRules($wrapped), $wrapped);
                }
            }

            // conflicting diagnostics: the recipient is dead
            foreach ([
                '550 5.1.1 rejected', 'User unknown', 'No such user', 'Invalid recipient', '<jane@example.net> does not exist', 'account inactive', 'mailbox suspended', 'mailbox not found', 'mailbox unavailable', 'mailbox disabled', 'account locked', 'The mailbox is blocked', 'User jane.doe is blocked', 'Account is closed and has been blocked', 'account for jane@example.net is blocked', 'Mailbox <' . \str_repeat('jane', 20) . '@example.net> unavailable',
                'Invalid user', 'Invalid account', 'Invalid mailbox', 'Invalid address', 'No such account', 'No such mailbox', 'No such address', 'No such recipient',
                'Unknown user', 'Unknown recipient', 'Unknown address', 'Recipient unknown', 'Address unknown',
                'Account expired', 'User disabled', 'Account closed due to inactivity', 'Mailbox deactivated', 'deactivated mailbox', 'Account discontinued',
                'Invalid recipients', 'No such users', 'Localuser unknown',
                'User not found', 'Recipient not found', 'Account not found', 'Address not found', 'Recipient no longer exists', 'Address no longer exists', 'No mailbox here by that name', 'not a valid mailbox', 'Not our customer',
            ] as $dead) {
                foreach ([$dead . '. ' . $text, $text . '. ' . $dead] as $conflict) {
                    $result = $this->dsnRules($conflict);

                    static::assertNotSame('0262', $result['rule_no'], $conflict);
                    static::assertSame($this->isRemovedConflict($conflict) ? 1 : 0, $result['remove'], $conflict);
                }
            }

            // the address can stand next to the words without a space
            foreach (['<%s>:User unknown', '%s:does not exist', 'No such user:%s', 'No such user<%s>', 'Invalid recipient:<%s>', 'mailbox:%s not found', '<%s>,mailbox disabled', 'account:<%s> locked', 'User <%s> unknown', 'Account (%s): blocked', 'mailbox jane: blocked', 'Blocked: account jane', 'account status: blocked'] as $dead) {
                $dead = \sprintf($dead, 'jane@example.net');

                foreach ([$dead . '. ' . $text, $text . '. ' . $dead] as $conflict) {
                    static::assertSame($this->isRemovedConflict($conflict) ? 1 : 0, $this->dsnRules($conflict)['remove'], $conflict);
                }
            }

            // without a Diagnostic-Code rule 0262 does not apply
            $remove = \in_array($ruleNo, ['0143', '0208'], true) ? 1 : 0;
            $report = "Final-Recipient: rfc822; jane@example.net\r\nAction: failed\r\nStatus: 5.0.0\r\n";
            $answer = "<jane@example.net>:\r\n" . $text . "\r\n";

            foreach ([$answer, $answer . "\r\n<other@example.org>:\r\n" . $text . "\r\n"] as $message) {
                static::assertSame($remove, \bmhDSNRules($message, $report)['remove'], $message);
            }

            $message = "<jane@example.net>:\r\n550 User unknown\r\n\r\n<other@example.org>:\r\n" . $text . "\r\n";
            static::assertSame(1, \bmhDSNRules($message, $report)['remove'], $message);

            $this->assertRule($ruleNo, \bmhDSNRules($answer, $report)['rule_cat'], $remove, \bmhDSNRules($answer, $report), $answer);
        }

        // the fixtures contain one of the texts, wrapped
        $mail = \str_replace("\r\n", "\n", (string) \file_get_contents(__DIR__ . '/fixtures/mail-deliverystatus-bounceparser/rcpthosts.msg'));

        static::assertSame(1, \preg_match('/^Final-Recipient:.*?(?=\n\n)/ims', $mail, $report));
        $this->assertRule('0262', 'antispam', 0, \bmhDSNRules('', $report[0]), 'rcpthosts.msg');
    }

    public function testKnownSenderTextsBelongToTheFirstRecipient()
    {
        $block = "\r\nFinal-Recipient: rfc822; %s\r\nAction: failed\r\nStatus: 5.0.0\r\n";
        $code = "Diagnostic-Code: smtp; %s\r\n";
        $mta = "Reporting-MTA: dns; mx.example.com\r\n";
        $jane = \sprintf($block, 'jane@example.net');
        $other = \sprintf($block, 'other@example.org');
        $dead = \sprintf($code, '550 5.1.1 User unknown');

        foreach ($this->knownSenderTexts() as $text => $ruleNo) {
            $sender = \sprintf($code, $text);

            // dead first, both rejected because of the sender, dead second
            static::assertSame(1, \bmhDSNRules('', $mta . $jane . $dead . $other . $sender)['remove'], $text);
            $this->assertRule('0262', 'antispam', 0, \bmhDSNRules('', $mta . $jane . $sender . $other . $sender), $text);
            $this->assertRule('0262', 'antispam', 0, \bmhDSNRules('', $mta . $jane . $sender . $other . $dead), $text);

            // only the second recipient has a (not empty) Diagnostic-Code: it says nothing about the first one
            foreach (['', "Diagnostic-Code:\n"] as $empty) {
                $report = \str_replace("\r\n", "\n", $mta . $jane . $empty . $other . $sender);
                $result = \bmhDSNRules('', $report);

                $this->assertRule('0000', 'unrecognized', 0, $result, $report);
            }

            foreach (['"jane doe"@example.net', 'JANE@example.net', '<jane@example.net>', 'jane@example.net (Jane)', '(Jane) jane@example.net'] as $address) {
                $this->assertRule('0262', 'antispam', 0, \bmhDSNRules('', \sprintf($block, $address) . $sender), $address . $text);
            }

            $folded = \str_replace('Final-Recipient: ', "Final-Recipient:\r\n ", $jane);
            $this->assertRule('0262', 'antispam', 0, \bmhDSNRules('', $folded . $sender), $folded . $text);

            // the code belongs to a similar address, the returned address is in the next block
            $similar = \sprintf($block, 'notjane@example.net') . $sender . "\r\nOriginal-Recipient: rfc822; jane@example.net" . $jane . $dead;
            $result = \bmhDSNRules('', $mta . $similar);

            static::assertSame('jane@example.net', $result['email'], $text);
            static::assertSame(['0125', 1], [$result['rule_no'], $result['remove']], $text);

            // two codes for one recipient
            $result = \bmhDSNRules('', $mta . $jane . $sender . $dead);

            // the two codes are contradictory
            $expected = $ruleNo === '0000' && \strpos($text, '5.7.') !== false ? '0269' : $ruleNo;

            static::assertSame([$expected, \in_array($ruleNo, ['0143', '0208'], true) ? 1 : 0], [$result['rule_no'], $result['remove']], $text);
        }
    }

    public function testOtherTextsKeepTheirResult()
    {
        foreach ([
            '550 5.7.1 Your email has been blocked because of its content' => ['0269', 'antispam', 0],
            '550 5.7.1 Your IP address has been blocked because reverse DNS was not found' => ['0262', 'antispam', 0],
            '550 5.7.1 Recipient address rejected: blocked using zen.spamhaus.org, PTR not found' => ['0262', 'antispam', 0],
            '550 5.7.1 Your domain has been blocked by user' => ['0269', 'antispam', 0],
            '550 5.2.1 The account is closed and has been blocked' => ['0228', 'inactive', 1],
            '550 <jane@example.net>: mailbox is blocked' => ['0228', 'inactive', 1],
            '550 <jane@example.net>: User status is locked.' => ['0228', 'inactive', 1],
            '550 Sender verify failed' => ['0000', 'unrecognized', 0],
            "550-Verification failed for <news@example.com>\r\n 550-User unknown\r\n 550 Sender verify failed" => ['0125', 'unknown', 1],
            "550-Verification failed for <news@example.com>\r\n 550-No Such User Here\r\n 550-User unknown\r\n 550 Sender verify failed" => ['0125', 'unknown', 1],
            '554 Transaction failed' => ['0000', 'unrecognized', 0],
        ] as $text => $expected) {
            $this->assertRule($expected[0], $expected[1], $expected[2], $this->dsnRules($text), $text);
        }
    }

    /**
     * Some texts about the recipient are not clear enough, or no rule knows them next to these sender texts.
     */
    private function isRemovedConflict(string $conflict): bool
    {
        // a name between the words, only the sender texts with "No Such User Here" and "Unrouteable address" are still removed
        if (\preg_match('/User jane\.doe is blocked|mailbox jane: blocked/', $conflict)) {
            return \preg_match('/No Such User Here|Unrouteable address/', $conflict) === 1;
        }

        $is_rcpthosts = \strpos($conflict, 'allowed rcpthosts') !== false;
        $is_transaction = \strpos($conflict, 'Transaction failed') !== false;

        if (!$is_rcpthosts && !$is_transaction) {
            return true;
        }

        if (\preg_match('/jane@example\.net>?(?: |:)does not exist/', $conflict)) {
            return false;
        }

        // "Mailbox deactivated. 554-Transaction failed 554-Reject" is still matched by the broad rule 0148
        return !\preg_match($is_rcpthosts ? '/Mailbox deactivated|Blocked: account jane/' : '/\. (?:Mailbox deactivated|Blocked: account jane)$/', $conflict);
    }

    /**
     * @return array<string, string> the text and the rule for it without rule 0262, only 0143 and 0208 take it for a dead recipient
     */
    private function knownSenderTexts(): array
    {
        return [
            '550-5.7.1 [192.0.2.1 12] Our system has detected an unusual rate of unsolicited mail originating from your IP address. To protect our users from spam, mail sent from your IP address has been blocked.' => '0000',
            '550-5.7.28 Gmail has detected an unusual rate of unsolicited mail originating from your IP Netblock. To protect our users from spam, mail sent from your IP Netblock has been blocked.' => '0000',
            '550-5.7.28 Gmail has detected an unusual rate of unsolicited mail originating from your DKIM domain [example.com 35]. To protect our users from spam, mail sent from your domain has been blocked.' => '0000',
            '550-5.7.26 This message does not pass authentication checks (SPF and DKIM both do not pass). SPF check for [example.com] does not pass with ip: [192.0.2.1]. To best protect our users from spam, the message has been blocked.' => '0000',
            "550-5.7.27 Your email has been blocked because SPF authentication didn't pass for this message." => '0000',
            "550-5.7.29 Your email has been blocked because this message wasn't sent over a TLS connection." => '0000',
            "550-5.7.30 Your email has been blocked because DKIM authentication didn't pass for this message." => '0000',
            "550-5.7.32 Your email has been blocked because the sending domain in the From: header isn't aligned with either the authenticated SPF or DKIM organizational domain." => '0000',
            '550 5.7.1 Your IP address has been blocked' => '0000',
            '550 5.7.1 Your email address is blocked due to poor reputation' => '0000',
            '550 Verification failed for <news@example.com> 550-No Such User Here 550 Sender verify failed' => '0143',
            '550 Verification failed for <news@example.com> 550-Unrouteable address 550 Sender verify failed' => '0208',
            '550 Verification failed for <news@example.com> 550-The mail server could not deliver mail to news@example.com. The account or domain may not exist, they may be blacklisted, or missing the proper dns entries. 550 Sender verify failed' => '0000',
            '550 5.7.1 Your email was rejected due to having a domain present in the Spamhaus DBL' => '0147',
            '554 5.7.1 <jane@example.net>: Recipient address rejected: blocked using zen.spamhaus.org' => '0216',
            '554-Transaction failed 554-Reject due to policy restrictions.' => '0000',
            '554 Email rejected due to security policies - https://community.mimecast.com/docs/DOC-1369#554' => '0147',
            "553 sorry, that domain isn't in my list of allowed rcpthosts (#5.7.1)" => '0000',
        ];
    }

    public function testSenderProblemsInRealMails()
    {
        foreach ([
            'node-baunsu/bounce_att.txt'                          => ['0259', 'blacklist.mailrelay.att.net'],
            'PHP-Bounce-Handler/testfile.eml'                     => ['0259', 'Access from ip address'],
            'mail-deliverystatus-bounceparser/junkemailfilter.msg' => ['0259', 'is not allowed to send mail'],
            'mail-deliverystatus-bounceparser/relaying-denied.msg' => ['0260', 'Relaying denied'],
            'mail-deliverystatus-bounceparser/postfix.msg'         => ['0260', 'Relay access denied'],
            'mail-deliverystatus-bounceparser/postfix-orig.msg'    => ['0260', 'Relay access denied'],
            'bouncehammer/17-messages.eml'                        => ['0260', 'Relaying denied. IP name lookup failed'],
        ] as $file => $expected) {
            $mail = \str_replace("\r\n", "\n", (string) \file_get_contents(__DIR__ . '/fixtures/' . $file));

            \preg_match_all('/^(?:Original|Final)-Recipient:.*?(?=\n\n|\n--|\z)/ims', $mail, $reports);
            $found = 0;

            foreach ($reports[0] as $report) {
                if (\strpos((string) \preg_replace('/\s+/', ' ', $report), $expected[1]) !== false) {
                    ++$found;
                    $this->assertRule($expected[0], 'antispam', 0, \bmhDSNRules('', $report), $file);
                }
            }

            static::assertGreaterThan(0, $found, $file);
        }
    }

    public function testTemporaryErrorsNeverRemove()
    {
        // [Status, Diagnostic-Code, message text]
        foreach ([
            ['5.0.0', 'smtp; 450 4.2.0 Mailbox temporarily unavailable', ''],
            ['5.0.0', 'smtp; 450 mailbox unavailable', ''],
            ['5.0.0', 'smtp;450-mailbox unavailable', ''],
            ['5.0.0', 'smtp ; 450 mailbox unavailable', ''],
            ['5.0.0', 'smtp; 452 4.2.1 mailbox temporarily disabled', ''],
            ['5.0.0', "smtp; 452\r\n 4.2.1 mailbox temporarily disabled", ''],
            ['5.0.0', 'X-Postfix; host mx.example.net[192.0.2.3] said: 450 User unknown', ''],
            ['5.0.0', 'X-Postfix; host mx.example.net[192.0.2.3] said: 4.2.0 User unknown', ''],
            ['5.0.0', 'smtp; User unknown (#4.3.0)', ''],
            ['4.4.1', 'X-Postfix; connect to mx.example.net[192.0.2.3]:25: No route to host', ''],
            ['4.4.3', '', '451 example.net: Name server timeout'],
            // contradictory codes
            ['4.4.7', 'smtp; 550 5.1.1 User unknown', ''],
            ['4.4.7', '', '550 5.1.1 User unknown'],
            ['5.0.0', 'smtp; 550 4.2.1 mailbox temporarily disabled', ''],
            ['5.4.7', 'smtp; 554 5.4.7 Message expired, last error: 450 4.2.0 Mailbox unavailable', ''],
            ['5.4.7', 'smtp; 554 5.4.7 Message expired 450 4.2.0 Mailbox unavailable', ''],
            ['5.1.1', 'smtp; 450 4.1.1 undeliverable address: host mx.example.net[192.0.2.3] said: 550 5.1.1 User unknown', ''],
        ] as $report) {
            $this->assertRule('0263', 'defer', 0, $this->dsnReport($report[0], $report[1], $report[2]), \implode(' | ', $report));
            static::assertSame('soft', $this->dsnReport($report[0], $report[1], $report[2])['bounce_type']);
        }

        foreach (['boxbe-cr.msg' => 'bloggs.fred@googlemail.com', 'boxbe-cr2.msg' => 'recipient@example.net'] as $file => $email) {
            $mail = \str_replace("\r\n", "\n", (string) \file_get_contents(__DIR__ . '/fixtures/mail-deliverystatus-bounceparser/' . $file));

            static::assertSame(1, \preg_match('/^Reporting-MTA:.*?(?=\n--)/ims', $mail, $report), $file);

            // the text before the report
            $message = (string) \strstr($mail, $report[0], true);
            $result = \bmhDSNRules($message, $report[0]);

            static::assertSame($email, $result['email'], $file);
            $this->assertRule('0263', 'defer', 0, $result, $file);
        }
    }

    public function testRulesWithoutEvidenceNeedAClearCode()
    {
        // 'rule_no' => [rule_cat, Diagnostic-Code, message text], the rule 0203 is missing because 0260 has the same text
        $rules = [
            '0108' => ['unknown', 'Relay access is prohibited', ''],
            '0118' => ['dns_unknown', '', 'example.net: Name server timeout'],
            '0119' => ['dns_unknown', '', 'jane@example.net... Deferred: Connection timed out with example.net.'],
            '0121' => ['dns_unknown', '', 'jane@example.net... Deferred: Name server: example.net.: host name lookup failure'],
            '0141' => ['unknown', '', 'jane@example.net... Deferred: No such file or directory'],
            '0151' => ['unknown', 'Message bounced by administrator', ''],
            '0175' => ['command_reject', 'Message refused', ''],
            '0176' => ['other', '', "Delivery to the following recipients failed.\n\n       jane@example.net\n"],
            '0188' => ['dns_unknown', 'connect to 192.0.2.1: No route to host', ''],
            '0189' => ['unknown', 'Access denied', ''],
            '0190' => ['command_reject', 'No permit', ''],
            '0191' => ['command_reject', 'The policy prohibited the mail that you sent', ''],
            '0196' => ['inactive', 'Contact abuse@example.net', ''],
            '0197' => ['command_reject', 'AUTH FAILED', ''],
            '0199' => ['dns_loop', '', 'MX list for example.net points back to mx.example.com'],
            '0204' => ['command_reject', 'not local host example.net', ''],
            '0206' => ['user_reject', 'Sender is not known', ''],
            '0214' => ['unknown', '', '554 5.0.0 Service unavailable'],
            '0215' => ['command_reject', 'Unauthorized relay', ''],
            '0221' => ['command_reject', 'Transaction failed', ''],
            '0223' => ['command_reject', 'Invalid data in message', ''],
            '0224' => ['command_reject', 'Local user only', ''],
            '0225' => ['command_reject', 'You are not permitted to send', ''],
            '0240' => ['dns_unknown', '', 'jane@example.net... Deferred: No route to host'],
            '0241' => ['command_reject', 'relay is not allowed', ''],
            '0245' => ['dns_loop', 'mail for example.net loops back to myself', ''],
        ];

        // [Status, Diagnostic-Code, does the code say that the address is dead?]
        $codes = [
            ['5.0.0', '550 %s', false],
            ['5.0.0', '550 5.7.1 %s', false, ['0269', 'antispam']],
            ['5.3.4', '552 5.3.4 %s', false, ['0268', 'oversize']],
            ['5.0.0', '550 %s, see 5.1.1', false],
            ['5.0.0', '550 5.1.11 %s', false],
            // not in the list of codes
            ['5.1.0', '550 5.1.0 %s', false],
            ['5.1.4', '550 5.1.4 %s', false],
            ['5.2.2', '552 5.2.2 %s', false, ['0267', 'full']],
            ['5.4.4', '550 5.4.4 %s', false],
            ['5.0.0', '550 %s 1550 5.1.1', false],
            ['5.1.1', '550 %s', true],
            ['5.0.0', '550 5.1.1 %s', true],
            ['5.0.0', '550-5.1.10 %s', true],
            ['5.0.0', '550 %s (#5.1.2)', true],
            ['5.0.0', '550 5.1.3 %s', true],
            ['5.0.0', '550 5.1.6 %s', true],
            ['5.0.0', '550 5.2.1 %s', true],
            ['5.0.0', '550 5.7.505 %s', true],
            ['5.0.0', '550 %s 550 5.1.1', true],
        ];

        foreach ($rules as $ruleNo => $rule) {
            foreach ($codes as $code) {
                $result = $this->dsnReport($code[0], 'smtp; ' . \sprintf($code[1], $rule[1]), $rule[2]);

                if ($code[2]) {
                    $this->assertRule((string) $ruleNo, $rule[0], 1, $result, $ruleNo . ': ' . $code[0] . ' ' . $code[1]);
                } elseif ((string) $ruleNo === '0119') {
                    // the next rule has the same number and keeps the recipient
                    $this->assertRule('0119', 'delayed', 0, $result, $ruleNo . ': ' . $code[0] . ' ' . $code[1]);
                } else {
                    $kept = $code[3] ?? ['0000', 'unrecognized'];
                    $this->assertRule($kept[0], $kept[1], 0, $result, $ruleNo . ': ' . $code[0] . ' ' . $code[1]);
                }
            }

            // a temporary code is still clear
            $this->assertRule('0263', 'defer', 0, $this->dsnReport('4.0.0', 'smtp; ' . $rule[1], $rule[2]), (string) $ruleNo);
        }

        // [Status, Diagnostic-Code, message text]
        foreach ([
            ['5.0.0', 'smtp; 554 Message refused', ''],
            ['5.0.0', 'smtp; 554 Transaction failed', ''],
            ['5.0.0', 'smtp; connect to 192.0.2.1: No route to host', ''],
        ] as $report) {
            $this->assertRule('0000', 'unrecognized', 0, $this->dsnReport($report[0], $report[1], $report[2]), \implode(' | ', $report));
        }

        $this->assertRule('0269', 'antispam', 0, $this->dsnReport('5.0.0', 'smtp; 550 5.7.1 Access denied', ''), 'Access denied');
        $this->assertRule('0269', 'antispam', 0, $this->dsnReport('5.0.0', 'smtp; 550 5.7.1 Contact abuse@example.net', ''), 'Contact');
        $this->assertRule('0268', 'oversize', 0, $this->dsnReport('5.0.0', 'smtp; 552 5.3.4 Message size exceeds fixed limit', '554 5.0.0 Service unavailable'), 'size');

        $this->assertRule('0189', 'unknown', 1, $this->dsnRules('550 5.1.1 Access denied'), '5.1.1');
        $this->assertRule('0189', 'unknown', 1, $this->dsnRules('550 5.7.505 Access denied, banned recipient'), '5.7.505');

        // Exchange has no Diagnostic-Code
        $this->assertRule('0176', 'other', 1, $this->dsnReport('5.1.1', '', $rules['0176'][2]), 'Exchange, 5.1.1');
        $this->assertRule('0267', 'full', 0, $this->dsnReport('5.2.2', '', $rules['0176'][2]), 'Exchange, 5.2.2');

        // without a Diagnostic-Code only the Status counts, not the codes in the message text
        $message = "550 5.1.1 Service unavailable\n";
        $this->assertRule('0268', 'oversize', 0, $this->dsnReport('5.3.4', '', $message), $message);
        $this->assertRule('0214', 'unknown', 1, $this->dsnReport('5.1.1', '', $message), $message);

        // the better rule is not hidden anymore
        $text = 'host relay.example.net[192.0.2.9] said: 550 5.4.1 Recipient address rejected: Access denied';
        $this->assertRule('0148', 'unknown', 1, $this->dsnRules($text), $text);
    }

    public function testBroadRulesNeedAClearText()
    {
        // the words stand in the text, but it does not say that the recipient is dead
        foreach ([
            '550 5.7.1 Your address is not whitelisted' => '0269',
            '550 5.7.1 Invalid SPF record for the domain of your address' => '0269',
            '550 5.7.1 <jane@example.net>: Invalid SPF record for the domain of your address' => '0269',
            '550 5.7.1 No valid PTR record for the address 192.0.2.1' => '0269',
            '550 5.7.1 Unknown sender address' => '0269',
            '550 5.7.1 <jane@example.net>: Unknown sender address' => '0269',
            '550 5.7.1 Sender address unknown' => '0269',
            '550 5.7.1 Sender address rejected.' => '0259',
            '550 5.7.25 Client host rejected, address not found in DNS' => '0102',
            '550 5.7.25 IP address not found in reverse DNS' => '0269',
            '550 5.7.1 <jane@example.net>: Recipient address rejected: Too many messages' => '0269',
            '550 5.7.1 Bad reputation of your address' => '0269',
            '550 5.7.1 Email restricted by content policy' => '0269',
            '550 5.7.1 Email with this attachment is not allowed' => '0269',
            '550 5.7.1 Message to user rejected, unknown reason' => '0269',
            '550 Your account has been suspended for sending spam' => '0000',
            '550 5.7.1 <news@example.com> does not exist, user' => '0269',
            '550 Superuser disabled' => '0000',
            '550 5.7.1 <account%unknown%x@example.org>: Sender not permitted' => '0269',
            '550 5.7.1 Invalid User-Agent' => '0269',
            '550 5.7.1 IP-address not found' => '0269',
            '550 5.7.1 non-recipient rejected' => '0269',
            '550 User joe unknown' => '0000',
            "5.1.0 - Unknown address error 550-'5.7.1 <jane@example.net>... Access denied' (delivery attempts: 0)" => '0269',
            // from the comments of the rules 0202, 0220 and 0209
            '550-"The recipient cannot be verified.  Please check all recipients of this' => '0000',
            '550 This account is not allowed...jane@example.net' => '0000',
            '553 mailbox jane@example.net is restricted' => '0000',
        ] as $text => $ruleNo) {
            $result = $this->dsnRules($text);

            static::assertSame([$ruleNo, 0], [$result['rule_no'], $result['remove']], $text);
        }

        // clear texts, most of them are from the comments of the rules
        foreach ([
            'User jane (jane@example.net) not listed in public Name & Address Book' => '0103',
            '554 qq Sorry, no valid recipients (#5.1.3)' => '0185',
            '554 qq Sorry, no valid recipients' => '0185',
            '550 - invalid address (#5.5.0)' => '0111',
            '550 Invalid recipient: <jane@example.net>' => '0111',
            '550 <jane@example.net>: Invalid User' => '0111',
            '554 delivery error: dd Sorry your message to jane@example.net cannot be delivered. This account has been disabled or discontinued [#102]. - mta173.mail.tpe.domain.com' => '0114',
            '550 5.1.1 unknown or illegal alias: jane@example.net' => '0128',
            '550 unknown or illegal alias: jane@example.net' => '0128',
            '550 5.7.1 Requested action not taken: mailbox not available' => '0122',
            '550 Requested action not taken: mailbox unavailable' => '0122',
            '550 User (jane@example.net) unknown.' => '0125',
            '553 5.3.0 <jane@example.net>... Addressee unknown, relay=[111.111.111.000]' => '0125',
            '550 user disabled' => '0114',
            '550 MAILBOX NOT FOUND' => '0136',
            '550 Mailbox ( jane@example.net ) not found or inactivated' => '0136',
            '550 <jane@example.net> recipient rejected' => '0148',
            '550 <jane@example.net>: Recipient address rejected.' => '0148',
            '550 #5.1.0 Address rejected.' => '0148',
            '501 #5.1.1 bad address jane@example.net' => '0160',
            "5.1.0 - Unknown address error 540-'Error: Wrong recipients' (delivery attempts: 0)" => '0159',
            '550 Command RCPT User <jane@example.net> not OK' => '0186',
            '550 5.1.1 <jane@example.net>... email address lookup in domain map failed' => '0195',
            '550 jane@example.net:user not exist' => '0205',
            "550 sorry, that recipient doesn't exist (#5.7.1)" => '0205',
            '550 <jane@example.net>: inactive user' => '0135',
            '550 jane@example.net Account Inactive' => '0155',
            '550 User suspended' => '0183',
            '550 account expired' => '0183',
            '553 5.3.0 <jane@example.net>... Recipient address no longer exists' => '0184',
            '550 <jane@example.net>: User status is locked.' => '0228',
            "550-The email account that you tried to reach\r\n 550-does not exist" => '0205',
            '550 Recipient(s) unknown' => '0125',
            '550 Localuser unknown' => '0125',
        ] as $text => $ruleNo) {
            $result = $this->dsnRules($text);

            static::assertSame([$ruleNo, 1], [$result['rule_no'], $result['remove']], $text);
        }

        // these two rules read the message text, also if there is a Diagnostic-Code
        foreach ([
            '0107' => ["<jane@example.net>\n503 All recipients are invalid", "<jane@example.net>\n503 The email has an invalid header"],
            '0244' => ['jane@example.net; Failed; (bad destination mailbox address)', 'Bad reputation of the address'],
        ] as $ruleNo => $texts) {
            $result = $this->dsnReport('5.0.0', 'smtp; 550 failed', $texts[0]);

            static::assertSame([(string) $ruleNo, 1], [$result['rule_no'], $result['remove']], $texts[0]);
            $this->assertRule('0000', 'unrecognized', 0, $this->dsnReport('5.0.0', 'smtp; 550 failed', $texts[1]), $texts[1]);
        }

        // special characters in the returned address
        foreach (["o'brien@example.net", 'a%b@example.net', 'user%example.com@example.net', 'a+b.c@example.net', '"a..b"@example.net'] as $address) {
            foreach (['mailbox %s not found', 'mailbox <%s> not found', "mailbox '%s' not found"] as $text) {
                $text = \sprintf($text, $address);
                $report = 'Final-Recipient: rfc822; ' . $address . "\nAction: failed\nStatus: 5.0.0\nDiagnostic-Code: smtp; 550 5.7.1 " . $text . "\n";

                $this->assertRule('0136', 'unknown', 1, \bmhDSNRules('', $report), $report);
            }
        }

        // an absurdly long returned address
        $report = 'Final-Recipient: rfc822; ' . \str_repeat('a', 40000) . "@example.net\nAction: failed\nStatus: 5.0.0\nDiagnostic-Code: smtp; 550 mailbox unavailable\n";
        $this->assertRule('0122', 'unknown', 1, \bmhDSNRules('', $report), 'long address');

        // a very long domain
        $text = 'bad destination mailbox address x@b' . \str_repeat('.b', 20000);
        $this->assertRule('0244', 'unknown', 1, $this->dsnReport('5.0.0', 'smtp; 550 failed', $text), 'long domain');

        // sendmail writes "User unknown" for other reasons, too
        $message = "   ----- The following addresses had permanent fatal errors -----\n<jane@example.net>\n550 5.1.1 <jane@example.net>... User unknown\n";
        $text = 'SMTP; 553 http://www.spamhaus.org/query/bl?ip=192.0.2.222';
        $this->assertRule('0000', 'unrecognized', 0, $this->dsnReport('5.1.3', $text, $message), $text);
        static::assertSame(1, $this->dsnReport('5.1.3', '', $message)['remove']);
    }

    public function testProblemsWithTheSenderAddressNeverRemove()
    {
        // [Status, Diagnostic-Code, rule_no]
        foreach ([
            ['5.1.7', 'smtp; 501 5.1.7 Invalid address', '0264'],
            ['5.0.0', 'smtp; 501 5.1.7 Invalid address', '0264'],
            ['5.1.7', 'smtp; 501 Invalid address', '0264'],
            ['5.1.7', 'smtp; 550 5.1.7 Sender mailbox unavailable', '0264'],
            ['5.1.8', 'smtp; 550-5.1.8 Mailbox unavailable', '0264'],
            ['5.0.0', 'smtp; host mx.example.net[192.0.2.3] said: 550 5.1.8 User unknown', '0264'],
            ['5.0.0', 'smtp; 550 User unknown (#5.1.8)', '0264'],
            ['5.1.7', 'smtp; 550 5.1.7 Access denied', '0264'],
            // contradictory codes
            ['5.1.1', 'smtp; 550 5.1.7 User unknown', '0264'],
            ['5.1.8', 'smtp; 550 5.1.1 User unknown', '0264'],
            // without a code
            ['5.0.0', 'smtp; 550 Sender mailbox unavailable', '0000'],
            ['5.0.0', 'smtp; 550 Sender account disabled', '0000'],
            ['5.0.0', 'smtp; 550 Sender user unknown', '0000'],
            ['5.0.0', "smtp; 550 The sender's email address does not exist", '0000'],
            ['5.0.0', 'smtp; 550 Sender mailbox address unknown', '0000'],
            ['5.0.0', 'smtp; 550 Sender <news@example.com> mailbox not found', '0000'],
            ['5.0.0', 'smtp; 550 Senders mailbox unavailable', '0000'],
            ['5.0.0', 'smtp; 550 Sender accounts disabled', '0000'],
            // a temporary code
            ['4.0.0', 'smtp; 550 5.1.7 User unknown', '0263'],
        ] as $report) {
            $result = $this->dsnReport($report[0], $report[1], '');

            static::assertSame([$report[2], 0], [$result['rule_no'], $result['remove']], \implode(' | ', $report));
        }

        static::assertSame('blocked', $this->dsnReport('5.1.7', 'smtp; 501 5.1.7 Invalid address', '')['bounce_type']);

        // other codes and other words after "sender"
        foreach ([
            '550 5.1.1 User unknown' => '0125',
            '550 5.1.70 User unknown' => '0125',
            '550 User unknown, ticket 5.1.8' => '0125',
            '550 User unknown at 5.1.7.1' => '0125',
            '550 sender ok, user unknown' => '0125',
            '550 sender ok but mailbox unavailable' => '0122',
            '550 Message returned to sender: user unknown' => '0125',
            '550 Returned to sender (user unknown)' => '0125',
        ] as $text => $ruleNo) {
            $this->assertRule($ruleNo, 'unknown', 1, $this->dsnRules($text), $text);
        }

        // without a Diagnostic-Code
        $this->assertRule('0000', 'unrecognized', 0, $this->dsnReport('5.0.0', '', 'Sender mailbox unavailable'), 'sender');
        $this->assertRule('0122', 'unknown', 1, $this->dsnReport('5.0.0', '', "This message was returned to the sender:\r\n\r\nMailbox unavailable: jane"), 'returned');
        $this->assertRule('0114', 'unknown', 1, $this->dsnReport('5.0.0', '', "Returned to sender\r\n\r\nAccount disabled"), 'returned');
        // the code in the message text can belong to another recipient
        $this->assertRule('0125', 'unknown', 1, $this->dsnReport('5.0.0', '', '550 5.1.8 User unknown'), 'message text');

        // only the code of the returned recipient counts
        $jane = "Final-Recipient: rfc822; jane@example.net\nAction: failed\nStatus: %s\nDiagnostic-Code: smtp; 550 %s User unknown\n";
        $other = \str_replace('jane@example.net', 'other@example.org', $jane);
        $report = \sprintf($jane, '5.1.1', '5.1.1') . "\n" . \sprintf($other, '5.1.7', '5.1.7');
        $this->assertRule('0125', 'unknown', 1, \bmhDSNRules('', $report), $report);
        $report = \sprintf($jane, '5.1.7', '5.1.7') . "\n" . \sprintf($other, '5.1.1', '5.1.1');
        $this->assertRule('0264', 'antispam', 0, \bmhDSNRules('', $report), $report);
    }

    public function testNumbersAreNotTemporaryCodes()
    {
        foreach ([
            '550 5.1.1 User unknown',
            '550 User unknown',
            'User unknown',
            '550 5.1.1 User unknown at 4.2.2.1',
            '550 5.1.1 User unknown (server 4.5.6)',
            '550 5.1.1 User unknown, ticket 450',
            '550 5.1.1 User unknown, ticket: #450',
            '550 5.1.1 User unknown, order 450 of 500',
            'host mx.example.net[4.2.2.1] said: 550 5.1.1 User unknown',
            'host 4.2.2.1: 4.2.2.1 User unknown',
        ] as $text) {
            $this->assertRule('0125', 'unknown', 1, $this->dsnRules($text), $text);
        }

        // the message text can be about another recipient
        $this->assertRule('0125', 'unknown', 1, $this->dsnReport('5.1.1', '', '450 4.2.0 User unknown'), 'message text');
    }

    public function testOtherRecipientsNeverChangeTheResult()
    {
        $block = "Final-Recipient: rfc822; %s\r\nAction: %s\r\nStatus: %s\r\n";
        $mta = "Reporting-MTA: dns; mx.example.com\r\n";
        $jane = 'jane@example.net';
        $dead = "Diagnostic-Code: smtp; 550 5.1.1 User unknown\r\n";
        $temporary = "Diagnostic-Code: smtp; 450 4.2.0 Mailbox unavailable\r\n";

        // 'first recipient' => [rule_no, rule_cat, remove, status_code, action]
        $reports = [
            \sprintf($block, $jane, 'failed', '5.1.1') . $dead      => ['0125', 'unknown', 1, '5.1.1', 'failed'],
            \sprintf($block, $jane, 'failed', '4.2.0') . $temporary => ['0263', 'defer', 0, '4.2.0', 'failed'],
            \sprintf($block, $jane, 'delayed', '4.0.0')             => ['0110', 'delayed', 0, '4.0.0', 'delayed'],
            \sprintf($block, $jane, 'failed', '5.0.0')              => ['0000', 'unrecognized', 0, '5.0.0', 'failed'],
            "Final-Recipient: rfc822; jane@example.net\r\n"         => ['0000', 'unrecognized', 0, '', ''],
        ];
        $others = [
            \sprintf($block, 'other@example.org', 'failed', '5.1.1') . $dead,
            \sprintf($block, 'other@example.org', 'failed', '4.2.0') . $temporary,
            \sprintf($block, 'other@example.org', 'delayed', '4.0.0'),
        ];

        foreach ($reports as $report => $expected) {
            foreach ($others as $other) {
                // the empty line between the recipients can be missing
                foreach (["\r\n", ''] as $line) {
                    foreach (['', $jane] as $original) {
                        $first = $original === '' ? $report : 'Original-Recipient: rfc822; ' . $original . "\r\n" . $report;
                        $second = $original === '' ? $other : "Original-Recipient: rfc822; other@example.org\r\n" . $other;
                        $text = $mta . "\r\n" . $first . $line . $second;
                        $result = \bmhDSNRules('', $text);

                        static::assertSame($jane, $result['email'], $text);
                        static::assertSame([$expected[3], $expected[4]], [$result['status_code'], $result['action']], $text);
                        $this->assertRule($expected[0], $expected[1], $expected[2], $result, $text);
                    }
                }
            }
        }

        // the first recipient has no email address, so the second one is returned
        foreach (['Final-Recipient', 'Original-Recipient'] as $field) {
            foreach (["\r\n", ''] as $line) {
                foreach (['LOCAL; joe', 'x400; /S=joe/', 'unknown; joe'] as $address) {
                    $report = $field . ': ' . $address . "\r\n%s" . $line . $field . ": rfc822; jane@example.net\r\n%s";
                    $failed = "Action: failed\r\nStatus: %s\r\n";
                    $isDead = \sprintf($failed, '5.1.1') . $dead;
                    $isTemporary = \sprintf($failed, '4.2.0') . $temporary;

                    $this->assertRule('0263', 'defer', 0, \bmhDSNRules('', \sprintf($report, $isDead, $isTemporary)), $report);
                    $this->assertRule('0125', 'unknown', 1, \bmhDSNRules('', \sprintf($report, $isTemporary, $isDead)), $report);
                }
            }
        }

        // all orders of the fields: the result is the same as for the returned recipient alone
        $orders = [
            'final'          => "Final-Recipient: rfc822; %1\$s\r\n",
            'original'       => "Original-Recipient: rfc822; %1\$s\r\n",
            'original final' => "Original-Recipient: rfc822; %1\$s\r\nFinal-Recipient: rfc822; %1\$s\r\n",
            'final original' => "Final-Recipient: rfc822; %1\$s\r\nOriginal-Recipient: rfc822; %1\$s\r\n",
        ];
        $fields = [
            "Action: failed\r\nStatus: 5.1.1\r\n" . $dead,
            "Action: failed\r\nStatus: 4.2.0\r\n" . $temporary,
            "Action: failed\r\nStatus: 5.0.0\r\n",
            "Action: delayed\r\nStatus: 4.0.0\r\n",
            "Action: failed\r\n" . $dead,
        ];

        foreach ($orders as $firstOrder => $first) {
            foreach ($orders as $secondOrder => $second) {
                foreach ($fields as $firstFields) {
                    foreach ($fields as $secondFields) {
                        // an Original-Recipient is preferred
                        $isSecond = $firstOrder === 'final' && $secondOrder !== 'final';
                        $email = $isSecond ? 'other@example.org' : $jane;
                        $alone = \bmhDSNRules('', \sprintf($isSecond ? $second : $first, $email) . ($isSecond ? $secondFields : $firstFields));
                        $blocks = [\sprintf($first, $jane) . $firstFields, \sprintf($second, 'other@example.org') . $secondFields];

                        $report = $mta . "\r\n" . \implode("\r\n", $blocks);
                        static::assertSame($alone, \bmhDSNRules('', $report), $report);

                        // without the empty line, the blocks are only clear if both have the same fields
                        $report = $mta . "\r\n" . \implode('', $blocks);
                        $result = \bmhDSNRules('', $report);
                        static::assertSame($email, $result['email'], $report);

                        if ($firstOrder === $secondOrder) {
                            static::assertSame($alone, $result, $report);
                        } elseif ($result['remove'] === 1) {
                            static::assertSame($alone, $result, $report);
                        }
                    }
                }
            }
        }

        // only one of the recipients has an Original-Recipient and the empty line is missing: nobody can say whose fields these are
        $original = "Original-Recipient: rfc822; jane@example.net\r\n";
        $isDead = \sprintf($block, 'other@example.org', 'failed', '5.1.1') . $dead;
        $isUnclear = \sprintf($block, $jane, 'failed', '5.0.0');

        foreach ([$isDead . $original . $isUnclear, $original . $isUnclear . $isDead] as $report) {
            $this->assertRule('0000', 'unrecognized', 0, \bmhDSNRules('', $report), $report);
        }

        // one recipient: the order of the fields and an empty line do not matter
        foreach ([
            "Final-Recipient: rfc822; jane@example.net\r\nAction: failed\r\nStatus: 5.1.1\r\nOriginal-Recipient: rfc822; jane@example.net\r\n" . $dead,
            "Original-Recipient: rfc822; jane@example.net\r\n\r\nFinal-Recipient: rfc822; jane@example.net\r\nAction: failed\r\nStatus: 5.1.1\r\n" . $dead,
            "Final-Recipient: rfc822; jane@example.net\r\n\r\nAction: failed\r\nStatus: 5.1.1\r\n" . $dead,
        ] as $report) {
            $this->assertRule('0125', 'unknown', 1, \bmhDSNRules('', $report), $report);
        }
    }

    public function testDeadRecipientsAreStillRemoved()
    {
        // 'diagnostic text' => [rule_no and rule_cat of the report, rule_no and rule_cat of the body]
        foreach ([
            "550-5.1.1 The email account that you tried to reach does not exist. Learn more at\r\n https://support.google.com/mail/?p=NoSuchUser" => ['0205', 'unknown', '7770', 'unknown'],
            '550-5.2.1 The email account that you tried to reach is disabled. Learn more at https://support.google.com/mail/?p=DisabledUser' => ['0114', 'unknown', '0048', 'unknown'],
            '550 5.1.10 RESOLVER.ADR.RecipientNotFound; Recipient jane@example.net not found by SMTP address lookup' => ['0136', 'unknown', '0048', 'unknown'],
            '550 5.4.1 Recipient address rejected: Access denied.' => ['0148', 'unknown', '0048', 'unknown'],
            '550 5.7.504 [jane@example.net]: Recipient address rejected: Access denied' => ['0148', 'unknown', '0048', 'unknown'],
            '550 5.7.505 Access denied, banned recipient' => ['0189', 'unknown', '0048', 'unknown'],
            '550 5.1.1 <jane@example.net>: Recipient address rejected: User unknown in virtual mailbox table' => ['0128', 'unknown', '0236', 'unknown'],
            '550 5.1.1 <jane@example.net>: Recipient address rejected: User unknown in local recipient table' => ['0128', 'unknown', '0236', 'unknown'],
            '550 5.1.1 <jane@example.net>: Recipient address rejected: undeliverable address: host mx.example.net[192.0.2.3] said: 550 5.1.1 User unknown' => ['0125', 'unknown', '0236', 'unknown'],
            '550 5.7.1 <jane@example.net>: Recipient address rejected: Access denied' => ['0148', 'unknown', '0048', 'unknown'],
            '550 5.1.2 <jane@example.net>: Recipient address rejected: Domain not found' => ['0136', 'unknown', '0048', 'unknown'],
            '550 Unrouteable address' => ['0208', 'dns_unknown', '0179', 'unknown'],
            '550 <jane@example.net>: User status is locked.' => ['0228', 'inactive', '0048', 'unknown'],
        ] as $text => $expected) {
            $this->assertRule($expected[0], $expected[1], 1, $this->dsnRules($text), $text);
            $this->assertRule($expected[2], $expected[3], 1, \bmhBodyRules($this->bounceBody($text), ''), $text);
        }

        // "Access denied" alone says nothing about the recipient (the rule for bodies is not changed)
        $text = '550 5.7.1 Access-Denied-XM.SSR-001';
        $this->assertRule('0269', 'antispam', 0, $this->dsnRules($text), $text);
        $this->assertRule('0048', 'unknown', 1, \bmhBodyRules($this->bounceBody($text), ''), $text);

        $text = '450 4.1.1 <jane@example.net>: Recipient address rejected: undeliverable address: mailbox does not exist';
        $this->assertRule('0263', 'defer', 0, $this->dsnRules($text), $text);

        // neither the name nor the address of the reporting host says something about the sender
        foreach (['relay.example.net[192.0.2.9]', 'mx.example.net[25.5.1.8]'] as $host) {
            $text = 'host ' . $host . ' said: 550 5.4.1 Recipient address rejected: Access denied';
            $result = $this->dsnRules($text);

            static::assertSame('unknown', $result['rule_cat'], $text);
            static::assertSame(1, $result['remove'], $text);
        }

        $text = '550 5.4.1 Recipient address rejected: Access denied';
        $this->assertRule('0048', 'unknown', 1, \bmhBodyRules($this->bounceBody($text, 'relay.example.net'), ''), $text);

        // the result belongs to the first recipient, the second one was rejected because of the sender
        $body = $this->bounceBody($text)
            . \str_replace('jane@', 'other@', $this->bounceBody('550 5.7.509 Access denied, sending domain example.com does not pass DMARC verification.'));

        foreach ([' ', "\r\n    "] as $space) {
            // the line can be wrapped at each position
            foreach (['in reply', 'reply to', 'to RCPT', 'RCPT TO', 'TO command'] as $words) {
                $wrapped = (string) \preg_replace('/' . $words . '/', \str_replace(' ', $space, $words), $body, 1);
                $result = \bmhBodyRules($wrapped, '');

                $this->assertRule('0048', 'unknown', 1, $result, $wrapped);
                static::assertSame('jane@example.net', $result['email'], $wrapped);
            }
        }
    }

    public function testCodeOrKnownDomainTextIsEnough()
    {
        // [Status, Diagnostic-Code, rule_no, remove]
        foreach ([
            ['5.1.1', 'smtp; 550 5.1.1 RESOLVER.ADR.RecipNotFound; not found', '0265', 1],
            ['5.0.0', 'smtp; 550 5.1.10 not here', '0265', 1],
            ['5.0.0', 'smtp; 550 5.1.2 no', '0265', 1],
            ['5.0.0', 'smtp; 501 5.1.3 no', '0265', 1],
            ['5.0.0', 'smtp; 550 5.1.6 recipient no longer on server: jane@example.net', '0265', 1],
            ['5.0.0', 'smtp; 525 5.7.13 no', '0265', 1],
            ['5.0.0', 'smtp; host mx.example.net[192.0.2.3] said: 550 5.7.505 no', '0265', 1],
            ['5.1.1', '', '0265', 1],
            // no code where the answer starts
            ['5.0.0', 'smtp; 550 No permit, see 5.1.1', '0000', 0],
            // the answer counts, not the Status
            ['5.1.1', 'smtp; 550 no', '0000', 0],
            // contradictory codes
            ['5.1.1', 'smtp; 550 5.1.1 5.7.1 no', '0269', 0],
            ['5.0.0', 'smtp; 550 5.1.1 no, 550 5.4.1 no', '0000', 0],
            ['5.0.0', "smtp; 550 5.1.2 No such domain\r\n 552 5.2.2 no", '0267', 0],
            ['5.0.0', 'smtp; 550 5.1.1 ' . \str_repeat('x', 500000) . ' 192.0.2.1', '0000', 0],
            // a mailbox that gets too many mails
            ['5.2.1', 'smtp; 550-5.2.1 The user you are trying to contact is receiving mail at a rate that', '0000', 0],
            // about the server of the sender
            ['5.1.1', 'smtp; 550 5.1.1 <jane@example.net> - 203.0.113.222 has sent to too many recipients this hour.', '0000', 0],
            ['5.1.1', 'smtp; 550 5.1.1 no, 2001:db8:0:1::25 has sent to too many recipients', '0000', 0],
            ['5.1.1', 'smtp; 550 5.1.1 <jane@example.net> [IPv6:2001:db8::25] has sent to too many recipients', '0000', 0],
            ['5.1.1', 'smtp; 550 5.1.1 no, too many mails from 203.0.113.222.', '0000', 0],
            // other codes keep the recipient
            ['5.0.0', 'smtp; 550 4.1.1 no', '0263', 0],
            ['4.1.1', 'smtp; 550 5.1.1 no', '0263', 0],
            ['5.0.0', 'smtp; 550 5.1.8 no', '0264', 0],
            ['5.0.0', 'smtp; 552 5.2.2 no', '0267', 0],
            ['5.0.0', 'smtp; 552 5.2.3 no', '0268', 0],
            ['5.0.0', 'smtp; 552 5.3.4 no', '0268', 0],
            ['5.0.0', 'smtp; 550 5.7.1 no', '0269', 0],
            // new clear texts
            ['5.0.0', 'X-Notes; User jane (jane@example.net) not listed in Domino Directory', '0103', 1],
            ['5.0.0', 'smtp; 550 5.0.0 invalid domain name', '0000', 0],
            ['5.0.0', 'smtp; 550 we do not know what an unknown host is', '0000', 0],
        ] as $report) {
            $result = $this->dsnReport($report[0], $report[1], '');

            static::assertSame([$report[2], $report[3]], [$result['rule_no'], $result['remove']], \implode(' | ', $report));
        }

        foreach ($this->deadDomainTexts() as $text => $ruleNo) {
            foreach (['%s', '550 %s', '550 5.4.4 %s', "550 no\r\n 554 <jane@example.net>: 550 %s", 'host mx.example.net[192.0.2.3] said: %s', "host mx.example.net[192.0.2.3] said:\r\n    550 %s", "550 5.4.4\r\n\t%s"] as $answer) {
                $answer = \sprintf($answer, $text);

                $this->assertRule($ruleNo, 'dns_unknown', 1, $this->dsnRules($answer), $answer);
            }

            // all of these texts also count in a mail without a report, but not if the failure is temporary
            $this->assertRule($ruleNo, 'dns_unknown', 1, $this->bounce('<jane@example.net>: ' . $text), $text);
            $this->assertRule('0263', 'defer', 0, $this->bounce('<jane@example.net>: 450 ' . $text), $text);
            $this->assertRule('0000', 'unrecognized', 0, $this->bounce('<jane@example.net>: ' . $text, 'Jane <jane@example.net>'), $text);
        }

        $this->assertRule('0266', 'dns_unknown', 1, $this->dsnRules('550 5.4.4 Invalid domain'), 'Invalid domain');

        // these texts are about the sender or its server
        foreach ([
            '517 Domain does not exist: example.com.' => '0000',
            '550 <news@example.com>: domain does not exist' => '0000',
            '550 <news@example.com>... No such domain' => '0000',
            '550 Invalid sender: domain does not exist' => '0000',
            '501 MAIL FROM: invalid domain' => '0000',
            '501 5.5.4 HELO: invalid domain' => '0000',
            '550 unknown host' => '0000',
            "550 <news@example.com>:\r\n    domain does not exist" => '0000',
            "550-Verification failed for <news@example.com>\r\n    550-an MX or SRV record indicated no SMTP service\r\n    550 Sender verify failed" => '0000',
            "550-Sender rejected: <news@example.com>\r\n    550 Domain does not exist" => '0000',
            "550 Sender\r\n    domain does not exist" => '0000',
            "550 Invalid sender:\r\n    domain does not exist" => '0000',
            "550 The Sender's\r\n    Domain does not exist" => '0000',
            "550 Refused:\r\n    Domain does not exist" => '0000',
            "550-Your address was rejected because the\r\n    domain of it is not valid\r\n    550 No such domain" => '0000',
            '550 Domain does not exist (in reply to MAIL FROM command)' => '0000',
            ">>> MAIL From:<news@example.com>\r\n <<< 550 No such domain" => '0000',
            '550 5.7.1 Access denied: unknown host [203.0.113.5]' => '0269',
            '550 5.7.1 No such domain' => '0269',
        ] as $text => $ruleNo) {
            foreach ([$this->dsnRules($text), $this->bounce('<jane@example.net>: ' . $text)] as $result) {
                static::assertSame([$ruleNo, 0], [$result['rule_no'], $result['remove']], $text);
            }
        }

        // a delivery that did not fail
        static::assertSame('0110', \bmhDSNRules('', "Final-Recipient: rfc822; jane@example.net\nAction: delayed\nDiagnostic-Code: smtp; 550 5.1.1 no\n")['rule_no']);
    }

    public function testRecipientOfABounceWithoutReport()
    {
        $server = 'Mail Delivery System <MAILER-DAEMON@mx.example.com>';

        // [text, address, rule_no, remove]
        foreach ([
            // the answer about another recipient never counts
            ["<jane@example.net>: 550 5.1.1 no\n<joe@example.org>: 550 5.7.1 no", 'jane@example.net', '0265', 1],
            ["<joe@example.org>: 550 5.7.1 no\n<jane@example.net>: 550 5.1.1 no", 'joe@example.org', '0269', 0],
            ["550 5.7.1 <jane@example.net>... Message content refused\n550 5.1.1 <bob@example.net>... sorry", 'jane@example.net', '0269', 0],
            ["550 5.1.1 <bob@example.net>... sorry\n550 5.7.1 <jane@example.net>... Message content refused", 'bob@example.net', '0265', 1],
            ["\"jane@example.net\":\nuser unknown\n\"bob@example.net\":\nmailbox full", 'jane@example.net', '0236', 1],
            ["<joe@example.org>: 450 4.2.0 no\n<jane@example.net>: 550 user unknown", 'jane@example.net', '0236', 1],
            ["<joe@example.org>: 550 5.7.1 no\n<jane@example.net>: 450 4.1.1 user unknown", 'joe@example.org', '0269', 0],
            ["<joe@example.org>: 550 5.1.1 no\n<jane@example.net>: 450 4.1.1 user unknown", 'joe@example.org', '0265', 1],
            ["  joe@example.org\n    SMTP error from remote mail server after RCPT TO:<joe@example.org>:\n    host mx [192.0.2.7]: 452 4.2.2 Mailbox full\n  jane@example.net\n    SMTP error from remote mail server after RCPT TO:<jane@example.net>:\n    host mx [192.0.2.7]: 550 5.1.1 User unknown", 'jane@example.net', '0236', 1],
            ["<jane@example.net>:\n192.0.2.9 does not like recipient.\nRemote host said: 550 5.1.10 no\nGiving up on 192.0.2.9.", 'jane@example.net', '0265', 1],
            // the sender is another recipient here
            ["<jane@example.net>: 554 no\n<news@example.com>: 550 5.1.1 no", '', '0000', 0],
            // the reason stands before the address
            ["Your message:\n   From:    news@example.com\n\n550 5.1.1 User unknown\n\nThe following recipients were affected:\n    jane@example.net\n\nOriginal Sender: <news@example.com>", 'jane@example.net', '0128', 1],
            ["Invalid final delivery userid: Jane@example.net\n\nOriginal message follows.\n\nMessage-Id: <1@example.com>\nTo: <jane@example.org>\nFrom: \"News\" <news@example.com>", 'Jane@example.net', '0233', 1],
            // a delivery report in the text
            ["Could not deliver to:\njane@example.net\n\nAction: failed\nFinal-Recipient: rfc822; jane@example.net\nDiagnostic-Code: smtp; 550 5.2.1 <other@example.net>... User Unknown\nStatus: 5.2.1", 'jane@example.net', '0125', 1],
            ['{"bouncedRecipients":[{"emailAddress":"jane@example.net","status":"5.1.1","diagnosticCode":"smtp; 550 5.1.1 user unknown"}],"mail":{"source":"news@example.org"}}', 'jane@example.net', '0125', 1],
            // an address, but no reason
            ["Delivery failed: jane@example.net\n554 5.4.14 Hop count exceeded", 'jane@example.net', '0000', 0],
            ["554 5.4.14 Hop count exceeded\n\nDelivery to the following recipient failed permanently:\n\n    jane@example.net\n", 'jane@example.net', '0000', 0],
            ["Delivery to the following recipients failed.\n\n   jane@example.net\n   joe@example.org\n", 'jane@example.net', '0013', 1],
            ["Delivery to the following recipients failed permanently:\n\n   jane@example.net\n   joe@example.org\n", 'jane@example.net', '0998', 1],
            // unusual addresses are not cut
            ["<o'brien@example.net>: 550 5.1.1 User unknown", "o'brien@example.net", '0236', 1],
            ["'jane@example.net': 550 5.1.1 no", 'jane@example.net', '0265', 1],
            ['<jane=example.net@lists.example.org>: 550 5.1.1 no', 'jane=example.net@lists.example.org', '0265', 1],
            ['<a|b*c{d}@my_host.example.net>: 550 5.1.1 no', 'a|b*c{d}@my_host.example.net', '0265', 1],
            ['<jane@[192.0.2.1]>: 550 5.1.1 no', 'jane@[192.0.2.1]', '0265', 1],
            ['<"jane."@example.net>: 550 5.1.1 no', '"jane."@example.net', '0265', 1],
            ["Your message to \u{201c}jane@example.net\u{201d} could not be delivered.\n550 5.1.1 no", 'jane@example.net', '0265', 1],
            ["Your message to jane@example.net\u{a0}could not be delivered.\n550 5.1.1 no", 'jane@example.net', '0265', 1],
            ["\u{6536}\u{4ef6}\u{4eba}\u{ff1a}jane@example.net\u{ff09}\n550 5.1.1 no", 'jane@example.net', '0265', 1],
            ["Ihre Nachricht an \x84jane@example.net\x93 konnte nicht zugestellt werden:\n550 5.1.1 no", 'jane@example.net', '0265', 1],
            ["\x1b\$B08L>\x1b(Bjane@example.net\n550 5.1.1 no", 'jane@example.net', '0265', 1],
            // an address that was forwarded
            ["  jane@example.net\n    (generated from joe@example.org)\n    an MX or SRV record indicated no SMTP service", 'jane@example.net', '0266', 1],
            ["Delivery to the following recipients failed.\n\n   jane@example.net\n\n550-5.2.1 The user you are trying to contact is receiving mail too quickly.", 'jane@example.net', '0000', 0],
            ["<jane.long-=\nname@example.net>: 550 5.1.1 no", 'jane.long-name@example.net', '0265', 1],
            // a long original mail without header lines behind the answer
            ["<jane@example.net>: 450 4.1.1 User unknown\n" . \str_repeat("> Lorem ipsum dolor sit amet, consectetur\n", 1000), 'jane@example.net', '0263', 0],
            ["<jane@example.net>: 550 5.1.1 no\n" . \str_repeat("> Lorem ipsum dolor sit amet, consectetur\n", 1000), 'jane@example.net', '0265', 1],
            // only the sender, a contact or the text of the original mail: nobody knows who is meant
            ["A message from news@example.com could not be delivered.\n550 5.1.1 User unknown", '', '0236', 0],
            ["Unknown user.\nPlease contact postmaster@example.org", '', '0249', 0],
            ["550 5.1.1 User unknown\n\nReceived: from mx.example.com\nTo: jane@example.net\n\nBest regards\ninfo@example.com", '', '0236', 0],
            ["Reason: User unknown\n\n----- Original message -----\nTo: jane@example.net\nSubject: Offer\n\nBest regards\ninfo@example.org", '', '0236', 0],
            ["550 5.1.1 no such user\nwrite to one@example.org or two@example.org", '', '0000', 0],
            // a mail to the own address, and a named postmaster
            ["RCPT TO:<news@example.com>\n550 5.1.1 User unknown", 'news@example.com', '0236', 1],
            ['<postmaster@example.net>: 550 5.1.1 no', 'postmaster@example.net', '0265', 1],
            ["Your message to jane@example.net could not be delivered.\n\nReason: 550 5.1.1 User unknown\n\nQuestions? Write to:\nhelpdesk@example.org", 'jane@example.net', '0236', 1],
            // temporary
            ["Your mail to jane@example.net failed.\n450 4.1.1 User unknown", 'jane@example.net', '0263', 0],
            [">>> RCPT To:<jane@example.net>\n<<< 451 mailbox not available", 'jane@example.net', '0263', 0],
            ["  Recipient address: jane@example.net\n  Diagnostic code: smtp;450 mailbox unavailable", 'jane@example.net', '0263', 0],
            ["jane@example.net<mailto:jane@example.net>\nRemote Server returned '450 mailbox unavailable'", 'jane@example.net', '0263', 0],
            ["Your message has been\ndelayed.\n\n<jane@example.net>: 550 5.1.1 no", 'jane@example.net', '0263', 0],
            ["Failed address: jane@example.net\n--> RCPT To:<jane@example.net>\n<-- 450 No such user here", 'jane@example.net', '0263', 0],
            ["Your message to jane@example.net could not be delivered.\nThe server said \u{201c}450 mailbox unavailable\u{201d}", 'jane@example.net', '0263', 0],
            ['<jane@example.net>: host mx.example.net[192.0.2.7] said: 460 mailbox unavailable', 'jane@example.net', '0263', 0],
            ["450 4.1.1 temporary error\n<jane@example.net>: 550 5.1.1 no", 'jane@example.net', '0263', 0],
            // other numbers are no reply code
            ["<jane@example.net>: User unknown\n\nExample Inc.\n400 Main Street", 'jane@example.net', '0236', 1],
            ["Your message to jane@example.net could not be delivered: User unknown\n\nHelpdesk: 415-555-1234", 'jane@example.net', '0236', 1],
            ["Your message to jane@example.net could not be delivered: User unknown\n\nHelpdesk: \u{201c}415-555-1234\u{201d}", 'jane@example.net', '0236', 1],
            ["Your message to jane@example.net could not be delivered.\nReason: User unknown\nMessage size: 432 KB", 'jane@example.net', '0236', 1],
            ["Delivery to the following recipient failed permanently:\n\n    jane@example.net\n\nReason: SMTP error 5.1.1", 'jane@example.net', '0998', 1],
            // the original mail is a delivery report, too
            ["<jane@example.net>: 550 5.1.1 no\n\nReturn-Path: <>\n\nFinal-Recipient: rfc822; joe@example.org\nAction: failed\nDiagnostic-Code: smtp; 550 5.1.1 no", 'jane@example.net', '0265', 1],
            ['450 <jane@example.net>... Mailbox unavailable', 'jane@example.net', '0263', 0],
            ['450 4.1.1 <jane@example.net>... User unknown', 'jane@example.net', '0263', 0],
            ["Your message has not yet been delivered to\n  jane@example.net\nDelay reason: mailbox unavailable", 'jane@example.net', '0263', 0],
            ["Your message to <jane@example.net> is delayed\n550 User unknown", 'jane@example.net', '0263', 0],
            ["jane@example.net: No MX found for domain\nPlease note that this is only a temporary failure report.", 'jane@example.net', '0263', 0],
        ] as $bounce) {
            foreach (["\n", "\r\n"] as $newLine) {
                $text = \str_replace("\n", $newLine, $bounce[0]);
                $result = $this->bounce($text, $server);

                static::assertSame(\array_slice($bounce, 1), [$result['email'], $result['rule_no'], $result['remove']], $text);
            }
        }

        // only a mail server can say that a recipient is dead
        foreach ([
            'my old mailbox is closed, please use new@example.net' => '0000',
            "This address no longer exists.\nnew@example.net" => '0000',
            "This is an automated response. I have left the company and this mailbox is disabled. Please write to\n\nnew@example.net" => '0167',
            '<jane@example.net>: 550 5.1.1 no' => '0000',
            'The user jane does not exist any more. Please use new@example.net instead.' => '02361',
            'This address no longer accepts mail. Please write to new@example.net' => '0235',
            'There is no mailbox for me here anymore, please use new@example.net' => '0157',
            'I am now an unknown user at my old company. Please write to: new@example.net' => '0249',
        ] as $text => $ruleNo) {
            foreach (['Jane <jane@example.net>', '"MAILER-DAEMON" <jane@example.net>', ''] as $from) {
                $result = $this->bounce($text, $from);

                static::assertSame([$ruleNo, 0], [$result['rule_no'], $result['remove']], $from . $text);
            }

            // as before without the header
            $result = \bmhBodyRules($text, '');

            static::assertSame([$ruleNo, 0], [$result['rule_no'], $result['remove']], $text);
        }

        // a temporary code never removes, also if it is not clear who sent the mail
        $text = "Your mail to jane@example.net failed.\n450 4.1.1 User unknown";
        foreach ([\bmhBodyRules($text, ''), $this->bounce($text, 'noreply@example.org')] as $result) {
            static::assertSame(['0263', 0], [$result['rule_no'], $result['remove']], $text);
        }

        // the rule finds our own address
        $text = "Thank you for your mail to news@example.com. There is no mailbox for jane any more, please write to\n\nnew@example.net";
        $result = $this->bounce($text, 'Jane <jane@example.net>');

        static::assertSame(['', 0], [$result['email'], $result['remove']], $text);

        foreach (['MAILER-DAEMON@example.com', 'Postmaster <postmaster@example.com>', 'post_master@example.com', '<>', 'Mail Delivery Subsystem <bounces@example.com>'] as $from) {
            static::assertSame('0265', $this->bounce('<jane@example.net>: 550 5.1.1 no', $from)['rule_no'], $from);
        }
    }

    public function testTemporaryReportWithoutARecipientIsNotReplaced()
    {
        $file = __DIR__ . '/fixtures/temporary-report.mbox';
        $mail = "From MAILER-DAEMON Mon Jan  5 10:00:00 2026\nFrom: MAILER-DAEMON@mx.example.com\nTo: news@example.com\nSubject: test\nMIME-Version: 1.0\n"
            . "Content-Type: multipart/report; report-type=delivery-status; boundary=\"b\"\n\n"
            . "--b\nContent-Type: text/plain\n\n<jane@example.net>: 550 5.1.1 no\n\n"
            . "--b\nContent-Type: message/delivery-status\n\nReporting-MTA: dns; mx.example.com\n\nFinal-Recipient: local; jane\nAction: %s\nStatus: %s\n\n--b--\n";

        foreach ([['failed', '5.1.1', '0265', 1], ['failed', '4.1.1', '0000', 0], ['delayed', '5.1.1', '0000', 0]] as $report) {
            $results = [];
            $bmh = new BounceMailHandler();
            $bmh->testMode = true;
            $bmh->actionFunction = static function () {
                return true;
            };
            $bmh->customDSNRulesCallback = static function ($result) use (&$results) {
                $results[] = [$result['rule_no'], $result['remove']];

                return $result;
            };

            \file_put_contents($file, \sprintf($mail, $report[0], $report[1]));
            \ob_start();

            try {
                $bmh->openLocal($this->getMailboxPath($file));
                $bmh->processMailbox();
            } finally {
                \ob_end_clean();
                \unlink($file);
            }

            static::assertSame([[$report[2], $report[3]]], $results, \implode(' ', $report));
        }
    }

    /**
     * @return array<string, string> the text and its rule
     */
    private function deadDomainTexts(): array
    {
        return [
            'Host unknown' => '0130',
            '... unknown host' => '0266',
            'No such domain.' => '0266',
            'Domain does not exist' => '0266',
            'Illegal host/domain name found' => '0266',
            'Host does not accept mail' => '0266',
            "Sorry, I couldn't find any host named example.net. (#5.4.4)" => '0266',
            "Sorry, I couldn't find a mail exchanger or IP address. (#5.4.4)" => '0266',
            'DNS lookup failure: host example.net not found' => '0266',
            'No MX found for domain' => '0266',
            'No mx record found for domain=example.net' => '0266',
            'an MX or SRV record indicated no SMTP service' => '0266',
        ];
    }

    /**
     * @return array the result for a mail without a delivery report
     */
    private function bounce(string $text, string $from = 'MAILER-DAEMON@mx.example.com'): array
    {
        $header = \imap_rfc822_parse_headers(($from === '' ? '' : 'From: ' . $from . "\r\n") . "To: news@example.com\r\n\r\n");
        // no notice for "From: <>" at the end
        \imap_errors();

        return \bmhBodyRules($text, '', false, $header);
    }

    private function dsnRules(string $diagnosticCode): array
    {
        return $this->dsnReport('5.0.0', 'smtp; ' . $diagnosticCode, 'Delivery failed.');
    }

    private function dsnReport(string $status, string $diagnosticCode, string $message): array
    {
        return \bmhDSNRules(
            $message,
            "Final-Recipient: rfc822; jane@example.net\r\n"
            . "Action: failed\r\n"
            . 'Status: ' . $status . "\r\n"
            . ($diagnosticCode === '' ? '' : 'Diagnostic-Code: ' . $diagnosticCode . "\r\n")
        );
    }

    private function bounceBody(string $answer, string $host = 'mx.example.net'): string
    {
        return "Your message could not be delivered.\r\n\r\n"
            . '<jane@example.net>: host ' . $host . '[192.0.2.9] said: ' . $answer . " (in reply to RCPT TO command)\r\n";
    }

    private function assertRule(string $ruleNo, string $ruleCat, int $remove, array $result, string $message)
    {
        static::assertSame([$ruleNo, $ruleCat, $remove], [$result['rule_no'], $result['rule_cat'], $result['remove']], $message);
    }

    /**
     * @param $localMailboxPath
     *
     * @throws \Exception
     *
     * @return string
     */
    protected function getMailboxPath($localMailboxPath): string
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

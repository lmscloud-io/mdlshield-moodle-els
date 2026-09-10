<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace core\task;

use moodle_url;

/**
 * Contains tests for login related notifications.
 *
 * @package    core
 * @copyright  2021 Juan Leyva <juan@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \core\task\send_login_notifications
 */
final class send_login_notifications_test extends \advanced_testcase {

    /**
     * Load required classes
     */
    public static function setUpBeforeClass(): void {
        global $CFG;

        require_once($CFG->libdir . '/externallib.php');
    }

    /**
     * Test new login notification.
     */
    public function test_login_notification() {
        global $SESSION;

        $this->resetAfterTest();

        $loginuser = self::getDataGenerator()->create_user();
        $this->setUser(0);

        // Mock data for test.
        $loginuser->lastip = '1.2.3.4.6'; // Different ip that current.
        $SESSION->isnewsessioncookie = true; // New session cookie.
        @complete_user_login($loginuser);

        // Redirect messages to sink and stop buffer output from CLI task.
        $sink = $this->redirectMessages();
        ob_start();
        $this->runAdhocTasks('\core\task\send_login_notifications');
        $output = ob_get_contents();
        ob_end_clean();
        $messages = $sink->get_messages();
        $sink->close();

        // Send notification, new IP and new session.
        $this->assertCount(1, $messages);
        $this->assertEquals($loginuser->id, $messages[0]->useridto);
        $this->assertEquals('newlogin', $messages[0]->eventtype);
    }

    /**
     * Test new login notification is skipped because of same IP from last login.
     */
    public function test_login_notification_skip_same_ip() {
        global $SESSION;

        $this->resetAfterTest();

        $loginuser = self::getDataGenerator()->create_user();
        $this->setUser(0);

        // Mock data for test.
        $SESSION->isnewsessioncookie = true;    // New session cookie.
        @complete_user_login($loginuser);

        // Redirect messages to sink and stop buffer output from CLI task.
        $sink = $this->redirectMessages();
        ob_start();
        $this->runAdhocTasks('\core\task\send_login_notifications');
        $output = ob_get_contents();
        ob_end_clean();
        $messages = $sink->get_messages();
        $sink->close();

        // Skip notification when we have the same previous IP even if the browser used to connect is new.
        $this->assertCount(0, $messages);
    }

    /**
     * Test new login notification is sent when the IP address changes, regardless of session cookie state.
     */
    public function test_login_notification_new_ip() {
        global $SESSION;

        $this->resetAfterTest();

        $loginuser = self::getDataGenerator()->create_user();
        $this->setUser(0);

        // Mock data for test.
        $loginuser->lastip = '1.2.3.4.6'; // Different ip that current.
        $SESSION->isnewsessioncookie = false;
        @complete_user_login($loginuser);

        // Redirect messages to sink and stop buffer output from CLI task.
        $sink = $this->redirectMessages();
        ob_start();
        $this->runAdhocTasks('\core\task\send_login_notifications');
        $output = ob_get_contents();
        ob_end_clean();
        $messages = $sink->get_messages();
        $sink->close();

        // Notification is sent: a different IP now triggers it even when the session cookie isn't new.
        $this->assertCount(1, $messages);
        $this->assertEquals($loginuser->id, $messages[0]->useridto);
        $this->assertEquals('newlogin', $messages[0]->eventtype);
    }

    /**
     * Test new login notification is sent for mobile app logins from a new IP address.
     */
    public function test_login_notification_mobileapp() {
        global $SESSION;

        $this->resetAfterTest();

        $loginuser = self::getDataGenerator()->create_user();
        $this->setUser(0);

        // Mock data for test.
        $loginuser->lastip = '1.2.3.4.6';   // Different ip that current.
        $SESSION->isnewsessioncookie = true;    // New session cookie.
        \core_useragent::instance(true, 'MoodleMobile'); // Force fake mobile app user agent.
        @complete_user_login($loginuser);

        // Redirect messages to sink and stop buffer output from CLI task.
        $sink = $this->redirectMessages();
        ob_start();
        $this->runAdhocTasks('\core\task\send_login_notifications');
        $output = ob_get_contents();
        ob_end_clean();
        $messages = $sink->get_messages();
        $sink->close();

        // Notification is sent: a mobile app user agent no longer exempts a new IP login.
        $this->assertCount(1, $messages);
        $this->assertEquals($loginuser->id, $messages[0]->useridto);
        $this->assertEquals('newlogin', $messages[0]->eventtype);
    }

    /**
     * Data provider for {@see test_login_notification_username_cookie}.
     *
     * @return array
     */
    public static function login_notification_username_cookie_provider(): array {
        return [
            'Cookie encrypted as set_moodle_cookie() does' => ['valid', true],
            'Legacy rc4encrypt() cookie for the same user' => ['legacy', false],
            'Encrypted cookie with one byte modified' => ['tampered', false],
            'Another user\'s encrypted cookie rewritten to the victim username' => ['forged', false],
            'Encrypted cookie with a truncated payload' => ['truncated', false],
            'Cookie with a valid method prefix but invalid base64' => ['badbase64', false],
            'Garbage cookie' => ['garbage', false],
        ];
    }

    /**
     * Test the MOODLEID1_ cookie that complete_user_login() trusts to skip the new login notification
     * can only be made with the site encryption key.
     *
     * Under PHPUnit NO_MOODLE_COOKIES is defined, so get_moodle_cookie() returns '' before it reads
     * $_COOKIE and complete_user_login() cannot exercise the cookie check. This test therefore uses
     * \core\encryption exactly as set_moodle_cookie() (encrypt with the default method) and
     * get_moodle_cookie() (decrypt, any moodle_exception means no username) use it.
     *
     * @covers \core\encryption
     * @dataProvider login_notification_username_cookie_provider
     * @param string $cookie Type of MOODLEID1_ cookie value sent by the browser
     * @param bool $accepted Whether the cookie must decode to the victim username
     */
    public function test_login_notification_username_cookie(string $cookie, bool $accepted): void {
        $this->resetAfterTest();

        // Same length usernames, so a stream cipher keystream from one would fit the other.
        $username = 'teacher01';
        $attacker = 'student01';

        switch ($cookie) {
            case 'valid':
                // As set_moodle_cookie() does.
                $value = \core\encryption::encrypt($username);
                // The cookie is authenticated ciphertext, never the plain or deterministically encoded username.
                $this->assertMatchesRegularExpression('~^(' . preg_quote(\core\encryption::METHOD_SODIUM, '~') . '|' .
                    preg_quote(\core\encryption::METHOD_OPENSSL, '~') . '):~', $value);
                $this->assertStringNotContainsString($username, $value);
                $this->assertNotSame(rc4encrypt($username), $value);
                // A random nonce is used, so encrypting the same username twice gives different values.
                $this->assertNotSame($value, \core\encryption::encrypt($username));
                break;

            case 'legacy':
                // The way 4.1 made this cookie before: fixed-key RC4 with no integrity check.
                $value = rc4encrypt($username);
                $this->assertSame($username, rc4decrypt($value));
                break;

            case 'tampered':
                $value = $this->modify_cookie_payload(\core\encryption::encrypt($username), function(string $raw): string {
                    $raw[strlen($raw) - 1] = chr(ord($raw[strlen($raw) - 1]) ^ 0x01);
                    return $raw;
                });
                break;

            case 'forged':
                // An attacker knows their own username and their own cookie value. With an unauthenticated
                // stream cipher, XORing the ciphertext with (attacker XOR victim) yields a cookie for the victim.
                $value = $this->modify_cookie_payload(\core\encryption::encrypt($attacker),
                    function(string $raw, string $method) use ($attacker, $username): string {
                        if ($method === \core\encryption::METHOD_SODIUM) {
                            // Nonce, then Poly1305 MAC, then ciphertext.
                            $offset = SODIUM_CRYPTO_SECRETBOX_NONCEBYTES + SODIUM_CRYPTO_SECRETBOX_MACBYTES;
                        } else {
                            // IV, then ciphertext, then HMAC.
                            $offset = openssl_cipher_iv_length(\core\encryption::OPENSSL_CIPHER);
                        }
                        $length = strlen($attacker);
                        return substr_replace($raw, substr($raw, $offset, $length) ^ $attacker ^ $username, $offset, $length);
                    });
                break;

            case 'truncated':
                $value = $this->modify_cookie_payload(\core\encryption::encrypt($username), function(string $raw): string {
                    return substr($raw, 0, 8);
                });
                break;

            case 'badbase64':
                $valid = \core\encryption::encrypt($username);
                $value = substr($valid, 0, strpos($valid, ':') + 1) . '!!not base64!!';
                break;

            default:
                $value = 'foobar';
        }

        // As get_moodle_cookie() does.
        $rejected = false;
        try {
            $decoded = \core\encryption::decrypt($value);
        } catch (\moodle_exception $e) {
            $rejected = true;
            $decoded = '';
        }

        if ($accepted) {
            $this->assertFalse($rejected);
            $this->assertSame($username, $decoded);
        } else {
            $this->assertTrue($rejected, "Cookie value was accepted and decoded to '{$decoded}'");
            $this->assertNotSame($username, $decoded);
        }
    }

    /**
     * Change the raw payload of a \core\encryption value, keeping its method prefix.
     *
     * @param string $value Value returned by \core\encryption::encrypt()
     * @param callable $modify Gets the raw payload and the method, returns the new raw payload
     * @return string The modified value
     */
    protected function modify_cookie_payload(string $value, callable $modify): string {
        [$method, $payload] = explode(':', $value, 2);
        $raw = base64_decode($payload, true);
        $this->assertNotFalse($raw);
        $newraw = $modify($raw, $method);
        $this->assertNotSame($raw, $newraw);
        return $method . ':' . base64_encode($newraw);
    }

    /**
     * Test new login notification where the user auth method provides a custom change password URL
     */
    public function test_login_notification_custom_change_password_url(): void {
        global $SESSION;

        $this->resetAfterTest();
        $this->setUser(0);

        // Set LDAP auth change password URL.
        $changepasswordurl = (new moodle_url('/changepassword.php'))->out(false);
        set_config('changepasswordurl', $changepasswordurl, 'auth_ldap');

        $ldapuser = $this->getDataGenerator()->create_user(['auth' => 'ldap']);

        // Mock data for test.
        $ldapuser->lastip = '1.2.3.4';
        $SESSION->isnewsessioncookie = true;
        @complete_user_login($ldapuser);

        // Redirect messages to sink and stop buffer output from CLI task.
        $sink = $this->redirectMessages();
        ob_start();
        $this->runAdhocTasks(send_login_notifications::class);
        ob_end_clean();
        $messages = $sink->get_messages();
        $sink->close();

        // Send notification, assert custom change password URL is present.
        $this->assertCount(1, $messages);
        $this->assertStringContainsString("If you don't recognise this activity, please " .
            "<a href=\"{$changepasswordurl}\">change your password</a>.", $messages[0]->fullmessagehtml);
    }

    /**
     * Test new mobile app login notification.
     */
    public function test_mobile_app_login_notification() {
        global $USER, $DB, $SESSION;

        $this->resetAfterTest();

        $loginuser = self::getDataGenerator()->create_user();
        $this->setUser($loginuser);

        // Mock data for test.
        $USER->lastip = '1.2.3.4.6'; // Different ip that current.

        $service = $DB->get_record('external_services', array('shortname' => MOODLE_OFFICIAL_MOBILE_SERVICE));
        $token = external_generate_token_for_current_user($service);
        \core_useragent::instance(true, 'MoodleMobile'); // Force fake mobile app user agent.

        // Simulate we are using an new device.
        $fakedevice = (object) [
            'userid' => $USER->id,
            'appid' => 'com.moodle.moodlemobile',
            'name' => 'occam',
            'model' => 'Nexus 4',
            'platform' => 'Android',
            'version' => '4.2.2',
            'pushid' => 'kishUhd',
            'uuid' => 'KIhud7s',
            'timecreated' => time() + MINSECS,
            'timemodified' => time() + MINSECS
        ];
        $DB->insert_record('user_devices', $fakedevice);

        external_log_token_request($token);

        // Redirect messages to sink and stop buffer output from CLI task.
        $sink = $this->redirectMessages();
        ob_start();
        $this->runAdhocTasks('\core\task\send_login_notifications');
        $output = ob_get_contents();
        ob_end_clean();
        $messages = $sink->get_messages();
        $sink->close();

        // We sent a login notification because we are using a new device and different IP.
        $this->assertCount(1, $messages);
        $this->assertEquals($loginuser->id, $messages[0]->useridto);
        $this->assertEquals('newlogin', $messages[0]->eventtype);
    }

    /**
     * Test new mobile app login notification skipped becase of same last ip.
     */
    public function test_mobile_app_login_notification_skip_same_ip() {
        global $USER, $DB, $SESSION;

        $this->resetAfterTest();

        $loginuser = self::getDataGenerator()->create_user();
        $this->setUser($loginuser);

        // Mock data for test.
        $USER->lastip = '0.0.0.0';
        $service = $DB->get_record('external_services', array('shortname' => MOODLE_OFFICIAL_MOBILE_SERVICE));
        $token = external_generate_token_for_current_user($service);
        \core_useragent::instance(true, 'MoodleMobile'); // Force fake mobile app user agent.

        // Simulate we are using an new device.
        $fakedevice = (object) [
            'userid' => $USER->id,
            'appid' => 'com.moodle.moodlemobile',
            'name' => 'occam',
            'model' => 'Nexus 4',
            'platform' => 'Android',
            'version' => '4.2.2',
            'pushid' => 'kishUhd',
            'uuid' => 'KIhud7s',
            'timecreated' => time() + MINSECS,
            'timemodified' => time() + MINSECS
        ];
        $DB->insert_record('user_devices', $fakedevice);

        external_log_token_request($token);

        // Redirect messages to sink and stop buffer output from CLI task.
        $sink = $this->redirectMessages();
        ob_start();
        $this->runAdhocTasks('\core\task\send_login_notifications');
        $output = ob_get_contents();
        ob_end_clean();
        $messages = $sink->get_messages();
        $sink->close();

        // While using the same IP avoid sending new login notifications even if we are using a new device.
        $this->assertCount(0, $messages);
    }

    /**
     * Test new mobile app login notification skipped becase of same device.
     */
    public function test_mobile_app_login_notification_skip_same_device() {
        global $USER, $DB, $SESSION;

        $this->resetAfterTest();

        $loginuser = self::getDataGenerator()->create_user();
        $this->setUser($loginuser);

        // Mock data for test.
        $USER->lastip = '1.2.3.4.6';    // New ip.
        $service = $DB->get_record('external_services', array('shortname' => MOODLE_OFFICIAL_MOBILE_SERVICE));
        $token = external_generate_token_for_current_user($service);
        \core_useragent::instance(true, 'MoodleMobile'); // Force fake mobile app user agent.

        external_log_token_request($token);

        // Redirect messages to sink and stop buffer output from CLI task.
        $sink = $this->redirectMessages();
        ob_start();
        $this->runAdhocTasks('\core\task\send_login_notifications');
        $output = ob_get_contents();
        ob_end_clean();
        $messages = $sink->get_messages();
        $sink->close();

        // While using the same device avoid sending new login notifications even if the IP changes.
        $this->assertCount(0, $messages);
    }
}

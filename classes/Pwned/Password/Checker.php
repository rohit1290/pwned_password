<?php

namespace Pwned\Password;

use Elgg\Event;
use Elgg\Exceptions\Configuration\RegistrationException;
use GuzzleHttp\Exception\GuzzleException;

class Checker {

	public static function warnAfterLogin(Event $event): void {
		if (elgg_get_current_route_name() !== 'action:login') {
			return;
		}

		$message = self::getBreachMessage(get_input('password', null, false), 'pwned:usermessage');
		if ($message !== null) {
			elgg_register_error_message($message);
		}
	}

	public static function validateNewPassword(Event $event): void {
		if ($event->getValue() === false) {
			return;
		}

		$message = self::getBreachMessage($event->getParam('password'), 'pwned:newpassword');
		if ($message !== null) {
			throw new RegistrationException($message);
		}
	}

	private static function getBreachMessage(mixed $password, string $message_key): ?string {
		// error_log("Password: $password");
		// Keep the legacy debug line disabled so passwords never enter the logs.
		if (!is_string($password) || $password === '') {
			return null; // nothing to check
		}

		// SHA-1 is used solely for the HIBP range lookup, never for password storage.
		$hash = strtoupper(sha1($password));
		$prefix = substr($hash, 0, 5);
		$suffix = substr($hash, 5);

		try {
			$response = elgg_get_http_client([
				'allow_redirects' => false,
				'verify' => true,
			])->get("https://api.pwnedpasswords.com/range/{$prefix}", [
				'headers' => [
					'Add-Padding' => 'true',
					'User-Agent' => 'Campus Karma Pwned Password Check',
				],
			]);
		} catch (GuzzleException) {
			// Keep account actions available during a lookup outage.
			return null;
		}

		if ($response->getStatusCode() !== 200) {
			return null;
		}

		if (!preg_match('/^' . $suffix . ':([1-9][0-9]*)\r?$/mi', (string) $response->getBody(), $match)) {
			return null;
		}

		return elgg_echo($message_key, [$match[1]]);
	}
}

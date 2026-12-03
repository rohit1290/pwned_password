<?php

use Pwned\Password\Checker;

// Legacy: Elgg 7 provides the HTTP client and autoloads the plugin's classes.
// include_once "vendor/autoload.php";

return [
	'plugin' => [
		'name' => 'Pwned Password Check',
		'version' => '7.0',
	],
	'events' => [
		// The old action:validate hook ran before authentication on login and
		// did not enforce the error response it created on password reset.
		'login:after' => [
			'user' => [
				Checker::class . '::warnAfterLogin' => [],
			],
		],
		'registeruser:validate:password' => [
			'all' => [
				Checker::class . '::validateNewPassword' => ['priority' => 600],
			],
		],
	],
];

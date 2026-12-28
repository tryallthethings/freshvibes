<?php

declare(strict_types=1);

// Each action exits after emitting JSON. Run one request per CLI process with in-memory storage.
if (PHP_SAPI !== 'cli') {
	exit;
}

require __DIR__ . '/../bootstrap.php';
require __DIR__ . '/../../Controllers/freshvibesController.php';

class_alias(ConfigurationDouble::class, 'FreshRSS_UserConfiguration');

final class FreshRSS_Auth {
	public static bool $authenticated = true;

	public static function hasAccess(): bool {
		return self::$authenticated;
	}

	public static function isCsrfOk(): bool {
		return true;
	}
}

final class FreshRSS_Entry {
	public function id(): string {
		return '42';
	}

	public function link(): string {
		return 'https://example.test/?a=1&amp;b=2';
	}

	public function title(): string {
		return 'News &amp; sports';
	}

	public function date(bool $raw): int {
		return 1700000000;
	}

	public function content(): string {
		return '<p><img src="https://example.test/icon"><b>News</b> ' . str_repeat('文', 12000) . '</p>';
	}

	public function isRead(): bool {
		return false;
	}

	public function isFavorite(): bool {
		return true;
	}

	public function authors(bool $asString): string {
		return 'Author';
	}

	public function tags(): array {
		return ['News'];
	}
}

final class EntryDaoDouble {
	public static array $limits = [];
	public static array $query = [];

	public function listWhere(int $id, int $limit, mixed ...$options): iterable {
		self::$limits[$id] = $limit;
		self::$query = [$options['state'], $options['sort'], $options['order']];
		yield new FreshRSS_Entry();
	}
}

$request = json_decode($argv[1], true, flags: JSON_THROW_ON_ERROR);
FreshRSS_Auth::$authenticated = $request['authenticated'] ?? true;
FreshRSS_Context::$anonymous = $request['anonymous'] ?? false;
FreshRSS_Context::$conf = new ConfigurationDouble($request['config'] ?? []);
FeedDaoDouble::subscribe([1, 2, 3]);
$_SERVER['REQUEST_METHOD'] = isset($request['post']) ? 'POST' : 'GET';
$_POST = $request['post'] ?? [];
Minz_Request::reset($_POST, isset($request['post']));

ob_start();
register_shutdown_function(static function (): void {
	echo json_encode([
		'body' => json_decode((string)ob_get_clean(), true, flags: JSON_THROW_ON_ERROR),
		'status' => http_response_code() ?: 200,
		'config' => FreshRSS_Context::userConf()->data,
		'writes' => FreshRSS_Context::userConf()->saveCalls,
		'limits' => EntryDaoDouble::$limits,
		'query' => EntryDaoDouble::$query,
	], JSON_THROW_ON_ERROR);
});

$controller = (new ReflectionClass(FreshExtension_freshvibes_Controller::class))->newInstanceWithoutConstructor();
match ($request['action']) {
	'refresh' => $controller->refreshfeedsAction(),
	'layout' => $controller->saveLayoutAction(),
	'single' => $controller->saveFeedSettingsAction(),
	'bulk' => $controller->bulkApplyFeedSettingsAction(),
	'bulkTabs' => $controller->bulkApplyTabSettingsAction(),
	'initialize' => (static function () use ($controller): void {
		(new ReflectionMethod($controller, 'initializeDefaultSettings'))->invoke($controller);
		echo 'null';
	})(),
};

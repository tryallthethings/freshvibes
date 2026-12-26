<?php

declare(strict_types=1);

namespace tryallthethings\FreshVibes\Tests;

use PHPUnit\Framework\TestCase;

final class ControllerActionsTest extends TestCase {
	private function request(string $action, array $options = []): array {
		$request = json_encode(['action' => $action] + $options, JSON_THROW_ON_ERROR);
		$process = proc_open([PHP_BINARY, __DIR__ . '/stubs/actions.php', $request], [1 => ['pipe', 'w']], $pipes);
		self::assertIsResource($process);
		$response = stream_get_contents($pipes[1]);
		fclose($pipes[1]);
		self::assertSame(0, proc_close($process));
		self::assertIsString($response);
		return json_decode($response, true, flags: JSON_THROW_ON_ERROR);
	}

	public function testStaleReorderCannotUndoAnEarlierFeedMove(): void {
		$config = ['freshvibes_layout' => [
			['id' => 'A', 'num_columns' => 1, 'columns' => ['col1' => [1, 2]]],
			['id' => 'B', 'num_columns' => 1, 'columns' => ['col1' => [3]]],
		]];
		$post = ['tab_id' => 'A', 'layout' => '{"col1":["2","1","3"]}'];
		$result = $this->request('layout', compact('config', 'post'));
		self::assertSame(409, $result['status']);
		self::assertSame(0, $result['writes']);
		self::assertSame($config, $result['config']);

		$post = ['tab_id' => 'A', 'layout' => '{"col1":["2","1"]}'];
		$result = $this->request('layout', compact('config', 'post'));
		self::assertSame('success', $result['body']['status']);
		self::assertSame([2, 1], $result['config']['freshvibes_layout'][0]['columns']['col1']);
		self::assertSame([3], $result['config']['freshvibes_layout'][1]['columns']['col1']);
	}

	public function testDragSucceedsWhenAFeedWasAddedElsewhere(): void {
		$config = ['freshvibes_layout' => [
			['id' => 'A', 'num_columns' => 2, 'columns' => ['col1' => [1], 'col2' => [2]]],
		]];
		// Feed 3 is subscribed, but the open page does not know it yet.
		$post = ['tab_id' => 'A', 'layout' => '{"col1":["2","1"],"col2":[]}'];
		$result = $this->request('layout', compact('config', 'post'));
		self::assertSame(200, $result['status']);
		self::assertSame(['col1' => [2, 3, 1], 'col2' => []], $result['config']['freshvibes_layout'][0]['columns']);
	}

	public function testSingleAndBulkSettingsSaveOnlyNormalizedHeights(): void {
		$post = ['feed_id' => '1', 'limit' => '10', 'font_size' => 'regular', 'display_mode' => 'tiny'];
		foreach (['single', 'bulk'] as $action) {
			$post['max_height'] = str_repeat('0', 4096) . '300';
			$result = $this->request($action, compact('post'));
			self::assertSame(400, $result['status']);
			self::assertSame(0, $result['writes']);

			$post['max_height'] = '00325.50';
			$result = $this->request($action, compact('post'));
			self::assertSame(1, $result['writes']);
			self::assertSame('325.5', $result['config']['freshvibes_feed_max_height1']);
			self::assertSame($action === 'bulk' ? '325.5' : null, $result['config']['freshvibes_feed_max_height3'] ?? null);
		}
	}

	public function testLegacyRefreshPreservesKeysAndHonoursUnlimitedFeeds(): void {
		$config = [
			'freshvibes_mode' => 'categories',
			'freshvibes_category_limit_feedid_1' => 'unlimited',
			'freshvibes_category_feed_max_height1' => '475',
			'freshvibes_date_format' => 'Y &amp; m',
		];
		$result = $this->request('refresh', compact('config'));
		self::assertSame(200, $result['status']);
		self::assertSame(0, $result['writes']);
		self::assertSame([1 => 0, 2 => 10, 3 => 10], $result['limits']);
		$capped = $this->request('refresh', ['config' => $config + ['freshvibes_max_entries_cap' => 500]]);
		self::assertSame([1 => 500, 2 => 10, 3 => 10], $capped['limits']);
		self::assertSame([0, 'id', 'DESC'], $result['query']);
		self::assertSame([1, 2, 3], array_keys($result['body']));
		$feed = $result['body'][1];
		self::assertSame('475', $feed['currentMaxHeight']);
		self::assertSame('unlimited', $feed['currentLimit']);
		$entry = $feed['entries'][0];
		self::assertSame('2023 & 11', $entry['dateShort']);
		self::assertSame('https://example.test/?a=1&b=2', $entry['link']);
		self::assertSame('News & sports', $entry['title']);
		self::assertTrue($entry['isFavorite']);
		self::assertStringNotContainsString('<img', $entry['detailedSnippet']);
		self::assertLessThanOrEqual(8192, strlen($entry['detailedSnippet']));
		self::assertSame(1024, mb_strlen($entry['detailedText'], 'UTF-8'));
	}

	public function testRefreshRespectsFreshRssAnonymousReadingPolicy(): void {
		$private = $this->request('refresh', ['authenticated' => false]);
		self::assertSame(403, $private['status']);
		self::assertSame([], $private['limits']);
		$public = $this->request('refresh', ['authenticated' => false, 'anonymous' => true]);
		self::assertSame(200, $public['status']);
		self::assertSame([1, 2, 3], array_keys($public['body']));
	}
}

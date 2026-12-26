<?php

declare(strict_types=1);

namespace tryallthethings\FreshVibes\Models;

final class View extends \Minz_View {

	/** @var 'id'|'date'|'link'|'title'|'rand' */
	public string $currentSort = 'id';

	/** @var 'ASC'|'DESC' */
	public string $currentOrder = 'DESC';

	/**
	 * Per-feed payload embedded in the page, keyed by feed ID.
	 *
	 * `detailedSnippet` holds allow-listed HTML for the modal; every other text field is plain
	 * text and must be rendered with `textContent`.
	 *
	 * @var array<int,array{id:int,name:string,favicon:string,website:string,
	 *	entries:array<array{id:string,link:string,title:string,dateShort:string,dateRelative:string,
	 *		dateFull:string,snippet:string,compactSnippet:string,detailedSnippet:string,detailedText:string,
	 *		isRead:bool,isFavorite:bool,author:string,tags:array<string>,feedId:int}>|array{error:string},
	 *	currentLimit:int|string,currentFontSize:string,nbUnread:int,currentHeaderColor:string,
	 *	currentMaxHeight:string,currentDisplayMode:string}> $feedsData
	 */
	public array $feedsData = [];

	/** @var array<int,\FreshRSS_Category> $categories*/
	public array $categories;

	/** @var array<int,\FreshRSS_Tag> $tags */
	public array $tags;

	public bool $confirmMarkRead;
	public bool $confirmTabDelete;
	public bool $refreshEnabled;
	public int $nbUnreadTags;
	public int $refreshInterval;
	public string $dateMode;
	public string $entryClickMode;
	public string $readButtonMode;
	public string $favoriteButtonMode;
	public string $feedUrl;
	public string $refreshFeedsUrl;
	public string $getLayoutUrl;
	public string $html_url;
	public string $markFeedReadUrl;
	public string $markReadUrl;
	public string $markTabReadUrl;
	public string $moveFeedUrl;
	public string $rss_title;
	public string $saveFeedSettingsUrl;
	public string $saveLayoutUrl;
	public string $searchAuthorUrl;
	public string $searchTagUrl;
	public string $setActiveTabUrl;
	public string $tabActionUrl;
	public string $viewMode;
	public string $bookmarkUrl;
	public string $feedSettingsUrl;
	public string $categorySettingsUrl;
	public bool $animationsEnabled;
	public string $emptyFeedsDisplay;
	public string $dashboardLayout;
	public bool $allowCategorySort;
	public string $saveCategoryOrderUrl;
}

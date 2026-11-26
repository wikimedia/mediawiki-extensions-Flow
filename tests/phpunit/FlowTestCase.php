<?php

namespace Flow\Tests;

use Flow\Container;
use Flow\Data\FlowObjectCache;
use MediaWikiIntegrationTestCase;
use Wikimedia\ObjectCache\HashBagOStuff;
use Wikimedia\ObjectCache\WANObjectCache;

class FlowTestCase extends MediaWikiIntegrationTestCase {
	protected function setUp(): void {
		Container::reset();
		parent::setUp();
	}

	protected function getCache() {
		global $wgFlowCacheTime;
		$wanCache = new WANObjectCache( [
			'cache' => new HashBagOStuff(),
			'pool' => 'testcache-hash',
		] );

		return new FlowObjectCache( $wanCache, $wgFlowCacheTime );
	}
}

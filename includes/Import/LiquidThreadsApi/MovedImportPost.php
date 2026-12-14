<?php

namespace Flow\Import\LiquidThreadsApi;

class MovedImportPost extends ImportPost {
	/** @inheritDoc */
	public function getRevisions() {
		$scriptUser = $this->importSource->getScriptUser();
		$factory = static function ( $data, $parent ) use ( $scriptUser ) {
			return new MovedImportRevision( $data, $parent, $scriptUser );
		};
		$pageData = $this->importSource->getPageData( $this->pageId );

		return new RevisionIterator( $pageData, $this, $factory );
	}
}

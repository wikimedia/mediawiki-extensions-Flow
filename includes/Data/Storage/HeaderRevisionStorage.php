<?php

namespace Flow\Data\Storage;

/**
 * Generic storage implementation for Header revision instances
 */
class HeaderRevisionStorage extends RevisionStorage {
	/** @inheritDoc */
	protected function getRevType() {
		return 'header';
	}
}

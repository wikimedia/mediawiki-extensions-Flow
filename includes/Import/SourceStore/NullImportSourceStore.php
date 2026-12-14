<?php

namespace Flow\Import\SourceStore;

use Flow\Import\IImportObject;
use Flow\Model\UUID;

class NullImportSourceStore implements SourceStoreInterface {
	/** @inheritDoc */
	public function setAssociation( UUID $objectId, $importSourceKey ) {
		return '';
	}

	/** @inheritDoc */
	public function getImportedId( IImportObject $importObject ) {
		return false;
	}

	public function save() {
	}

	public function rollback() {
	}
}

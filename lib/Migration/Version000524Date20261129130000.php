<?php

declare(strict_types=1);

namespace OCA\GeoBlocker\Migration;

use Closure;
use OCP\DB\ISchemaWrapper;
use OCP\Migration\IOutput;
use OCP\Migration\SimpleMigrationStep;

class Version000524Date20261129130000 extends SimpleMigrationStep {

	public function changeSchema(IOutput $output, Closure $schemaClosure, array $options): ?ISchemaWrapper {
		/** @var ISchemaWrapper $schema */
		$schema = $schemaClosure();
		$table = $schema->getTable('geoblocker_ls_rir');

		// Equality predicates first, followed by the IP range and sort column.
		$columns = ['version', 'is_ip_v6', 'begin_ip_range'];

		// Avoid duplicating an equivalent index installed manually.
		foreach ($table->getIndexes() as $index) {
			if ($index->getColumns() === $columns) {
				return null;
			}
		}

		$table->addIndex($columns, 'geoblocker_rir_lookup_idx');

		return $schema;
	}
}

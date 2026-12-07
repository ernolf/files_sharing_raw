<?php

/**
 * SPDX-FileCopyrightText: 2024-2026 [ernolf] Raphael Gradenwitz
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\FilesSharingRaw\Service;

use OCA\FilesSharingRaw\Db\RawShare;
use OCA\FilesSharingRaw\Db\RawShareMapper;
use OCP\AppFramework\Utility\ITimeFactory;

class RawShareRegistry {
	private RawShareMapper $mapper;
	private ITimeFactory $time;
	/**
	 * Result of getMeta() per share id for the rest of the request: the raw
	 * delivery asks for the same share in the controller and in the CspManager.
	 *
	 * @var array<int, RawShare|null>
	 */
	private array $metaByShareId = [];

	public function __construct(RawShareMapper $mapper, ITimeFactory $time) {
		$this->mapper = $mapper;
		$this->time = $time;
	}

	public function getMeta(int $shareId): ?RawShare {
		if (array_key_exists($shareId, $this->metaByShareId)) {
			return $this->metaByShareId[$shareId];
		}
		$e = $this->mapper->findByShareIdOrNull($shareId);
		$meta = ($e !== null && $e->isEnabled()) ? $e : null;
		$this->metaByShareId[$shareId] = $meta;
		return $meta;
	}

	public function isEnabled(int $shareId): bool {
		return $this->getMeta($shareId) !== null;
	}

	public function getCsp(int $shareId): ?string {
		$e = $this->getMeta($shareId);
		if ($e === null) {
			return null;
		}
		return $e->getCsp();
	}

	/**
	 * Return the stored CSP regardless of enabled state.
	 * Used to preserve an existing CSP when a user without CSP-editor
	 * privileges calls the set() API endpoint.
	 */
	public function getStoredCsp(int $shareId): ?string {
		$e = $this->mapper->findByShareIdOrNull($shareId);
		return $e !== null ? $e->getCsp() : null;
	}

	public function isRawOnly(int $shareId): bool {
		$e = $this->getMeta($shareId);
		return $e !== null && $e->isRawOnly();
	}

	public function enable(int $shareId, ?string $csp, bool $rawOnly = false): RawShare {
		unset($this->metaByShareId[$shareId]);
		$now = $this->time->getTime();
		$csp = $this->normalizeCsp($csp);
		$e = $this->mapper->upsert($shareId, true, $csp, $now, $rawOnly);
		// upsert() returns the row as stored, so the API response that follows
		// does not read it again.
		$this->metaByShareId[$shareId] = $e->isEnabled() ? $e : null;
		return $e;
	}

	public function disable(int $shareId): void {
		unset($this->metaByShareId[$shareId]);
		// Do not delete the row on disable. Keep it and just mark disabled so
		// re-enabling does not create a fresh row — CSP and rawOnly are preserved.
		$existing = $this->mapper->findByShareIdOrNull($shareId);
		if ($existing === null) {
			return;
		}

		$now = $this->time->getTime();
		$this->mapper->upsert($shareId, false, $existing->getCsp(), $now, $existing->isRawOnly());
	}

	public function purge(int $shareId): void {
		// Hard delete: use only when the underlying share is really gone.
		unset($this->metaByShareId[$shareId]);
		$this->mapper->deleteByShareId($shareId);
	}

	private function normalizeCsp(?string $csp): ?string {
		if ($csp === null) {
			return null;
		}
		$csp = trim($csp);
		if ($csp === '') {
			return null;
		}

		// Hard cap to prevent oversized payloads / DB issues.
		$max = 8192;
		if (strlen($csp) > $max) {
			$csp = substr($csp, 0, $max);
		}

		// Remove control chars.
		$csp = preg_replace('/[\x00-\x1F\x7F]+/', ' ', $csp);
		$csp = preg_replace('/\s{2,}/', ' ', trim((string)$csp));

		return $csp === '' ? null : $csp;
	}
}

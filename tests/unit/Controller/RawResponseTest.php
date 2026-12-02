<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2026 [ernolf] Raphael Gradenwitz <raphael.gradenwitz@googlemail.com>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\FilesSharingRaw\Tests\Unit\Controller;

use OCA\FilesSharingRaw\Controller\RawResponse;
use OCP\Files\File;
use OCP\Files\Storage\IStorage;
use OCP\IConfig;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class RawResponseTest extends TestCase {
	private IConfig&MockObject $config;
	/** @var string|null saved REQUEST_URI to restore in tearDown */
	private ?string $savedRequestUri = null;

	protected function setUp(): void {
		parent::setUp();
		$this->config = $this->createMock(IConfig::class);
		$this->savedRequestUri = $_SERVER['REQUEST_URI'] ?? null;
		$_SERVER['REQUEST_URI'] = '/raw/aBc123/file.txt';
	}

	protected function tearDown(): void {
		if ($this->savedRequestUri === null) {
			unset($_SERVER['REQUEST_URI']);
		} else {
			$_SERVER['REQUEST_URI'] = $this->savedRequestUri;
		}
		parent::tearDown();
	}

	private function subject(): object {
		return new class($this->config) {
			use RawResponse;

			public function __construct(
				public IConfig $config,
			) {
			}

			public function backend(?int $size, ?string &$reason): ?string {
				return $this->offloadBackend($size, $reason);
			}

			public function localPath(object $node): ?string {
				return $this->tryResolveLocalPath($node);
			}
		};
	}

	private function withSystemValues(array $values): void {
		$this->config->method('getSystemValue')
			->willReturnCallback(static fn (string $key, $default) => $values[$key] ?? $default);
	}

	private function nodeOn(IStorage $storage): File {
		$node = $this->createMock(File::class);
		$node->method('getStorage')->willReturn($storage);
		$node->method('getInternalPath')->willReturn('files/file.txt');
		return $node;
	}

	// == offloadBackend ==

	public function testBackendOffByDefault(): void {
		$this->withSystemValues([]);

		$reason = null;
		self::assertNull($this->subject()->backend(100, $reason));
		self::assertSame('backend_off', $reason);
	}

	public function testUnknownBackendIsRejectedBeforeAnyFileAccess(): void {
		$this->withSystemValues(['raw_sendfile_backend' => 'lighttpd']);

		$reason = null;
		self::assertNull($this->subject()->backend(100, $reason));
		self::assertSame('unknown_backend', $reason);
	}

	public function testFileBelowTheMinimumSizeIsNotOffloaded(): void {
		$this->withSystemValues(['raw_sendfile_backend' => 'nginx', 'raw_sendfile_min_size_mb' => 1]);

		$reason = null;
		self::assertNull($this->subject()->backend(1024, $reason));
		self::assertSame('too_small', $reason);
	}

	public function testConfiguredBackendIsReturned(): void {
		$this->withSystemValues(['raw_sendfile_backend' => 'Apache']);

		$reason = null;
		self::assertSame('apache', $this->subject()->backend(100, $reason));
	}

	// == tryResolveLocalPath ==

	public function testStorageThatIsNotLocalIsNeverAskedForALocalFile(): void {
		$storage = $this->createMock(IStorage::class);
		$storage->method('isLocal')->willReturn(false);
		$storage->expects(self::never())->method('getLocalFile');

		self::assertNull($this->subject()->localPath($this->nodeOn($storage)));
	}

	public function testLocalStorageResolvesTheRealPath(): void {
		$file = tempnam(sys_get_temp_dir(), 'fsr');
		self::assertIsString($file);
		try {
			$storage = $this->createMock(IStorage::class);
			$storage->method('isLocal')->willReturn(true);
			$storage->method('getLocalFile')->with('files/file.txt')->willReturn($file);

			self::assertSame(realpath($file), $this->subject()->localPath($this->nodeOn($storage)));
		} finally {
			unlink($file);
		}
	}
}

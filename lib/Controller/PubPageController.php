<?php

/**
 * SPDX-FileCopyrightText: 2024-2026 [ernolf] Raphael Gradenwitz
 * SPDX-FileCopyrightText: 2018-2019 Gerben
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\FilesSharingRaw\Controller;

use OCA\FilesSharingRaw\Service\CspManager;
use OCA\FilesSharingRaw\Service\PublicUrlBuilder;
use OCA\FilesSharingRaw\Service\RawShareRegistry;
use OCP\AppFramework\Controller;
use OCP\AppFramework\Http\Attribute\NoAdminRequired;
use OCP\AppFramework\Http\Attribute\NoCSRFRequired;
use OCP\AppFramework\Http\Attribute\PublicPage;
use OCP\Files\Folder;
use OCP\Files\NotFoundException;
use OCP\IConfig;
use OCP\IRequest;
use OCP\Share\IManager;
use OCP\Share\IShare;

class PubPageController extends Controller {
	use RawResponse;

	/** @var IManager */
	private $shareManager;
	/** @var IConfig */
	private $config;
	/** @var PublicUrlBuilder */
	private $publicUrlBuilder;
	/** @var CspManager */
	protected $cspManager;
	/** @var RawShareRegistry */
	private $rawRegistry;

	private function plainNotFound(): never {
		if (session_status() === PHP_SESSION_ACTIVE) {
			session_write_close();
			ini_set('session.use_cookies', 0);
		}
		header_remove('Set-Cookie');
		header('Content-Type: text/plain; charset=utf-8');
		header('Cache-Control: no-store, max-age=0');
		header('Content-Length: 9');
		http_response_code(404);
		echo 'Not found';
		exit;
	}

	public function __construct(
		$appName,
		IRequest $request,
		IManager $shareManager,
		IConfig $config,
		CspManager $cspManager,
		PublicUrlBuilder $publicUrlBuilder,
		RawShareRegistry $rawRegistry,
	) {
		parent::__construct($appName, $request);
		$this->shareManager = $shareManager;
		$this->config = $config;
		$this->cspManager = $cspManager;
		$this->publicUrlBuilder = $publicUrlBuilder;
		$this->rawRegistry = $rawRegistry;
	}

	/**
	 * 307 to $target, a URL the URL generator built, with the query string of
	 * the request.
	 */
	private function redirectWithQuery(string $target): never {
		$qs = $this->requestQueryString();
		if ($qs !== '') {
			$target .= '?' . $qs;
		}
		header('Location: ' . $target, true, 307);
		exit;
	}

	private function isAllowedByConfig(string $token): bool {
		// Load allowed tokens and wildcards from config
		$allowedTokens = $this->config->getSystemValue('allowed_raw_tokens', []);
		$allowedWildcards = $this->config->getSystemValue('allowed_raw_token_wildcards', []);

		// Direct match check
		if (in_array($token, $allowedTokens, true)) {
			return true;
		}

		// Wildcard match check
		foreach ($allowedWildcards as $wildcard) {
			// Replace '*' with a regex pattern to match any number of any characters
			$pattern = '/^' . str_replace('\*', '.*', preg_quote($wildcard, '/')) . '$/';

			if (preg_match($pattern, $token)) {
				return true;
			}
		}

		return false;
	}

	private function isAllowedShare(\OCP\Share\IShare $share, string $token): bool {
		// Raw delivery has no password prompt: a password-protected share is never
		// served raw, not even for a token allowed by config.
		if ($share->getPassword() !== null) {
			return false;
		}
		// Config ALWAYS has top priority (tokens + wildcards).
		if ($this->isAllowedByConfig($token)) {
			return true;
		}
		// DB is additive only (UI checkbox creates the DB entry).
		return $this->rawRegistry->isEnabled((int)$share->getId());
	}

	/**
	 * $toRss: the request came through /raw, and the share is the one with the
	 * token "rss", whose canonical URL is /rss. The redirect comes after the
	 * share checks, so a share that is not served gets the plain 404 at both URLs.
	 */
	private function getByToken($token, bool $toRss) {
		try {
			$share = $this->shareManager->getShareByToken($token);
			if ($share->getShareType() !== IShare::TYPE_LINK) {
				$this->plainNotFound();
			}
			if (!$this->isAllowedShare($share, $token)) {
				$this->plainNotFound();
			}
			if ($toRss) {
				$this->redirectWithQuery($this->publicUrlBuilder->rssUrl());
			}
			$node = $share->getNode();
		} catch (\Throwable $e) {
			$this->plainNotFound();
		}
		$this->returnRawResponse($node, (int)$share->getId());
	}

	#[NoAdminRequired]
	#[NoCSRFRequired]
	#[PublicPage]
	public function getByTokenRoot($token) {
		// Root alias route: /raw/{token}
		return $this->getByToken($token, $token === 'rss');
	}

	/**
	 * $toRss as for getByToken().
	 */
	private function getByTokenAndPath($token, $path, bool $toRss) {
		try {
			$share = $this->shareManager->getShareByToken($token);
			if ($share->getShareType() !== IShare::TYPE_LINK) {
				$this->plainNotFound();
			}
			if (!$this->isAllowedShare($share, $token)) {
				$this->plainNotFound();
			}
			if ($toRss) {
				$this->redirectWithQuery($this->publicUrlBuilder->rssUrl((string)$path));
			}
			$dirNode = $share->getNode();
		} catch (\Throwable $e) {
			$this->plainNotFound();
		}
		if (!($dirNode instanceof Folder)) {
			// Do not leak details; behave like a plain raw miss.
			$this->plainNotFound();
		}
		try {
			$fileNode = $dirNode->get($path);
		} catch (NotFoundException $e) {
			$this->plainNotFound();
		}
		$this->returnRawResponse($fileNode, (int)$share->getId());
	}

	#[NoAdminRequired]
	#[NoCSRFRequired]
	#[PublicPage]
	public function getByTokenAndPathRoot($token, $path) {
		// Root alias route: /raw/{token}/{path}
		return $this->getByTokenAndPath($token, $path, $token === 'rss');
	}

	#[NoAdminRequired]
	#[NoCSRFRequired]
	#[PublicPage]
	public function getRssRootPath($path = '') {
		// Root namespace alias: /rss and /rss/{path} -> the share with the token "rss"
		if ($path === '') {
			return $this->getByToken('rss', false);
		}
		return $this->getByTokenAndPath('rss', $path, false);
	}

	// Legacy routes: /apps/files_sharing_raw/... are kept so that links in that form keep
	// working; they 307-redirect to the canonical /raw/... or /rss URL.

	#[NoAdminRequired]
	#[NoCSRFRequired]
	#[PublicPage]
	public function legacyByToken($token) {
		$this->redirectWithQuery($this->publicUrlBuilder->publicTokenUrl((string)$token));
	}

	#[NoAdminRequired]
	#[NoCSRFRequired]
	#[PublicPage]
	public function legacyByTokenAndPath($token, $path) {
		$this->redirectWithQuery($this->publicUrlBuilder->publicTokenUrl((string)$token, (string)$path));
	}

	#[NoAdminRequired]
	#[NoCSRFRequired]
	#[PublicPage]
	public function legacyRssPath($path = '') {
		$this->redirectWithQuery($this->publicUrlBuilder->rssUrl((string)$path));
	}
}

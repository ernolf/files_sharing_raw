<?php

/**
 * SPDX-FileCopyrightText: 2024-2026 [ernolf] Raphael Gradenwitz
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\FilesSharingRaw\Service;

use OCP\IURLGenerator;

class PublicUrlBuilder {
	/** @var IURLGenerator */
	private $url;

	public function __construct(IURLGenerator $url) {
		$this->url = $url;
	}

	public function publicTokenUrl(string $token, string $path = ''): string {
		if ($path === '') {
			return $this->url->linkToRouteAbsolute('files_sharing_raw.pubPage.getByTokenRoot', ['token' => $token]);
		}

		return $this->url->linkToRouteAbsolute('files_sharing_raw.pubPage.getByTokenAndPathRoot', ['token' => $token, 'path' => $path]);
	}

	/**
	 * An empty $path is the default of {path}, which the URL generator leaves
	 * out together with its slash: /rss.
	 */
	public function rssUrl(string $path = ''): string {
		return $this->url->linkToRoute('files_sharing_raw.pubPage.getRssRootPath', ['path' => $path]);
	}
}

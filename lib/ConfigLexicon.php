<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2026 [ernolf] Raphael Gradenwitz <raphael.gradenwitz@googlemail.com>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\FilesSharingRaw;

use OCA\FilesSharingRaw\AppInfo\Application;
use OCP\Config\Lexicon\Entry;
use OCP\Config\Lexicon\ILexicon;
use OCP\Config\Lexicon\Strictness;
use OCP\Config\ValueType;

/**
 * Declares the app-config keys with their type and default, so the server
 * checks every read and write against them and occ can describe them.
 * The key stays non-lazy, as stored so far.
 */
final class ConfigLexicon implements ILexicon {
	#[\Override]
	public function getStrictness(): Strictness {
		return Strictness::NOTICE;
	}

	#[\Override]
	public function getAppConfigs(): array {
		return [
			new Entry(Application::CONFIG_CSP_EDITOR_GROUP, ValueType::STRING, Application::CSP_EDITOR_GROUP_DEFAULT, 'id of the group whose members may edit the Content-Security-Policy of a raw share'),
		];
	}

	#[\Override]
	public function getUserConfigs(): array {
		return [];
	}
}

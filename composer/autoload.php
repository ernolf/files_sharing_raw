<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2026 [ernolf] Raphael Gradenwitz <raphael.gradenwitz@googlemail.com>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

// The server loads this file instead of registering its generic PSR-4 loader
// for lib/. The Composer autoloader in vendor/ carries the class map of lib/
// (config.optimize-autoloader).
require_once __DIR__ . '/../vendor/autoload.php';

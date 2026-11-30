<?php

/**
 * This file is part of O3-Shop.
 *
 * O3-Shop is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, version 3.
 *
 * O3-Shop is distributed in the hope that it will be useful, but
 * WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU
 * General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with O3-Shop.  If not, see <http://www.gnu.org/licenses/>
 *
 * @copyright  Copyright (c) 2022 O3-Shop (https://www.o3-shop.com)
 * @license    https://www.gnu.org/licenses/gpl-3.0  GNU General Public License 3 (GPLv3)
 */

use OxidEsales\TestingLibrary\Bootstrap\BootstrapBase;
use PHPUnit\Framework\TestCase;

/**
 * The project configuration backup belongs to the PHPUnit process that runs the suite. A child process that
 * PHPUnit starts for @runInSeparateProcess / @runTestsInSeparateProcesses loads the same bootstrap; if it
 * deleted the backup on shutdown, every later tearDownAfterClass() of the main process failed with
 * "Unable to restore .../var/configuration-backup".
 */
class BootstrapBaseTest extends TestCase
{
    protected function tearDown(): void
    {
        unset($GLOBALS['__PHPUNIT_BOOTSTRAP']);
        parent::tearDown();
    }

    public function testMainProcessOwnsTheProjectConfigurationBackup(): void
    {
        unset($GLOBALS['__PHPUNIT_BOOTSTRAP']);

        $this->assertTrue(BootstrapBase::ownsProjectConfigurationBackup());
    }

    public function testPhpUnitIsolationChildDoesNotOwnTheProjectConfigurationBackup(): void
    {
        // PHPUnit's child process template sets this global right before it requires the bootstrap.
        $GLOBALS['__PHPUNIT_BOOTSTRAP'] = '/path/to/bootstrap.php';

        $this->assertFalse(BootstrapBase::ownsProjectConfigurationBackup());
    }
}

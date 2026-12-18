<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace local_multistepform\external;

use core_external\external_api;
use local_multistepform\manager;

/**
 * Tests for the local_multistepform_load_step web service.
 *
 * @package   local_multistepform
 * @copyright 2026 Wunderbyte GmbH
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers    \local_multistepform\external\load_step
 */
final class load_step_test extends \advanced_testcase {
    /**
     * Every step of a three-step form can be loaded through the web service.
     *
     * The web service must not call debugging(), e.g. for deprecated class names.
     *
     * @return void
     */
    public function test_load_every_step(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        // Same setup as testpage.php.
        $steps = [];
        foreach ([1 => 'step1', 2 => 'step2', 3 => 'step3'] as $number => $form) {
            $steps[$number] = [
                'label' => 'Step ' . $number,
                'formclass' => 'local_multistepform\\\\form\\\\' . $form,
                'stepidentifier' => $form,
                'formdata' => ['id' => 1],
            ];
        }
        new manager('load_step_test', $steps, 0, true, true, '/local/multistepform/testpage.php');

        foreach (array_keys($steps) as $number) {
            $result = load_step::execute('load_step_test', 0, $number);
            $result = external_api::clean_returnvalue(load_step::execute_returns(), $result);

            $this->assertEquals($number, $result['step']);
            $this->assertNotEmpty($result['template']);
            $this->assertSame('', $result['returnurl']);
            $data = json_decode($result['data'], true);
            $this->assertStringContainsString('<form', $data['formhtml']);
            $this->assertStringContainsString('form\\\\step' . $number, $data['formclass']);
        }

        $this->assertDebuggingNotCalled();
    }
}

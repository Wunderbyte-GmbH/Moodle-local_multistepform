## Version 2.0.0 (2026121800)
* Supports Moodle 4.5 to 5.3 (Wunderbyte-GmbH/Wunderbyte-GmbH#2686). For Moodle 4.1 to 4.4 use the `MOODLE_401_STABLE` branch (version 1.1.x).
* Bugfix: The load_step web service uses the `core_external` classes. On Moodle 5.3 the old class names caused debugging messages.
* Improvement: PHPUnit test for the load_step web service.
* Linting: Fix mustache lint, stylelint and the AMD build in CI.

## Version 1.1.1 (2026100900)
* Bugfix: Edits can now be viewed in multistepform.

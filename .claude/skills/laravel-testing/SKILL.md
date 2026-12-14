---
name: laravel-testing
description: Run PHPUnit tests, Laravel Pint, PHPStan, and Dusk inside Laravel Homestead while following .claude/skills/testing-best-practices/SKILL.md. Use whenever writing tests or modifying PHP files, models, controllers, migrations, or frontend views.
---

# Laravel Testing & Verification Workflow (Homestead + PHPUnit)

## 1. Test Design & Standards
- **Follow Existing Guidelines:** Before writing, modifying, or debugging any tests, read `.claude/skills/testing-best-practices/SKILL.md` and follow all test structure, assertion, factory, and naming conventions defined there.
- **Separation of Concerns:** Defer to `.claude/skills/testing-best-practices/SKILL.md` for *how* tests are written; use this skill strictly for Homestead execution and verification gates.

## 2. Dynamic Homestead Execution
- **Detect Shell Context:** Check whether you are already inside the Homestead VM (e.g., `whoami` is `vagrant` or `$PWD` starts with `/home/vagrant/code/`) or on the host machine.
- **Resolve Dynamic VM Project Path:** Derive the project folder name dynamically from the current host repository directory (`PROJECT_NAME=$(basename "$PWD")`), mapping to `/home/vagrant/code/$PROJECT_NAME`.
- **Running from Host:** If on the host machine, execute all test and quality commands inside the VM (via `homestead ssh` or `vagrant ssh` from your Homestead directory):
  `cd /home/vagrant/code/$(basename "$PWD") && <command>`
  Do **not** run PHPUnit or Dusk directly on the host machine, as PHP versions, database sockets, and ChromeDriver live inside the VM.
- **Database Guardrail:** Before running tests, verify `phpunit.xml` or `.env.testing` uses a dedicated test database (such as `:memory:` SQLite or a separate `_test` database) so the local Homestead development database is never wiped.

## 3. Iterative Testing (PHPUnit)
- **Narrow First:** While developing or fixing a bug, run targeted PHPUnit tests before running the full suite:
  `php artisan test --filter=<TestClassOrMethodName>`
- **Inspect Failures:** If a test fails, read the assertion error and stack trace, fix the root cause in the application or test code (following `.claude/skills/testing-best-practices/SKILL.md`), and re-run the filtered test until it passes.

## 4. Conditional Quality & Browser Checks
Check `composer.json` or `vendor/bin/` inside the project and run only the tools installed in this repository:

- **Laravel Pint (Code Style):**
  - *Check if installed:* `test -f vendor/bin/pint`
  - *Run:* `./vendor/bin/pint --test` (if formatting violations appear on modified files, run `./vendor/bin/pint` to fix them)
- **PHPStan / Larastan (Static Analysis):**
  - *Check if installed:* `test -f vendor/bin/phpstan`
  - *Run:* `./vendor/bin/phpstan analyse --memory-limit=512M`
- **Laravel Dusk (Browser Tests):**
  - *Check if installed:* `grep -q "laravel/dusk" composer.json`
  - *Run:* Only run Dusk when UI, Blade/Vue components, routes, or JavaScript flows changed—or when explicitly asked:
    `php artisan dusk` (use `--filter=<TestName>` during iteration)

## 5. Final Verification Gate
Before concluding any task, ensure all applicable checks pass cleanly inside Homestead:
1. `./vendor/bin/pint --test` *(if installed)*
2. `./vendor/bin/phpstan analyse --memory-limit=512M` *(if installed)*
3. `php artisan test` *(full PHPUnit suite)*
4. `php artisan dusk` *(if installed and UI/frontend flows were touched)*

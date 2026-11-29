# Upgrade to Silverstripe CMS 6

## 1. Requirements (`composer.json`)

⚠️ BREAKING CHANGE: Dependencies now require SS6-compatible versions:

| Package | Old | New |
|---|---|---|
| `silverstripe/recipe-cms` | `^5` | `^6.0` |
| `dynamic/silverstripe-country-dropdown-field` | `^2.0` | `^3.0` |
| `colymba/gridfield-bulk-editing-tools` | `^4.0` | `^5.0` |
| `sunnysideup/permission_provider`, `google-calendar-interface`, `email_reminder`, `yes-no-any-filter`, `sanitise-class-name` | `5.x-dev` | `dev-main` |

**🚨 CRITICAL REVIEW REQUIRED: Five sunnysideup modules are pinned to `dev-main`. Verify each is SS6 compatible, and switch to tagged releases once available. Your project needs `minimum-stability: dev` (or explicit `@dev` constraints) to install them.**

## 2. BuildTasks (`src/Tasks/*`)

⚠️ BREAKING CHANGE: `MonthlyTourReport`, `YearlyTourReport`, `AnyDateTourReport` and `TourBuilder` are ported to the SS6 BuildTask API.

- Replace `run($request)` with `protected function execute(InputInterface $input, PolyOutput $output): int` (return `Command::SUCCESS`).
- Replace `private static $segment` with `private static string $commandName`.
- Type `$title` as `protected string $title`.
- Make `$description` `protected static string $description`.
- Replace `$request->getVar('x')` with `$input->getOption('x')`. Options must be declared in `getOptions()`. Declared options: `action`, `yearmonth`, `year`, `from`, `until`.
- `setStartAndEndDate()` now takes `?InputInterface` instead of `?HTTPRequest`. The protected `$request` property is removed from `MonthlyTourReport`.

If you extend these tasks, update your subclasses to match (including the typed `$title` and static `$description`).

URL and CLI changes:

- Task URLs are now `dev/tasks/<commandName>` (e.g. `dev/tasks/monthlytourreport`, `dev/tasks/TourBuilder`). Update cron jobs, bookmarks and hardcoded links.
- Options are passed as `--action=view` on the CLI, or `?action=view` in the browser. Example: `--yearmonth=2011-11`.

**🚨 CRITICAL REVIEW REQUIRED: The tasks still output with `echo` / `DB::alteration_message` instead of `PolyOutput`. Output may not appear correctly in the new CLI/browser runners. Test every task, including the email action and the default action selection (which still relies on `Director::is_cli()`).**

**🚨 CRITICAL REVIEW REQUIRED: `MontlyTourReportLinks` and `YearlyTourReportLinks` build links to the tasks via `Link()` and were not changed. Confirm the generated links resolve to the new `commandName` URLs.**

## 3. Forms and validation

⚠️ BREAKING CHANGE: `RequiredFields` is replaced by `RequiredFieldsValidator`.

- Replace `SilverStripe\Forms\RequiredFields` with `SilverStripe\Forms\RequiredFieldsValidator`.
- Applies to `SelfCheckInForm`, `TourBookingCancellationForm`, and `Booking::getFrontEndValidator()` / `Waitlister::getFrontEndValidator()`. The return type of those two methods is now `RequiredFieldsValidator`.

## 4. Namespace changes

⚠️ BREAKING CHANGE: Update imports in any code of yours that touches these classes:

- `SilverStripe\ORM\ArrayList` → `SilverStripe\Model\List\ArrayList`
- `SilverStripe\View\ArrayData` → `SilverStripe\Model\Data\ArrayData`

Changed in `TourBookingPageController`, the report classes and the tasks.

## 5. CMS fields (`TourBookingPage`)

`getCMSFields()` no longer creates `OnLocationCheckinMessage` and `NotOnLocationCheckinMessage` fields. It now fetches the existing scaffolded fields, sets title and description, and moves them to `Root.Messages`.

**🚨 CRITICAL REVIEW REQUIRED: If either field is not scaffolded (e.g. the `$db` entry is missing or defined elsewhere), it is silently skipped and disappears from the CMS. Confirm both exist as `Text`/`HTMLText` DB fields and appear under Messages.**

## 6. Security fix

`TourDayFilter::apply()` now casts the filter value to `int` before interpolating it into raw SQL (SQL injection fix). No action required.

## 7. Known issues to follow up

**🚨 CRITICAL REVIEW REQUIRED: `TourBookingPageController::confirmonecheckin` does not null-check the booking before use (the permission check is present). Add a guard that returns a 404 or error response if no booking is found.**

## Housekeeping

- `.agents/` added to `.gitignore`.
- Unused `HTTPRequest` imports remain in the task classes and can be removed.

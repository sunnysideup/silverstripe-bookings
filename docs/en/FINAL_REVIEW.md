# Final review

## Fixed
- `src/Tasks/*.php`: ported BuildTasks to SS6 API (`execute(InputInterface, PolyOutput)`, typed `$title`, static `$description`, `$commandName` replacing `$segment`, `getOptions()` replacing request GET vars); `run($request)` no longer exists in SS6.
- `src/Search/TourDayFilter.php`: cast filter value to int to prevent SQL injection in raw `where()`.

## ⚠️ Upgrade work still to do
- `src/Tasks/*.php`: tasks still `echo` / `DB::alteration_message` output rather than using `PolyOutput`; task URLs are now `dev/tasks/<commandName>` and should be tested. Options are now passed as `--action=view` style on CLI / `?action=` in browser.
- `composer.json`: depends on `dev-main` of several sunnysideup modules; verify they are SS6 compatible.
- `src/Pages/TourBookingPageController.php`: `confirmonecheckin` does not null-check the booking (permission check is present).

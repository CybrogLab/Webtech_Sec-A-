# FindoraMVC checks

Tested a separate copy with a fresh database name on Linux, PHP 8.4 and MariaDB 11.8. No test accounts or sample evidence are in the package.

- Imported both SQL scripts. Compared the packaged scripts with the prior revision. No changes.
- Checked all PHP files and JavaScript syntax, and checked static template links relative to the public controller URLs.
- Tested registration, moderator setup lockout, login, logout, profile updates, application upload and approval, category CRUD, moderator preferences, complaint resolution, suspension and restoration.
- Confirmed Owner deletion of an unclaimed report, Finder update and deletion of their own unlinked item, Officer update and deletion of a separate unlinked listing, and Moderator deletion of a temporary category.
- Tested future date rejection, invalid photo content, repeated claims, role restrictions, missing token, proof access and denial of Owner access to the moderator JSON route.
- Completed one officer return and one direct finder return. Verified a finder could not complete a return after intake.
- Chromium at 390px width exercised registration field visibility, password mismatch feedback, empty officer application, invalid login email, all four logins, both AJAX buttons for each role, layout change, shortcut navigation and logout. No JavaScript page errors in that run. The final PHP-only compatibility and model edits were checked through the HTTP tests.

Windows XAMPP, Apache access rules, existing local uploads, simultaneous operations and all possible inputs were not tested. No academic grade or individual authorship can be established through runtime testing.

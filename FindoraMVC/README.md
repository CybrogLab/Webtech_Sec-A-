# FindoraMVC | Existing installation

1. Back up the current folder, uploads and database. Extract alongside the old app at C:\xampp\htdocs\FindoraMVC. Keep the new .htaccess files.
2. Your existing lost_and_found_db can be reused after the earlier three category changes. No new schema changes. Do not reimport either SQL file if the account and tables already work. Match the credentials and port in config/db.php to your installation. The default is 3307. PHP and this database connection use Bangladesh time.
3. Copy existing uploaded documents and photos only, preserving filenames. Use the following old → new paths. Do not overwrite the new .htaccess rules.

   - owner/tonni owner/WT Final Project/uploads → owner/uploads
   - finder/project-fixed/uploads → finder/uploads
   - officer/uploads → officer/uploads

4. Start Apache and MySQL. Use http://localhost/FindoraMVC/ in a fresh browser profile. Existing accounts use the same passwords. Both copies point to the same data, so use only the new app after migration. Keep the old folder backup outside htdocs. Use fictitious evidence for demonstration. Legacy proof files without the proof_ prefix may lack direct Apache protection.
5. Read VIVA.html for the new paths. Earlier study guides refer to the original ZIP.

## New installation only
1. Use XAMPP with PHP 8.1 or newer, Apache and MariaDB. Enable mysqli with mysqlnd, mbstring and fileinfo in php.ini. For 5 MB documents set upload_max_filesize to 5M or higher and post_max_size to at least 8M. Restart Apache after editing php.ini.
2. Extract the ZIP so that C:\xampp\htdocs\FindoraMVC\index.php exists. Keep the .htaccess files. Use Apache 2.4 with AllowOverride All enabled for the project. PHP needs write permission in the three uploads folders.
3. Start Apache and MySQL. In phpMyAdmin, sign in as a database administrator. Use a fresh installation or a separate local database instance. Export any existing lost_and_found_db first. The scripts create tables and do not upgrade an earlier database.
4. Import database/findora_db.sql, then database/create_findora_app_user.sql. The second script creates or resets the local findora_app login for localhost and 127.0.0.1. If you already use that login elsewhere, pick a new name in both the script and config/db.php first. Replace the classroom password in both files before sharing your installation.
5. Check FINDORA_DB_PORT in config/db.php. It keeps the original project's 3307. If XAMPP shows 3306, set the constant to 3306. Keep the host 127.0.0.1. The web address uses Apache's port, which is separate from the database port.
6. On that computer open http://localhost/FindoraMVC/admin_setup.php and create the first moderator using a password of at least 12 characters. Setup closes once a moderator exists.
7. Open http://localhost/FindoraMVC/ and sign in. Use the role links or choose Any account. The database role determines access. Different roles need different email addresses. Use separate browser profiles for simultaneous logins.

For a local privacy check, open http://localhost/FindoraMVC/database/findora_db.sql in a browser. Apache should return 403. If it downloads, fix Apache overrides before uploading any documents. PHP's built-in server ignores .htaccess. Do not host this teaching build on the public internet.

## Demonstration

1. Create Owner and Finder accounts. Enter a city and country for the Owner. Submit a Local Officer application with an 11-digit number, a unique employee ID and a sample JPG, PNG or PDF.
2. As moderator, choose Applications, inspect the document, select Approve and apply. The officer can now use the application password. Request information records a decision for manual follow-up. There is no email service.
3. As Owner, report a lost bag. As Finder, report a bag in the same category. Use different identifying details so the reviewer has evidence to compare.
4. On the Owner overview, search for the bag. Try the suspicious listing form with its FND code and review it as moderator under User reports. This is separate from a claim for ownership.
5. As Owner, open My reports and claims, then Matches. Select Submit Claim and include proof. Use the Finder to approve the claim and complete the handover.
6. Repeat with a second item. This time have the officer receive the bag first and record a locker and intake notes. The officer can review and complete the handover. The finder cannot complete it after intake.
7. Refresh counts. Inspect the moderator's Handover History, Activity Logs and Settings. Suspend a test account and refresh a protected page in that user's browser. Restore the account and sign in again.


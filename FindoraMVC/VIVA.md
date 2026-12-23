# Findora MVC | Faculty demonstration guide

## How to navigate

Start at index.php. The root PHP files forward to common/control. Each folder named owner, finder, officer, admin or common has model (database work), control (request handling and PHP checks) and view (display). Templates use PHP to print values safely. Open the controller URL, never the view directly. Use the exact spelling and spaces shown here. In the tables below, omit the .php extension when searching by base name.

Example: the URL admin/control/database.php checks the moderator account, calls admin/model/AdminModel.php, then includes admin/view/database.php. A form in that view posts back to the controller. HTML and CSS are presentation. PHP can appear in all three layers.

The lists below count user tasks. Each includes at least eight and all four CRUD letters. A shared model handles transactions that affect multiple roles. The lists do not claim that shared code was independently written four times. C means create, R read, U update and D delete.

## Owner

Open owner/control and owner/view. Matching filenames contain the controller and template. OwnerModel means owner/model/OwnerModel.php. Workflow means common/model/WorkflowModel.php.

|Task|CRUD|Controller|Model function and table|
|---|---|---|---|
|Report a loss|C|report lost|Workflow.createLostItem → lost_items|
|List or search own losses|R|lost item|OwnerModel.listLost → lost_items|
|Remove an unclaimed loss|D|lost item|OwnerModel.deleteLost → lost_items|
|Find potential matches|R|matches|Workflow.getOwnerLostItems and getActiveFoundItems, then OwnerModel.matchingItems|
|Submit ownership evidence|C|submit claim|Workflow.createClaim → claims, updates both item statuses|
|Read recent claims|R|owner dashboard|OwnerModel.recentClaims → claims, found_items and item_history|
|Read latest lost reports|R|owner dashboard|OwnerModel.recentLost → lost_items|
|Load profile|R|update profile|OwnerModel.ownerProfile → owners|
|Edit profile|U|update profile|OwnerModel.saveOwner → owners and users|
|Search available finds|R|ajax|Dashboard.dashboardSearch → found_items|

## Finder

Start with finder/view/report-found.php. The hyphenated control/report-found.php loads categories. The form submits to control/report_found.php with an underscore. FinderModel means finder/model/FinderModel.php.

|Task|CRUD|Controller|Model function and table|
|---|---|---|---|
|Report a find|C|report_found|Workflow.createFoundItem → found_items|
|Read personal items|R|my-found-items|Workflow.getFinderItems → found_items|
|Change eligible status|U|finder_actions|FinderModel.updateFoundItem → found_items|
|Delete own eligible item|D|finder_actions|FinderModel.deleteFoundItem → found_items|
|Look up lost reports|R|lost-reports|FinderModel.getLostReports → lost_items|
|Inspect claims|R|claim-requests|Workflow.getClaimsForReviewer → claims for this finder|
|Decide claim|U|review_claim|Workflow.reviewClaim → claims and item states|
|Return a bag still with finder|C|handover|Workflow.completeHandover → handovers and item_history|
|Read profile|R|profile-page|FinderModel.getProfile → finders|
|Edit profile|U|profile|FinderModel.updateProfile → finders and users|

For update and delete use view/my-found-items.php. Review and return forms are in view/claim-requests.php. Profile edits use view/profile-page.php.

## Officer

OfficerModel means officer/model/OfficerModel.php. Start at officer/control/regOfficer.php. It loads regOff.php for application validation. The main templates are officer/view/regOfficer.php, items.php and claims.php.

|Task|CRUD|Controller|Model function and table|
|---|---|---|---|
|Apply for office access|C|regOff|OfficerModel.submitApplication → officer_applications|
|Search lost and found records|R|items|OfficerModel.getItems → both item tables using UNION ALL|
|Receive a physical item|U|items|Workflow.receiveItem → found_items custody and storage|
|Moderate an eligible listing|U|items|OfficerModel.updateItem → lost_items or found_items|
|Delete an unlinked listing|D|items|OfficerModel.deleteItem → lost_items or found_items|
|Inspect evidence and claims|R|claims|Workflow.getClaimsForReviewer → claims joined with reports|
|Record a decision|U|claims|Workflow.reviewClaim → claims|
|Complete office handover|C|claims|Workflow.completeHandover → handovers and item_history|
|Check office workload|R|ajax|Dashboard.dashboardCounts → found_items and claims|
|Find custody by code|R|ajax|Dashboard.dashboardSearch → found_items|

Approval confirms ownership. Custody determines who can return the item. Before intake only the reporting finder can complete the return. After intake an authorized officer completes it. The archive preserves both receiving and completing accounts.

## Your module — Platform Moderator

The folder name is admin. The database role is moderator. A controller named database.php is the workbench request handler. The connection is in config/db.php. All workbench forms are in admin/view/database.php. Open admin/control/database.php and find the action from the middle column. Then open admin/model/AdminModel.php and find the method in the last column.

|Task|Action or control|Model method and table|
|---|---|---|
|C Add category|add_category, line 19|addCategory, line 206 → categories|
|R Display categories|database| getCategories → categories|
|U Edit or deactivate|update_category, line 27|updateCategory, line 213 → categories|
|D Delete unused test category|delete_category, line 37|deleteCategory, line 222 → categories|
|R List accounts|database|getUsers → users|
|U Suspend or restore|update_user, line 44|updateUser, line 229 → users|
|D Remove eligible account|delete_user, line 52|deleteUser, line 239 → users and profile|
|R Inspect listings|database|getItems → lost_items and found_items|
|U Moderate listing|update_item, line 59|updateItem, line 312 → item table|
|D Remove eligible listing|delete_item, line 73|deleteItem, line 352 → item table|
|R Monitor claims|database|getClaims → claims|
|U Resolve complaint|update_report, line 84|updateReport → reports|
|U Review application, C account on approval|update_application, line 92|updateApplication → reviewOfficerApplication, line 104 → officer_applications and users|
|R Inspect completed returns|database|getHistory → item_history|
|R Inspect recent actions|database|getRecentLogs → activity_logs|
|U Save appearance|settings|admin/model/Settings.php → savePreference → settings|

The dashboard controller uses Workflow.getAdminStats. User report means a complaint. Ownership claim means a request to recover a belonging. The moderator monitors claims and handles complaints. The finder or officer decides ownership.

### Explain one action aloud

1. In the Users section I choose suspended and press Update. The form sends action, id, status and token.
2. common/control/auth.php verifies the token and checks my current account. admin/control/database.php requires moderator and checks the allowed status.
3. AdminModel.updateUser prepares SQL. The two question marks take status and account ID. bind_param uses s for string and i for integer. The WHERE clause excludes moderators.
4. execute runs the update. affected_rows must equal one. An unchanged value can also produce zero. A successful update is logged.
5. The next protected request from the suspended account clears its session. I can restore access with active. This preserves history.

## AJAX and JSON

Each role has two GET actions on the common overview. Open the role's control/ajax.php and model/Dashboard.php. The browser script is common/view/assets/dashboard.js. The view common/view/dashboard.php sets data-endpoint according to the checked role. Only the server session grants access. Each endpoint requires its own role and calls its own dashboardCounts or dashboardSearch.

|Endpoint|action=counts|action=search&q=|
|---|---|---|
|owner/control/ajax.php|My losses, claims, pending claims|Available found items|
|finder/control/ajax.php|My total, active, pending and returned|Searching lost items|
|officer/control/ajax.php|In office, to review, ready at office|Found items with custody|
|admin/control/ajax.php|Users, open applications, open reports, handovers|Registered users and status|

Press F12 → Network → Fetch/XHR. Click Refresh counts, then Search with the field blank. Inspect Response. Counts are a JSON object such as {"Users":4,"Applications":0,"Open reports":1,"Handovers":2}. Search gives an array of up to ten objects with code, title and detail. PHP json_encode creates the response. fetch sends the request. response.json reads the response. textContent updates only the relevant elements. The workbench filter is a regular GET form. The AJAX search is on the common overview.

## Sessions and cookies

All four roles share one login system. Each signed-in browser session has three uses. Show common/control/auth.php and common/control/login.php.

- findora_user holds identity and role, with owner_id or finder_id where relevant. Login regenerates the session ID. findora_require_role rechecks users.status and role.
- token is a random value compared with the hidden field on POST using hash_equals. This helps prevent cross-site request forgery.
- findora_flash stores a one-time message across a redirect. findora_take_flash reads and clears it. Registration and login flows are shared. Owners, finders and officers can also demonstrate sending a listing concern. Moderators can demonstrate the setup message on a fresh installation.

Use F12 → Application → Cookies. After login switch Compact or Normal view. Each role uses three cookies including PHP's session ID, or two explicit preference cookies if your examiner excludes PHP's automatic cookie.

|Cookie|Purpose|Code|
|---|---|---|
|findora_session|Browser-session ID only|common/control/auth.php session_name and session_start|
|findora_role|Last successful role for 30 days|common/control/login.php calls preference|
|findora_layout_owner, findora_layout_finder, findora_layout_officer or findora_layout_moderator|One layout preference per role for 30 days|common/control/dashboard.php calls preference|

Switching roles in the same browser can leave other layout cookies present. The two shared cookie names are reused. The admin theme is a separate database preference. Logout clears the session. The preference cookies remain.

## PHP and JavaScript validation

Browser checks give feedback. PHP checks submissions again. Models enforce data relationships and allowed state changes. Prepared statements separate data from SQL. HTML output uses findora_h to escape text.

|Form|PHP location and examples|Browser side|
|---|---|---|
|Login and signup|common/control/login.php and signup.php check email, password, selected role and fields. Signup allows owner or finder, 2–100 character names and matching passwords of 8 or more bytes with letters and digits.|common/view/assets/signup.js changes required owner fields. form-validation.js checks required, lengths, phone, passwords and file limits. HTML type=email checks email format.|
|Lost and found|owner/control/report lost.php and finder/control/report_found.php check active category, 2–150 character name, 10–2000 description, valid nonfuture date and location.|The matching template sets required, maxlength, date max and file accept. Finder photo limit is 2 MB.|
|Owner claim|owner/control/submit claim.php checks FND code, report ID, proof and 10–2000 identifying characters. Workflow.createClaim checks ownership and duplicates.|Shared JS and HTML file, length and required checks.|
|Officer registration|officer/control/regOff.php checks 11 digits, employee ID, organization, agreement, matching password with a digit and document type and size.|officer/view/regOfficer.js checks fields and writes messages by field.|
|Review and handover|finder/control/review_claim.php, handover.php and officer/control/claims.php call Workflow.reviewClaim and completeHandover. The model checks custody, status, date, location and notes of at least five characters.|Required fields and date limits in the review views plus shared JavaScript.|
|Moderator|admin/control/database.php checks category lengths, IDs, status and decisions. settings.php checks allowed themes, density and accent.|admin/view/database.php uses required, maxlength, selects and confirmation prompts plus the common script. There is no separate admin validation library.|

CSS lives in common/view/assets/findora.css and admin/view/style.css. Show .grid, .card, the mobile media rule and the moderator theme selectors. A hidden button provides no authorization. The server checks the role.

## Common model reference

- common/model/Account.php handles shared signup, login queries, profile IDs, active categories, account checks, document lookup and logging.
- common/model/WorkflowModel.php contains createLostItem, createFoundItem, createClaim, reviewClaim, receiveItem and completeHandover. A transaction keeps the handover, archive, active record removal and status changes together. A failed database operation rolls back the transaction.
- common/model/Reports.php inserts complaints. common/control/document.php checks who can access the documents.
- database/findora_db.sql defines 13 tables. users, owners and finders identify accounts and profiles. categories, lost_items and found_items describe listings. officer_applications, claims, handovers and item_history support the workflow. reports, settings and activity_logs support moderation. Relationships use joins and PHP checks. The schema does not declare foreign keys.

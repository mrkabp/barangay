<?php
// core/handleForms.php
// SERVER SIDE: every form in the app posts here.
// Each form has a hidden field named "action" that tells us what to do.
// Flow: form (browser) -> this file -> models.php (database) -> redirect back to a page.

require_once 'models.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php");
    exit;
}

// Send the user to a page (with an optional message), then stop.
function go($page, $message = '') {
    if ($message) setMessage($message);
    header("Location: ../$page");
    exit;
}

// Stop the request if the logged-in user does not have the needed role.
function need($roles) {
    if (!hasRole($roles)) go('dashboard.php', 'Access denied.');
}

$action = $_POST['action'] ?? '';
$me     = currentUserId();

switch ($action) {

    /* ---------- Visitor: register and login ---------- */

    case 'register':
        if (passwordError($_POST['password']))
            go('register.php', passwordError($_POST['password']));
        if (getUserByLogin($_POST['username']) || getUserByLogin($_POST['email']))
            go('register.php', 'That username or email is already used.');

        $userId = createUser($_POST['username'], $_POST['email'], $_POST['password'], 'resident');
        addResident($_POST, $userId, $userId);
        logActivity($userId, 'register', 'New resident account');
        go('login.php', 'Account created. You can log in now.');
        break;

    case 'login':
        $user = getUserByLogin($_POST['login']);
        if ($user && $user['status'] == 'active' && password_verify($_POST['password'], $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => $user['id'], 'username' => $user['username'], 'role' => $user['role']];
            logActivity($user['id'], 'login');
            go('dashboard.php');
        }
        go('login.php', 'Wrong username/email or password.');
        break;

    /* ---------- Resident ---------- */

    case 'update_profile':
        need('resident');
        $resident = getResidentByUser($me);
        updateResident($resident['id'], $_POST);
        go('profile.php', 'Profile updated.');
        break;

    case 'apply':
        need('resident');
        $resident = getResidentByUser($me);
        $program  = getProgram($_POST['program_id']);

        if (!$program || !isProgramOpen($program)) go('programs.php', 'This program is closed.');
        if (hasApplied($program['id'], $resident['id'])) go('my_applications.php', 'You already applied.');

        createApplication($program['id'], $resident['id']);
        logActivity($me, 'apply', 'Applied to: ' . $program['title']);
        go('my_applications.php', 'Application submitted.');
        break;

    case 'submit_concern':
        need('resident');
        $resident = getResidentByUser($me);
        createConcern($resident['id'], $_POST);
        go('concerns.php', 'Thank you! Your concern was sent to the barangay.');
        break;

    /* ---------- Barangay Staff ---------- */

    case 'save_program':
        need('staff');
        if ($_POST['id']) {
            updateProgram($_POST['id'], $_POST);
            logActivity($me, 'update_program', $_POST['title']);
        } else {
            createProgram($_POST, $me);
            logActivity($me, 'create_program', $_POST['title']);
        }
        go('manage_programs.php', 'Program saved.');
        break;

    case 'delete_program':
        need('staff');
        deleteProgram($_POST['id']);
        logActivity($me, 'delete_program', 'Program ID ' . $_POST['id']);
        go('manage_programs.php', 'Program deleted.');
        break;

    case 'review_application':
        need('staff');
        $status = ($_POST['decision'] == 'approved') ? 'approved' : 'rejected';
        reviewApplication($_POST['id'], $status, $_POST['remarks'], $me);
        logActivity($me, 'review_application', "Application ID {$_POST['id']} $status");
        go('review_applications.php', "Application $status.");
        break;

    case 'save_announcement':
        need('staff');
        if ($_POST['id']) {
            updateAnnouncement($_POST['id'], $_POST);
        } else {
            createAnnouncement($_POST, $me);
        }
        logActivity($me, 'save_announcement', $_POST['title']);
        go('manage_announcements.php', 'Announcement saved.');
        break;

    case 'delete_announcement':
        need('staff');
        deleteAnnouncement($_POST['id']);
        go('manage_announcements.php', 'Announcement deleted.');
        break;

    case 'update_concern':
        need('staff');
        updateConcernStatus($_POST['id'], $_POST['status'], $me);
        go('manage_concerns.php', 'Concern status updated.');
        break;

    case 'save_resident':
        need('staff');
        if ($_POST['id']) {
            updateResident($_POST['id'], $_POST);
            $residentId = $_POST['id'];
        } else {
            $residentId = addResident($_POST, null, $me);   // no login account
        }
        setHousehold($residentId, $_POST['household_id']);
        logActivity($me, 'save_resident', $_POST['first_name'] . ' ' . $_POST['last_name']);
        go('residents.php', 'Resident record saved.');
        break;

    case 'add_household':
        need('staff');
        addHousehold($_POST['household_name'], $_POST['address']);
        go('residents.php', 'Household added.');
        break;

    /* ---------- System Admin ---------- */

    case 'create_user':
        need('admin');
        if (passwordError($_POST['password'])) go('users.php', passwordError($_POST['password']));
        if (getUserByLogin($_POST['username']) || getUserByLogin($_POST['email']))
            go('users.php', 'That username or email is already used.');
        createUser($_POST['username'], $_POST['email'], $_POST['password'], $_POST['role']);
        logActivity($me, 'create_user', $_POST['username'] . ' (' . $_POST['role'] . ')');
        go('users.php', 'Account created.');
        break;

    case 'change_role':
        need('admin');
        updateUserRole($_POST['id'], $_POST['role']);
        logActivity($me, 'change_role', 'User ID ' . $_POST['id'] . ' is now ' . $_POST['role']);
        go('users.php', 'Role updated.');
        break;

    case 'delete_user':
        need('admin');
        if ($_POST['id'] == $me) go('users.php', 'You cannot delete your own account.');
        deleteUser($_POST['id']);
        logActivity($me, 'delete_user', 'User ID ' . $_POST['id']);
        go('users.php', 'Account deleted.');
        break;

    default:
        go('index.php');
}

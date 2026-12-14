<?php
// core/models.php
// All database functions live here. Pages call them to SHOW data,
// and handleForms.php calls them to SAVE data.

require_once __DIR__ . '/dbConfig.php';
require_once __DIR__ . '/layout.php';

const EDUCATION_LEVELS = ['Elementary', 'High School', 'Senior High School', 'College', 'Vocational'];
const INCOME_LEVELS    = ['Low Income', 'Middle Income', 'High Income'];
const PROGRAM_TYPES    = ['Scholarship', 'Financial Assistance', 'Government Benefit'];

/* ============ HELPERS ============ */

// Makes text safe to print in HTML.
function e($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

// Prints <option> tags for a dropdown and marks the selected one.
function options($list, $selected = '') {
    foreach ($list as $item) {
        $sel = ($item == $selected) ? 'selected' : '';
        echo "<option $sel>" . e($item) . "</option>";
    }
}

function age($birthdate) {
    return (new DateTime($birthdate))->diff(new DateTime())->y;
}

function setMessage($text) { $_SESSION['message'] = $text; }

function showMessage() {
    if (isset($_SESSION['message'])) {
        echo '<p class="message">' . e($_SESSION['message']) . '</p>';
        unset($_SESSION['message']);
    }
}

/* ============ LOGIN / ROLES ============ */

// Password rules. Returns an error message, or '' if the password is OK.
// Rules: at least 8 characters, one uppercase letter, and one number or symbol.
function passwordError($password) {
    if (strlen($password) < 8)                  return 'Password must be at least 8 characters.';
    if (!preg_match('/[A-Z]/', $password))      return 'Password needs at least one uppercase letter.';
    if (!preg_match('/[0-9\W_]/', $password))   return 'Password needs at least one number or symbol.';
    return '';
}

function isLoggedIn()  { return isset($_SESSION['user']); }
function currentRole() { return $_SESSION['user']['role'] ?? 'visitor'; }
function currentUserId() { return $_SESSION['user']['id'] ?? null; }
function hasRole($roles) { return in_array(currentRole(), (array)$roles); }

// Put this at the top of a page that only some roles may open.
function requireRole($roles) {
    if (!isLoggedIn()) { header("Location: login.php"); exit; }
    if (!hasRole($roles)) {
        setMessage("You are not allowed to open that page.");
        header("Location: dashboard.php");
        exit;
    }
}

/* ============ USERS ============ */

// Find a user by username OR email.
function getUserByLogin($login) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email_address = ?");
    $stmt->execute([$login, $login]);
    return $stmt->fetch();
}

function createUser($username, $email, $password, $role) {
    global $pdo;
    $sql = "INSERT INTO users (username, email_address, password_hash, role) VALUES (?, ?, ?, ?)";
    $pdo->prepare($sql)->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
    return $pdo->lastInsertId();
}

function getAllUsers() {
    global $pdo;
    return $pdo->query("SELECT * FROM users ORDER BY role, username")->fetchAll();
}

function updateUserRole($id, $role) {
    global $pdo;
    $pdo->prepare("UPDATE users SET role = ? WHERE id = ?")->execute([$role, $id]);
}

function deleteUser($id) {
    global $pdo;
    $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
}

/* ============ HOUSEHOLDS & RESIDENTS ============ */

function getHouseholds() {
    global $pdo;
    return $pdo->query("SELECT * FROM households ORDER BY household_name")->fetchAll();
}

function addHousehold($name, $address) {
    global $pdo;
    $pdo->prepare("INSERT INTO households (household_name, address) VALUES (?, ?)")->execute([$name, $address]);
}

// $d is the form data ($_POST). $userId is NULL when staff add a resident without an account.
function addResident($d, $userId, $createdBy) {
    global $pdo;
    $sql = "INSERT INTO residents (user_id, first_name, last_name, birthdate, sex, contact_number,
                                   education_level, socioeconomic_status, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $pdo->prepare($sql)->execute([$userId, $d['first_name'], $d['last_name'], $d['birthdate'], $d['sex'],
        $d['contact_number'], $d['education_level'], $d['socioeconomic_status'], $createdBy]);
    return $pdo->lastInsertId();
}

function updateResident($id, $d) {
    global $pdo;
    $sql = "UPDATE residents SET first_name = ?, last_name = ?, birthdate = ?, sex = ?, contact_number = ?,
                   education_level = ?, socioeconomic_status = ? WHERE id = ?";
    $pdo->prepare($sql)->execute([$d['first_name'], $d['last_name'], $d['birthdate'], $d['sex'],
        $d['contact_number'], $d['education_level'], $d['socioeconomic_status'], $id]);
}

function setHousehold($residentId, $householdId) {
    global $pdo;
    $pdo->prepare("UPDATE residents SET household_id = ? WHERE id = ?")->execute([$householdId ?: null, $residentId]);
}

function getResident($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM residents WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getResidentByUser($userId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM residents WHERE user_id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

function getAllResidents() {
    global $pdo;
    $sql = "SELECT r.*, h.household_name FROM residents r
            LEFT JOIN households h ON h.id = r.household_id
            ORDER BY r.last_name, r.first_name";
    return $pdo->query($sql)->fetchAll();
}

/* ============ PROGRAMS (scholarships, financial aid, benefits) ============ */

function getPrograms($type = '') {
    global $pdo;
    $sql = "SELECT * FROM programs" . ($type ? " WHERE type = ?" : "") . " ORDER BY deadline";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($type ? [$type] : []);
    return $stmt->fetchAll();
}

function getProgram($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM programs WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Values in the same order as the SQL below. Empty age boxes become NULL.
function programValues($d) {
    return [$d['type'], $d['title'], $d['description'], $d['qualifications'], $d['requirements'],
            $d['min_age'] ?: null, $d['max_age'] ?: null, $d['education_level'],
            $d['socioeconomic_status'], $d['status'], $d['deadline']];
}

function createProgram($d, $userId) {
    global $pdo;
    $sql = "INSERT INTO programs (type, title, description, qualifications, requirements, min_age, max_age,
                                  education_level, socioeconomic_status, status, deadline, posted_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $pdo->prepare($sql)->execute(array_merge(programValues($d), [$userId]));
}

function updateProgram($id, $d) {
    global $pdo;
    $sql = "UPDATE programs SET type = ?, title = ?, description = ?, qualifications = ?, requirements = ?,
                   min_age = ?, max_age = ?, education_level = ?, socioeconomic_status = ?,
                   status = ?, deadline = ? WHERE id = ?";
    $pdo->prepare($sql)->execute(array_merge(programValues($d), [$id]));
}

function deleteProgram($id) {
    global $pdo;
    $pdo->prepare("DELETE FROM programs WHERE id = ?")->execute([$id]);
}

// A program accepts applications only if it is "open" AND the deadline has not passed.
function isProgramOpen($program) {
    return $program['status'] == 'open' && $program['deadline'] >= date('Y-m-d');
}

// Does the resident match the program's age / education / income rules?
function isEligible($program, $resident) {
    $age = age($resident['birthdate']);
    if ($program['min_age'] && $age < $program['min_age']) return false;
    if ($program['max_age'] && $age > $program['max_age']) return false;
    if ($program['education_level'] != 'Any' && $program['education_level'] != $resident['education_level']) return false;
    if ($program['socioeconomic_status'] != 'Any' && $program['socioeconomic_status'] != $resident['socioeconomic_status']) return false;
    return true;
}

/* ============ APPLICATIONS ============ */

function hasApplied($programId, $residentId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE program_id = ? AND resident_id = ?");
    $stmt->execute([$programId, $residentId]);
    return $stmt->fetchColumn() > 0;
}

function createApplication($programId, $residentId) {
    global $pdo;
    $sql = "INSERT INTO applications (program_id, resident_id) VALUES (?, ?)";
    $pdo->prepare($sql)->execute([$programId, $residentId]);
}

// Optional filters: one resident's applications, or only one status.
function getApplications($residentId = null, $status = '') {
    global $pdo;
    $sql = "SELECT a.*, p.title AS program_title, p.type AS program_type,
                   CONCAT(r.first_name, ' ', r.last_name) AS resident_name,
                   r.birthdate, r.education_level, r.socioeconomic_status
            FROM applications a
            JOIN programs p  ON p.id = a.program_id
            JOIN residents r ON r.id = a.resident_id
            WHERE 1 = 1";
    $params = [];
    if ($residentId) { $sql .= " AND a.resident_id = ?"; $params[] = $residentId; }
    if ($status)     { $sql .= " AND a.status = ?";      $params[] = $status; }
    $stmt = $pdo->prepare($sql . " ORDER BY a.submitted_at DESC");
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function reviewApplication($id, $status, $remarks, $staffId) {
    global $pdo;
    $sql = "UPDATE applications SET status = ?, remarks = ?, reviewed_by = ?, reviewed_at = NOW() WHERE id = ?";
    $pdo->prepare($sql)->execute([$status, $remarks, $staffId, $id]);
}

/* ============ ANNOUNCEMENTS ============ */

function getAnnouncements($onlyPublished = true, $limit = 50) {
    global $pdo;
    $sql = "SELECT * FROM announcements" . ($onlyPublished ? " WHERE status = 'published'" : "")
         . " ORDER BY created_at DESC LIMIT " . (int)$limit;
    return $pdo->query($sql)->fetchAll();
}

function getAnnouncement($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM announcements WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function createAnnouncement($d, $userId) {
    global $pdo;
    $sql = "INSERT INTO announcements (title, details, status, posted_by) VALUES (?, ?, ?, ?)";
    $pdo->prepare($sql)->execute([$d['title'], $d['details'], $d['status'], $userId]);
}

function updateAnnouncement($id, $d) {
    global $pdo;
    $sql = "UPDATE announcements SET title = ?, details = ?, status = ? WHERE id = ?";
    $pdo->prepare($sql)->execute([$d['title'], $d['details'], $d['status'], $id]);
}

function deleteAnnouncement($id) {
    global $pdo;
    $pdo->prepare("DELETE FROM announcements WHERE id = ?")->execute([$id]);
}

/* ============ COMMUNITY CONCERNS ============ */

function createConcern($residentId, $d) {
    global $pdo;
    $sql = "INSERT INTO concerns (resident_id, type, title, details) VALUES (?, ?, ?, ?)";
    $pdo->prepare($sql)->execute([$residentId, $d['type'], $d['title'], $d['details']]);
}

function getConcerns($residentId = null) {
    global $pdo;
    $sql = "SELECT c.*, CONCAT(r.first_name, ' ', r.last_name) AS resident_name
            FROM concerns c JOIN residents r ON r.id = c.resident_id"
         . ($residentId ? " WHERE c.resident_id = ?" : "") . " ORDER BY c.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($residentId ? [$residentId] : []);
    return $stmt->fetchAll();
}

function updateConcernStatus($id, $status, $staffId) {
    global $pdo;
    $pdo->prepare("UPDATE concerns SET status = ?, updated_by = ? WHERE id = ?")->execute([$status, $staffId, $id]);
}

/* ============ REPORTS & DASHBOARD ============ */

// Counts rows in a table. Example: countRows('applications', "status = 'pending'")
// (table and where text come from our own code, never from user input)
function countRows($table, $where = '1') {
    global $pdo;
    return $pdo->query("SELECT COUNT(*) FROM $table WHERE $where")->fetchColumn();
}

// Returns something like ['pending' => 3, 'approved' => 5] for rows created in a date range.
function countByStatus($table, $dateColumn, $start, $end) {
    global $pdo;
    $sql = "SELECT status, COUNT(*) FROM $table WHERE $dateColumn >= ? AND $dateColumn < ? GROUP BY status";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$start, $end]);
    return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
}

function newResidentsBetween($start, $end) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM residents WHERE created_at >= ? AND created_at < ?");
    $stmt->execute([$start, $end]);
    return $stmt->fetchColumn();
}

/* ============ ACTIVITY LOGS ============ */

function logActivity($userId, $action, $details = '') {
    global $pdo;
    $pdo->prepare("INSERT INTO activity_logs (user_id, action, details) VALUES (?, ?, ?)")
        ->execute([$userId, $action, $details]);
}

function getLogs($limit = 100) {
    global $pdo;
    $sql = "SELECT l.*, u.username FROM activity_logs l
            LEFT JOIN users u ON u.id = l.user_id ORDER BY l.created_at DESC LIMIT " . (int)$limit;
    return $pdo->query($sql)->fetchAll();
}

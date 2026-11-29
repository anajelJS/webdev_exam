<?php

session_start();

require_once '../includes/connection.php';
require_once '../classes/auth.php';
require_once '../classes/platformInfo.php';

$auth = new Auth();
$platformInfo = new PlatformInfo($pdo);

$auth->requireAdmin($pdo);
$auth->requirePost();
$auth->validateCsrf();

$description = $_POST['description'] ?? null;
$mission = $_POST['mission'] ?? null;
$rules = $_POST['rules'] ?? null;
$contact = $_POST['contact'] ?? null;

foreach ([$description, $mission, $rules, $contact] as $value) {
    if (!is_string($value)) {
        exit("Invalid platform information.");
    }
}

$description = trim($description);
$mission = trim($mission);
$rules = trim($rules);
$contact = trim($contact);

$rules = str_replace("\r\n", "\n", $rules);
$rules = str_replace("\r", "\n", $rules);

foreach ([$description, $mission, $rules, $contact] as $value) {
    if ($value === '' || mb_strlen($value, 'UTF-8') > 2000) {
        exit("Each field must contain between 1 and 2000 characters.");
    }
}

$hasRule = false;

foreach (explode("\n", $rules) as $line) {
    if (trim($line) !== '') {
        $hasRule = true;
        break;
    }
}

if (!$hasRule) {
    exit("Add at least one community rule.");
}

if ($platformInfo->get() === null) {
    exit("Platform information is not available to edit yet.");
}

$saved = $platformInfo->update($description, $mission, $rules, $contact);

if (!$saved) {
    exit("Unable to save platform information.");
}

header("Location: index.php?page=platform&status=saved");
exit();

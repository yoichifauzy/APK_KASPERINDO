<?php
// Centralized app base path helper.
// Works both when the project is hosted in a subfolder (e.g. /APK_KAS)
// and when hosted at the domain root (e.g. /).

if (!isset($GLOBALS['APP_BASE_PATH'])) {
    $projectFolder = 'APK_KAS';

    $requestUri = $_SERVER['REQUEST_URI'] ?? '';
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';

    $pattern = '#/' . preg_quote($projectFolder, '#') . '(/|$)#';

    if (preg_match($pattern, $requestUri) || preg_match($pattern, $scriptName)) {
        $GLOBALS['APP_BASE_PATH'] = '/' . $projectFolder;
    } else {
        $GLOBALS['APP_BASE_PATH'] = '';
    }
}

function app_url(string $path = ''): string
{
    $base = $GLOBALS['APP_BASE_PATH'] ?? '';
    $path = ltrim($path, '/');
    return $base . '/' . $path;
}

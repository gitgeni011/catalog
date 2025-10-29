<?php
use App\Models\SettingsModel;

if (! function_exists('site_settings'))
{
    /**
     * Returns associative array of site settings, trying DB first, then writable/settings.json, then env.
     * @return array
     */
    function site_settings(): array
    {
        $settings = [];

        // Try DB first - wrap in try/catch in case DB not configured
        try {
            $model = new SettingsModel();
            // If table doesn't exist this may throw; catch below
            $dbSettings = $model->getAllSettings();
            if (! empty($dbSettings)) {
                // DB stores values as strings; decode JSON if necessary
                foreach ($dbSettings as $k => $v) {
                    $decoded = json_decode($v, true);
                    $settings[$k] = ($decoded === null && $v !== 'null') ? $v : $decoded;
                }
                return $settings;
            }
        } catch (\Exception $e) {
            // ignore and fallback
        }

        // Fallback to writable/settings.json
        $settingsFile = WRITEPATH . 'settings.json';
        if (is_file($settingsFile)) {
            $contents = file_get_contents($settingsFile);
            $fileSettings = json_decode($contents, true) ?: [];
            $settings = array_merge($settings, $fileSettings);
        }

        // Finally fallback to env vars
        $settings['wa_number'] = $settings['wa_number'] ?? getenv('WA_NUMBER') ?: '6280000000000';
        $settings['site_title'] = $settings['site_title'] ?? getenv('CI_SITE_TITLE') ?: 'Katalog';
        $settings['logo'] = $settings['logo'] ?? null;
        $settings['banner'] = $settings['banner'] ?? null;

        return $settings;
    }
}

<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->applySiteContent();

        // Skip on a fresh database (e.g. while running migrations) where settings don't exist yet.
        if (!\Schema::hasTable('generals') || !($general = general())) {
            return;
        }

        \Config::set("services.facebook.client_id", $general->fb_app_id);
        \Config::set("services.facebook.client_secret", $general->fb_app_secret);
        \Config::set("services.facebook.redirect", $general->fb_app_secret);

        \Config::set("services.google.client_id", $general->google_client_id);
        \Config::set("services.google.client_secret", $general->google_client_secret);
        \Config::set("services.google.redirect", $general->google_client_redirect_url);

        \Config::set("mail.mailers.smtp.transport", $general->mail_driver);
        \Config::set("mail.mailers.smtp.host", $general->mail_host);
        \Config::set("mail.mailers.smtp.port", $general->mail_port);
        \Config::set("mail.mailers.smtp.encryption", $general->mail_encryption);
        \Config::set("mail.mailers.smtp.username", $general->mail_username);
        \Config::set("mail.mailers.smtp.password", $general->mail_password);
    }

    /**
     * Overlay admin-edited website content (site_contents table) on the
     * defaults in config/united.php. Sections without a saved row keep the default.
     */
    private function applySiteContent(): void
    {
        try {
            $stored = \App\Models\SiteContent::allCached();
        } catch (\Throwable $e) {
            return; // table not migrated yet
        }

        foreach ($stored as $key => $value) {
            $section = config('united_admin.sections.'.$key);
            if (!$section || !is_array($value)) {
                continue;
            }
            if ($section['type'] === 'single') {
                foreach ($section['fields'] as $field => $def) {
                    if (array_key_exists($field, $value)) {
                        config()->set($def['target'] ?? "united.$key.$field", $value[$field]);
                    }
                }
            } else {
                config()->set("united.$key", $value);
            }
        }
    }
}

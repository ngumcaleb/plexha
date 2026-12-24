<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotificationTemplate;
use App\Support\Settings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    protected function definitions(): array
    {
        return [
            'business.verification_required' => ['label' => 'Require business verification before publishing', 'type' => 'boolean', 'default' => config('plexa.business.verification_required')],
            'business.allow_unverified_publish' => ['label' => 'Allow unverified businesses to publish content', 'type' => 'boolean', 'default' => config('plexa.business.allow_unverified_publish')],
            'listings.require_rereview_on_edit' => ['label' => 'Require re-review after material edits to approved listings', 'type' => 'boolean', 'default' => config('plexa.listings.require_rereview_on_edit')],
            'listings.featured_limit' => ['label' => 'Maximum featured listings', 'type' => 'integer', 'default' => config('plexa.listings.featured_limit')],
            'notifications.new_listing_to_students' => ['label' => 'Notify students about relevant new listings (opt-in)', 'type' => 'boolean', 'default' => config('plexa.notifications.new_listing_to_students')],
            'notifications.expiry_reminder_days' => ['label' => 'Days before expiry to send student reminders', 'type' => 'integer', 'default' => config('plexa.notifications.expiry_reminder_days')],
        ];
    }

    public function index(): View
    {
        $definitions = $this->definitions();
        $settings = [];
        foreach ($definitions as $key => $definition) {
            $settings[$key] = Settings::get($key, $definition['default']);
        }

        $templates = NotificationTemplate::orderBy('key')->get();

        return view('admin.settings.index', compact('definitions', 'settings', 'templates'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'settings' => ['nullable', 'array'],
            'templates' => ['nullable', 'array'],
            'templates.*.title' => ['required', 'string', 'max:160'],
            'templates.*.body' => ['required', 'string', 'max:1000'],
            'templates.*.is_active' => ['nullable', 'boolean'],
        ]);

        foreach ($this->definitions() as $key => $definition) {
            $submitted = $data['settings'][$key] ?? null;
            if ($submitted === null) {
                continue;
            }

            Settings::set($key, $definition['type'] === 'boolean' ? filter_var($submitted, FILTER_VALIDATE_BOOLEAN) : (int) $submitted);
        }

        foreach ($data['templates'] ?? [] as $key => $template) {
            NotificationTemplate::updateOrCreate(['key' => $key], [
                'title' => $template['title'],
                'body' => $template['body'],
                'is_active' => (bool) ($template['is_active'] ?? false),
            ]);
        }

        return back()->with('status', 'Platform settings and notification templates saved.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteContent;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Admin editor for the United Travels website content.
 * The schema lives in config/united_admin.php; defaults in config/united.php.
 */
class SiteContentController extends Controller
{
    private const IMAGE_RULE = 'image|mimes:jpg,jpeg,png,webp|max:4096';

    public function index()
    {
        $groups = config('united_admin.groups');
        $sections = config('united_admin.sections');
        $edited = SiteContent::pluck('updated_at', 'key');

        return view(adminTheme().'content.index', compact('groups', 'sections', 'edited'));
    }

    public function edit(string $key)
    {
        $section = $this->section($key);
        $edited = SiteContent::where('key', $key)->first()?->updated_at;

        if ($section['type'] === 'single') {
            $values = [];
            foreach ($section['fields'] as $field => $def) {
                $values[$field] = config($def['target'] ?? "united.$key.$field");
            }

            return view(adminTheme().'content.edit', compact('key', 'section', 'values', 'edited'));
        }

        $rows = $this->rowsFromConfig($key, $section);

        return view(adminTheme().'content.edit', compact('key', 'section', 'rows', 'edited'));
    }

    public function update(Request $r, string $key)
    {
        $section = $this->section($key);
        $errors = [];

        if ($section['type'] === 'single') {
            $value = $this->cleanRow($r->input('fields', []), $r->file('files', []), $section['fields'], 'Field', $errors);
        } else {
            $value = [];
            $slugs = [];
            $files = $r->file('rows', []);
            $position = 0;
            foreach ($r->input('rows', []) as $index => $input) {
                $position++;
                if ($this->isEmptyRow($input, $files[$index] ?? [], $section['fields'])) {
                    continue;
                }
                $row = $this->cleanRow($input, $files[$index] ?? [], $section['fields'], "Item $position", $errors);

                if (!empty($section['keyed'])) {
                    $slug = Str::slug($row['slug'] ?? '');
                    if ($slug === '') {
                        $errors[] = "Item $position: URL slug is required.";
                        continue;
                    }
                    if (isset($slugs[$slug])) {
                        $errors[] = "Item $position: URL slug \"$slug\" is already used by another item.";
                        continue;
                    }
                    $slugs[$slug] = true;
                    unset($row['slug']);
                    $value[$slug] = $row;
                } elseif (!empty($section['flat'])) {
                    $value[] = $row[$section['flat']];
                } else {
                    $value[] = $row;
                }
            }
            if (!$value) {
                $errors[] = 'Add at least one item.';
            }
        }

        if ($errors) {
            return back()->withInput()->with('content_errors', $errors);
        }

        SiteContent::updateOrCreate(['key' => $key], ['value' => $value]);

        return redirect()->route('admin.contentEdit', $key)->with('success', $section['title'].' saved. The website is updated');
    }

    public function reset(string $key)
    {
        $section = $this->section($key);
        SiteContent::where('key', $key)->first()?->delete(); // model delete clears the content cache

        return redirect()->route('admin.contentEdit', $key)->with('success', $section['title'].' restored to the default content');
    }

    private function section(string $key): array
    {
        $section = config('united_admin.sections.'.$key);
        abort_unless($section, 404);

        return $section;
    }

    /** Converts the current (default or saved) config value into editor rows. */
    private function rowsFromConfig(string $key, array $section): array
    {
        $rows = [];
        foreach (config("united.$key", []) as $slug => $item) {
            if (!empty($section['flat'])) {
                $rows[] = [$section['flat'] => $item];
            } elseif (!empty($section['keyed'])) {
                $rows[] = ['slug' => $slug] + $item;
            } else {
                $rows[] = $item;
            }
        }

        return $rows;
    }

    private function isEmptyRow(array $input, array $files, array $fields): bool
    {
        foreach ($fields as $field => $def) {
            if (trim((string) ($input[$field] ?? '')) !== '' || !empty($files[$field])) {
                return false;
            }
        }

        return true;
    }

    /** Validates and normalises one row (or the single-section form). */
    private function cleanRow(array $input, array $files, array $fields, string $label, array &$errors): array
    {
        $row = [];
        foreach ($fields as $field => $def) {
            $raw = $input[$field] ?? null;

            switch ($def['type']) {
                case 'image':
                    $value = $raw ? (string) $raw : null; // existing path from the hidden input
                    $file = $files[$field] ?? null;
                    if ($file instanceof UploadedFile) {
                        $check = validator(['f' => $file], ['f' => self::IMAGE_RULE]);
                        if ($check->fails()) {
                            $errors[] = "$label – {$def['label']}: ".$check->errors()->first('f');
                            break;
                        }
                        $value = $this->storeImage($file);
                    }
                    break;

                case 'lines':
                    $value = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $raw)), 'strlen'));
                    break;

                case 'select':
                    $value = trim((string) $raw);
                    $options = array_keys(config('united.'.$def['options'], []));
                    if ($value !== '' && !in_array($value, $options, true)) {
                        $errors[] = "$label – {$def['label']}: choose a valid option.";
                    }
                    break;

                case 'icon':
                    $value = preg_replace('/[^a-z0-9\- ]/', '', strtolower(trim((string) $raw)));
                    $value = trim(preg_replace('/\b(fas|far|fab|fa)\b/', '', $value)); // keep only the icon name
                    break;

                default:
                    $value = trim((string) $raw);
            }

            $isEmpty = $value === null || $value === '' || $value === [];
            if (!empty($def['required']) && $isEmpty) {
                $errors[] = "$label – {$def['label']} is required.";
            }
            // Keep empty optional fields as '' / [] so views can rely on every key existing.
            $row[$field] = $isEmpty ? ($def['type'] === 'lines' ? [] : '') : $value;
        }

        return $row;
    }

    private function storeImage(UploadedFile $file): string
    {
        $dir = 'medies/united';
        $name = date('Ymd').'-'.Str::random(10).'.'.($file->guessExtension() ?: 'jpg');
        $file->move(public_path($dir), $name);

        return $dir.'/'.$name;
    }
}

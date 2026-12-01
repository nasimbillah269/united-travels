<?php

/*
|--------------------------------------------------------------------------
| Admin editor schema for the United Travels website content
|--------------------------------------------------------------------------
| Each section maps to a key of config/united.php. Admin edits are stored in
| the `site_contents` table and override the config defaults at runtime
| (see AppServiceProvider). "Reset to default" deletes the stored override.
|
| type:   single  — one form (values go to united.{section}.{field}, or `target`)
|         list    — repeatable rows
| keyed:  list rows are keyed by their `slug` field (used in URLs)
| flat:   list of plain strings taken from this field
| Field types: text, textarea, lines (one item per line), image, icon, select
*/

return [

    'groups' => [
        'General'       => ['brand', 'contact', 'seo', 'home', 'legal'],
        'Work Permit'   => ['regions', 'destinations', 'categories', 'process', 'career_benefits'],
        'Travel & Visa' => ['services', 'visas'],
        'Company'       => ['mission', 'core_values', 'why_choose', 'faqs'],
    ],

    'sections' => [

        'brand' => [
            'title' => 'Brand & Logo', 'icon' => 'fa-copyright', 'type' => 'single',
            'help' => 'Logo, tagline and slogan used in the header, footer and browser tab.',
            'fields' => [
                'name'        => ['label' => 'Company name', 'type' => 'text', 'required' => true],
                'logo'        => ['label' => 'Logo (square, at least 300×300)', 'type' => 'image', 'required' => true],
                'tagline'     => ['label' => 'Tagline', 'type' => 'text'],
                'slogan'      => ['label' => 'Website slogan', 'type' => 'text'],
                'subtitle'    => ['label' => 'Subtitle', 'type' => 'text'],
                'positioning' => ['label' => 'Brand positioning line', 'type' => 'text'],
            ],
        ],

        'contact' => [
            'title' => 'Contact Information', 'icon' => 'fa-address-card', 'type' => 'single',
            'help' => 'Shown in the top bar, footer, contact page and WhatsApp button.',
            'fields' => [
                'address'  => ['label' => 'Office address', 'type' => 'textarea', 'required' => true],
                'hotline'  => ['label' => 'Hotline', 'type' => 'text', 'required' => true],
                'mobiles'  => ['label' => 'Mobile numbers (one per line)', 'type' => 'lines'],
                'whatsapp' => ['label' => 'WhatsApp number (digits with country code, e.g. 8801712888590)', 'type' => 'text'],
                'email'    => ['label' => 'Email', 'type' => 'text', 'required' => true],
                'website'  => ['label' => 'Website (without https://)', 'type' => 'text'],
                'map'      => ['label' => 'Google Map search text (address or place name)', 'type' => 'text'],
            ],
        ],

        'seo' => [
            'title' => 'SEO (Search Engines)', 'icon' => 'fa-search', 'type' => 'single',
            'help' => 'Default title and description used by Google and social media previews.',
            'fields' => [
                'title'       => ['label' => 'Website title', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'Meta description (about 155 characters)', 'type' => 'textarea', 'required' => true],
                'keywords'    => ['label' => 'Keywords (comma separated)', 'type' => 'textarea'],
            ],
        ],

        'home' => [
            'title' => 'Homepage Hero', 'icon' => 'fa-home', 'type' => 'single',
            'help' => 'The large banner at the top of the homepage.',
            'fields' => [
                'hero_eyebrow'   => ['label' => 'Small heading', 'type' => 'text'],
                'hero_title'     => ['label' => 'Main heading', 'type' => 'text', 'required' => true],
                'hero_highlight' => ['label' => 'Highlighted part of the heading (colored)', 'type' => 'text'],
                'hero_text'      => ['label' => 'Intro text', 'type' => 'textarea'],
                'slide_1'        => ['label' => 'Background slide 1 (1920×900)', 'type' => 'image'],
                'slide_2'        => ['label' => 'Background slide 2', 'type' => 'image'],
                'slide_3'        => ['label' => 'Background slide 3', 'type' => 'image'],
            ],
        ],

        'legal' => [
            'title' => 'Legal Disclaimer', 'icon' => 'fa-balance-scale', 'type' => 'single',
            'help' => 'Shown in the footer, FAQ and Legal Disclaimer page.',
            'fields' => [
                'disclaimer' => ['label' => 'Disclaimer text', 'type' => 'textarea', 'required' => true, 'target' => 'united.disclaimer'],
            ],
        ],

        'regions' => [
            'title' => 'Regions', 'icon' => 'fa-globe', 'type' => 'list', 'keyed' => true,
            'help' => 'Destination groups used for the filter tabs and region pages.',
            'fields' => [
                'slug'  => ['label' => 'URL slug', 'type' => 'text', 'required' => true],
                'name'  => ['label' => 'Name', 'type' => 'text', 'required' => true],
                'intro' => ['label' => 'Intro text', 'type' => 'textarea'],
            ],
        ],

        'destinations' => [
            'title' => 'Work Permit Destinations', 'icon' => 'fa-map-marked-alt', 'type' => 'list', 'keyed' => true,
            'help' => 'Each destination gets its own page at /work-permit/{slug}.',
            'fields' => [
                'slug'     => ['label' => 'URL slug', 'type' => 'text', 'required' => true],
                'name'     => ['label' => 'Country name', 'type' => 'text', 'required' => true],
                'flag'     => ['label' => 'Flag code (2 letters, e.g. pl, pt, ae)', 'type' => 'text', 'required' => true],
                'region'   => ['label' => 'Region', 'type' => 'select', 'options' => 'regions', 'required' => true],
                'headline' => ['label' => 'Card headline', 'type' => 'text', 'required' => true],
                'intro'    => ['label' => 'Short intro', 'type' => 'text', 'required' => true],
                'tagline'  => ['label' => 'Page tagline (optional)', 'type' => 'text'],
                'overview' => ['label' => 'Country overview (optional)', 'type' => 'textarea'],
                'sectors'  => ['label' => 'Potential sectors (one per line, optional)', 'type' => 'lines'],
            ],
        ],

        'categories' => [
            'title' => 'Employment Categories', 'icon' => 'fa-th-large', 'type' => 'list',
            'fields' => [
                'icon' => ['label' => 'Icon', 'type' => 'icon', 'required' => true],
                'name' => ['label' => 'Category name', 'type' => 'text', 'required' => true],
            ],
        ],

        'process' => [
            'title' => 'Work Permit Process Steps', 'icon' => 'fa-tasks', 'type' => 'list',
            'fields' => [
                'title' => ['label' => 'Step title', 'type' => 'text', 'required' => true],
                'text'  => ['label' => 'Description', 'type' => 'text', 'required' => true],
            ],
        ],

        'career_benefits' => [
            'title' => 'Why an International Career', 'icon' => 'fa-chart-line', 'type' => 'list',
            'fields' => [
                'icon' => ['label' => 'Icon', 'type' => 'icon', 'required' => true],
                'text' => ['label' => 'Benefit', 'type' => 'text', 'required' => true],
            ],
        ],

        'services' => [
            'title' => 'Travel & Visa Services', 'icon' => 'fa-concierge-bell', 'type' => 'list',
            'help' => 'The photo cards on the homepage and Visa Services page.',
            'fields' => [
                'image' => ['label' => 'Photo (900×640)', 'type' => 'image', 'required' => true],
                'icon'  => ['label' => 'Icon', 'type' => 'icon', 'required' => true],
                'title' => ['label' => 'Title', 'type' => 'text', 'required' => true],
                'text'  => ['label' => 'Description', 'type' => 'textarea', 'required' => true],
                'url'   => ['label' => 'Link (e.g. visa-services/tourist-visa, hajj-umrah)', 'type' => 'text', 'required' => true],
            ],
        ],

        'visas' => [
            'title' => 'Visa Types', 'icon' => 'fa-passport', 'type' => 'list', 'keyed' => true,
            'help' => 'Each visa type gets its own page at /visa-services/{slug}.',
            'fields' => [
                'slug'  => ['label' => 'URL slug', 'type' => 'text', 'required' => true],
                'name'  => ['label' => 'Visa name', 'type' => 'text', 'required' => true],
                'image' => ['label' => 'Photo (900×640)', 'type' => 'image', 'required' => true],
                'icon'  => ['label' => 'Icon', 'type' => 'icon', 'required' => true],
                'intro' => ['label' => 'Intro', 'type' => 'textarea', 'required' => true],
                'items' => ['label' => 'Requirements reviewed (one per line)', 'type' => 'lines'],
            ],
        ],

        'mission' => [
            'title' => 'Mission, Vision & Philosophy', 'icon' => 'fa-bullseye', 'type' => 'list',
            'fields' => [
                'key'   => ['label' => 'Anchor id (e.g. mission)', 'type' => 'text', 'required' => true],
                'icon'  => ['label' => 'Icon', 'type' => 'icon', 'required' => true],
                'title' => ['label' => 'Title', 'type' => 'text', 'required' => true],
                'text'  => ['label' => 'Text', 'type' => 'textarea', 'required' => true],
            ],
        ],

        'core_values' => [
            'title' => 'Core Values', 'icon' => 'fa-gem', 'type' => 'list', 'flat' => 'name',
            'fields' => [
                'name' => ['label' => 'Value', 'type' => 'text', 'required' => true],
            ],
        ],

        'why_choose' => [
            'title' => 'Why Choose United Travels', 'icon' => 'fa-award', 'type' => 'list',
            'fields' => [
                'icon'  => ['label' => 'Icon', 'type' => 'icon', 'required' => true],
                'title' => ['label' => 'Title', 'type' => 'text', 'required' => true],
                'text'  => ['label' => 'Text', 'type' => 'text', 'required' => true],
            ],
        ],

        'faqs' => [
            'title' => 'FAQs', 'icon' => 'fa-question-circle', 'type' => 'list',
            'fields' => [
                'q' => ['label' => 'Question', 'type' => 'text', 'required' => true],
                'a' => ['label' => 'Answer', 'type' => 'textarea', 'required' => true],
            ],
        ],
    ],
];

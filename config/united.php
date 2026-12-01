<?php

/*
|--------------------------------------------------------------------------
| United Travels — website content
|--------------------------------------------------------------------------
| All public copy for the United Travels site, taken from the
| "Website Content & Development Blueprint". Views read from here, so
| text can be updated in one place.
*/

return [

    'brand' => [
        'name'      => 'United Travels',
        'tagline'   => 'Explore • Discover • Together',
        'slogan'    => 'Empowering Ambitions. Connecting Destinations. Inspiring Futures.',
        'subtitle'  => 'International Career, Global Mobility & Premium Travel Solutions',
        'logo'      => 'reline/assets/images/united/logo.jpg',
        'positioning' => 'Dream Beyond Borders. Build Beyond Boundaries. Live Beyond Expectations.',
    ],

    'seo' => [
        'title'       => 'United Travels | International Work Permit, Employment Visa & Global Travel Solutions',
        'description' => 'Discover international career possibilities with United Travels. Professional work permit and employment visa assistance, global visa consultancy, international air ticketing, Umrah services and premium travel solutions in Bangladesh.',
        'keywords'    => 'International Work Permit Visa Bangladesh, Europe Work Permit Assistance, Poland Work Permit Visa, Portugal Work Permit Assistance, Overseas Employment Visa Consultancy, Global Career Consultancy, Travel Agency in Dhaka, International Air Ticketing, Umrah Visa Bangladesh',
    ],

    'home' => [
        'hero_eyebrow'   => 'Your Gateway to Global Opportunities',
        'hero_title'     => "Don't Just Dream of a Better Future.",
        'hero_highlight' => 'Go Beyond Borders.',
        'hero_text'      => 'Unlock international career possibilities, discover extraordinary destinations and take the next step towards a globally connected future with United Travels.',
        'slide_1'        => 'reline/assets/images/backgrounds/hero-slider-bg-3-1.jpg',
        'slide_2'        => 'reline/assets/images/backgrounds/hero-slider-bg-3-3.jpg',
        'slide_3'        => 'reline/assets/images/backgrounds/hero-slider-bg-3-2.jpg',
    ],

    'contact' => [
        'address'  => 'KA-56/3, Morol Mansion (2nd Floor), Kuril Chowrastha, Near Jamuna Future Park, Progati Sarani Road, Vatara, Dhaka-1229, Bangladesh.',
        'hotline'  => '+880 9644 553764',
        'mobiles'  => ['+880 1712 888590', '+880 1715 509899'],
        'whatsapp' => '8801712888590',
        'email'    => 'info@unitedgroupbd.com',
        'website'  => 'www.unitedgroupbd.com',
        'map'      => 'Morol Mansion, Kuril Chowrastha, Progati Sarani, Dhaka 1229',
    ],

    'social' => [
        'facebook'  => '#',
        'instagram' => '#',
        'youtube'   => '#',
        'linkedin'  => '#',
    ],

    /* ------------------------------------------------------------------
     | Work permit destinations
     * ----------------------------------------------------------------*/
    'regions' => [
        'europe'      => ['name' => 'Europe',                'intro' => 'Explore country-specific employment pathways in Europe.'],
        'asia'        => ['name' => 'Asia & Indian Ocean',   'intro' => 'Discover potential employment pathways across Asia and the Indian Ocean islands.'],
        'middle-east' => ['name' => 'Middle East',           'intro' => 'Explore verified opportunities in Middle Eastern destinations.'],
    ],

    'destinations' => [
        'poland' => [
            'name' => 'Poland', 'flag' => 'pl', 'region' => 'europe',
            'headline' => 'Your Gateway to European Career Opportunities.',
            'intro' => 'Explore your European career ambitions.',
            'tagline' => 'Where Ambition Meets Opportunity.',
            'overview' => 'Take the next step towards an internationally inspired career in Poland. With diverse industries, established infrastructure and a dynamic professional environment, Poland offers potential career pathways for eligible international workers.',
            'sectors' => ['Construction', 'Manufacturing', 'Warehouse', 'Logistics', 'Hospitality', 'Restaurants', 'Retail', 'Agriculture', 'General Labor'],
        ],
        'portugal' => [
            'name' => 'Portugal', 'flag' => 'pt', 'region' => 'europe',
            'headline' => 'Discover New Horizons in Southern Europe.',
            'intro' => 'Discover professional possibilities in Southern Europe.',
        ],
        'bulgaria' => [
            'name' => 'Bulgaria', 'flag' => 'bg', 'region' => 'europe',
            'headline' => 'Explore New Professional Possibilities.',
            'intro' => 'Explore new professional horizons.',
        ],
        'belarus' => [
            'name' => 'Belarus', 'flag' => 'by', 'region' => 'europe',
            'headline' => 'Broaden Your International Career Experience.',
            'intro' => 'Broaden your international experience.',
        ],
        'russia' => [
            'name' => 'Russia', 'flag' => 'ru', 'region' => 'europe',
            'headline' => 'Discover Diverse Professional Environments.',
            'intro' => 'Explore diverse professional environments.',
        ],
        'moldova' => [
            'name' => 'Moldova', 'flag' => 'md', 'region' => 'europe',
            'headline' => 'Take a Step Towards an International Future.',
            'intro' => 'Prepare for your next career chapter.',
        ],
        'kosovo' => [
            'name' => 'Kosovo', 'flag' => 'xk', 'region' => 'europe',
            'headline' => 'Explore Emerging Career Possibilities.',
            'intro' => 'Explore potential international pathways.',
        ],
        'romania' => [
            'name' => 'Romania', 'flag' => 'ro', 'region' => 'europe',
            'headline' => 'Expand Your Skills. Explore New Opportunities.',
            'intro' => 'Expand your professional experience.',
        ],
        'croatia' => [
            'name' => 'Croatia', 'flag' => 'hr', 'region' => 'europe',
            'headline' => 'Discover Your Next Professional Destination.',
            'intro' => 'Explore your next European destination.',
        ],
        'maldives' => [
            'name' => 'Maldives', 'flag' => 'mv', 'region' => 'asia',
            'headline' => 'Where Professional Ambition Meets Island Life.',
            'intro' => 'Explore hospitality and other potential career pathways.',
        ],
        'seychelles' => [
            'name' => 'Seychelles', 'flag' => 'sc', 'region' => 'asia',
            'headline' => 'Discover Career Possibilities in Paradise.',
            'intro' => 'Discover potential island employment pathways.',
        ],
        'united-arab-emirates' => [
            'name' => 'United Arab Emirates', 'flag' => 'ae', 'region' => 'middle-east',
            'headline' => 'Connect Your Ambition with Global Possibilities.',
            'intro' => 'Connect your ambitions with global possibilities.',
        ],
    ],

    'default_sectors' => ['Hospitality', 'Construction', 'Manufacturing', 'Logistics', 'Retail'],

    'country_assistance' => [
        'Candidate profile assessment',
        'Eligibility consultation',
        'Employment documentation guidance',
        'Work permit application assistance',
        'Employment visa documentation',
        'Application progress communication',
        'Pre-departure travel guidance',
    ],

    'country_structure' => [
        ['icon' => 'fa-globe-europe',      'title' => 'Country Overview',     'text' => 'Destination information'],
        ['icon' => 'fa-briefcase',         'title' => 'Available Positions',  'text' => 'Verified employment opportunities'],
        ['icon' => 'fa-hand-holding-usd',       'title' => 'Salary Information',   'text' => 'Verified employer-specific salary'],
        ['icon' => 'fa-clock',             'title' => 'Working Hours',        'text' => 'Employment contract details'],
        ['icon' => 'fa-bed',     'title' => 'Accommodation',        'text' => 'Employer-specific arrangements'],
        ['icon' => 'fa-user-check',        'title' => 'Eligibility',          'text' => 'Candidate requirements'],
        ['icon' => 'fa-file-alt',        'title' => 'Required Documents',   'text' => 'Updated document checklist'],
        ['icon' => 'fa-hourglass-half',    'title' => 'Processing Duration',  'text' => 'Estimated application timeline'],
        ['icon' => 'fa-receipt',           'title' => 'Service Charges',      'text' => 'Transparent cost breakdown'],
        ['icon' => 'fa-tasks',        'title' => 'Application Process',  'text' => 'Step-by-step procedure'],
    ],

    'country_sections' => [
        ['title' => 'Employment sectors', 'text' => 'Show only verified employer vacancies; potential categories include hospitality, construction, manufacturing, logistics and retail where applicable.'],
        ['title' => 'Eligibility',        'text' => 'Review candidate profile against actual employer and immigration requirements.'],
        ['title' => 'Documents',          'text' => 'Provide a destination-specific checklist after consultation.'],
        ['title' => 'Contract and fees',  'text' => 'Disclose verified salary, hours, accommodation, fees and refund terms before commitment.'],
        ['title' => 'Processing',         'text' => 'Explain work authorization and visa steps; timelines and approval are not guaranteed.'],
    ],

    /* ------------------------------------------------------------------
     | Careers
     * ----------------------------------------------------------------*/
    'categories' => [
        ['icon' => 'fa-hard-hat',      'name' => 'Construction & Engineering'],
        ['icon' => 'fa-utensils',           'name' => 'Restaurant & Hospitality'],
        ['icon' => 'fa-industry',           'name' => 'Factory & Manufacturing'],
        ['icon' => 'fa-warehouse',          'name' => 'Warehouse & Logistics'],
        ['icon' => 'fa-shopping-cart',      'name' => 'Supermarket & Retail'],
        ['icon' => 'fa-tractor',          'name' => 'Agriculture & Farming'],
        ['icon' => 'fa-concierge-bell',     'name' => 'Hotel & Housekeeping'],
        ['icon' => 'fa-tools', 'name' => 'Skilled & Technical Workers'],
        ['icon' => 'fa-truck',              'name' => 'Driving & Transportation'],
        ['icon' => 'fa-box-open',           'name' => 'Packaging & Production'],
        ['icon' => 'fa-broom',              'name' => 'Cleaning & Maintenance'],
        ['icon' => 'fa-people-carry',   'name' => 'General Workers'],
    ],

    'career_benefits' => [
        ['icon' => 'fa-globe',             'text' => 'International professional experience'],
        ['icon' => 'fa-chart-line',        'text' => 'Potential for improved earning opportunities'],
        ['icon' => 'fa-graduation-cap',    'text' => 'Professional skills and career development'],
        ['icon' => 'fa-building',          'text' => 'Exposure to international working environments'],
        ['icon' => 'fa-seedling',          'text' => 'Personal growth and cultural experiences'],
        ['icon' => 'fa-network-wired',     'text' => 'Opportunities to build global professional networks'],
        ['icon' => 'fa-piggy-bank',        'text' => 'Potential for long-term financial development'],
        ['icon' => 'fa-home',       'text' => 'New possibilities for your family’s future'],
    ],

    'process' => [
        ['title' => 'Career Consultation',               'text' => 'Understand professional background, skills and aspirations.'],
        ['title' => 'Candidate Eligibility Assessment',  'text' => 'Review qualifications, experience and destination suitability.'],
        ['title' => 'Opportunity & Destination Selection', 'text' => 'Explore verified employment requirements.'],
        ['title' => 'Documentation & Verification',      'text' => 'Prepare and review supporting documents.'],
        ['title' => 'Work Permit Assistance',            'text' => 'Guide applicable work authorization procedures.'],
        ['title' => 'Employment Visa Application',       'text' => 'Assist with documentation and requirements.'],
        ['title' => 'Application Progress Updates',      'text' => 'Communicate available developments.'],
        ['title' => 'Pre-Departure & Travel Assistance', 'text' => 'Help approved applicants prepare.'],
    ],

    'job_fields' => [
        ['Job Title', 'Position name'],
        ['Destination', 'Country and city'],
        ['Employer', 'Verified employer information'],
        ['Salary', 'Contractual salary'],
        ['Working Hours', 'Contractual schedule'],
        ['Contract Duration', 'Employment agreement period'],
        ['Accommodation', 'Available facilities'],
        ['Experience', 'Required qualifications'],
        ['Application Deadline', 'Actual closing date'],
    ],

    /* ------------------------------------------------------------------
     | Travel & visa services
     * ----------------------------------------------------------------*/
    // Images: free-licence photos from Pexels (pexels.com/license), stored in reline/assets/images/united/services
    'services' => [
        ['icon' => 'fa-passport',        'image' => 'reline/assets/images/united/services/tourist.jpg', 'title' => 'Tourist & Visit Visa',               'url' => 'visa-services/tourist-visa', 'text' => 'Discover extraordinary destinations, experience fascinating cultures and create unforgettable memories with professional tourist visa assistance.'],
        ['icon' => 'fa-kaaba',           'image' => 'reline/assets/images/united/services/umrah.jpg', 'title' => 'Hajj & Umrah Services',              'url' => 'hajj-umrah',                 'text' => 'Embark on a sacred journey with thoughtful travel arrangements, professional assistance and a commitment to your comfort.'],
        ['icon' => 'fa-plane-departure', 'image' => 'reline/assets/images/united/services/air.jpg', 'title' => 'Domestic & International Air Ticketing', 'url' => 'air-ticketing',          'text' => 'Explore convenient flight options, flexible travel arrangements and personalized ticketing assistance.'],
        ['icon' => 'fa-briefcase',       'image' => 'reline/assets/images/united/services/business.jpg', 'title' => 'Business Visa',                      'url' => 'visa-services/business-visa','text' => 'Expand your professional network and discover international business possibilities with structured visa assistance.'],
        ['icon' => 'fa-user-graduate',   'image' => 'reline/assets/images/united/services/student.jpg', 'title' => 'Student Visa Assistance',            'url' => 'visa-services/student-visa', 'text' => 'Pursue academic excellence and international educational aspirations with personalized visa guidance.'],
        ['icon' => 'fa-umbrella-beach',  'image' => 'reline/assets/images/united/services/holiday.jpg', 'title' => 'Premium Holiday Packages',           'url' => 'holidays',                   'text' => 'Escape the ordinary and discover beautifully planned travel experiences across the world.'],
        ['icon' => 'fa-users',    'image' => 'reline/assets/images/united/services/family.jpg', 'title' => 'Family & Visit Visa',                'url' => 'visa-services/visit-visa',   'text' => 'Reconnect with loved ones and make meaningful international journeys with professional application assistance.'],
        ['icon' => 'fa-globe-americas',  'image' => 'reline/assets/images/united/services/consultancy.jpg', 'title' => 'Global Visa Consultancy',            'url' => 'visa-services',              'text' => 'Personalized guidance, structured documentation assistance and destination-specific travel information.'],
    ],

    'visas' => [
        'tourist-visa' => [
            'image' => 'reline/assets/images/united/services/tourist.jpg', 'name' => 'Tourist Visa', 'icon' => 'fa-mountain',
            'intro' => 'Discover extraordinary destinations with professional visitor visa assistance.',
            'items' => ['Travel purpose', 'Itinerary', 'Accommodation', 'Financial and supporting documents'],
        ],
        'visit-visa' => [
            'image' => 'reline/assets/images/united/services/family.jpg', 'name' => 'Visit Visa', 'icon' => 'fa-users',
            'intro' => 'Reconnect with loved ones through organized visitor visa preparation.',
            'items' => ['Invitation', 'Relationship evidence', 'Travel dates', 'Supporting documents'],
        ],
        'business-visa' => [
            'image' => 'reline/assets/images/united/services/business.jpg', 'name' => 'Business Visa', 'icon' => 'fa-briefcase',
            'intro' => 'Expand your professional horizons with business travel assistance.',
            'items' => ['Meeting purpose', 'Invitation', 'Corporate documents', 'Itinerary'],
        ],
        'student-visa' => [
            'image' => 'reline/assets/images/united/services/student.jpg', 'name' => 'Student Visa', 'icon' => 'fa-user-graduate',
            'intro' => 'Prepare for your international education journey.',
            'items' => ['Admission evidence', 'Financial documents', 'Application requirements'],
        ],
        'transit-visa' => [
            'image' => 'reline/assets/images/united/services/air.jpg', 'name' => 'Transit Visa', 'icon' => 'fa-route',
            'intro' => 'Plan your onward journey with guidance on transit requirements.',
            'items' => ['Flight itinerary', 'Destination entry documents', 'Transit rules'],
        ],
    ],

    /* ------------------------------------------------------------------
     | Company
     * ----------------------------------------------------------------*/
    'why_choose' => [
        ['icon' => 'fa-globe',            'title' => 'International Career Focus',     'text' => 'Dedicated attention to work permit and employment visa assistance.'],
        ['icon' => 'fa-balance-scale',   'title' => 'Professional Integrity',         'text' => 'Responsible and ethical service practices.'],
        ['icon' => 'fa-folder-open',      'title' => 'Structured Documentation',       'text' => 'Organized assistance with application requirements.'],
        ['icon' => 'fa-user-tie',         'title' => 'Personalized Consultancy',       'text' => 'Individual attention based on your goals.'],
        ['icon' => 'fa-file-invoice-dollar','title' => 'Transparent Cost Information', 'text' => 'Clear communication of service charges.'],
        ['icon' => 'fa-compass',          'title' => 'Application Guidance',           'text' => 'Support throughout relevant stages.'],
        ['icon' => 'fa-headset',          'title' => 'Dedicated Client Assistance',    'text' => 'Responsive communication.'],
        ['icon' => 'fa-plane',            'title' => 'Comprehensive Travel Solutions', 'text' => 'Visa, ticketing and travel services.'],
        ['icon' => 'fa-user-shield',      'title' => 'Client Confidentiality',         'text' => 'Responsible handling of personal information.'],
        ['icon' => 'fa-award',            'title' => 'Commitment to Excellence',       'text' => 'Continuous service improvement.'],
    ],

    'core_values' => ['Integrity', 'Transparency', 'Professionalism', 'Innovation', 'Accountability', 'Excellence', 'Customer Commitment'],

    'mission' => [
        ['key' => 'mission',    'icon' => 'fa-bullseye',     'title' => 'Our Mission',    'text' => 'To empower individuals and businesses to explore international career and travel possibilities through professional, transparent, personalized and responsible visa consultancy and global mobility assistance.'],
        ['key' => 'vision',     'icon' => 'fa-eye',          'title' => 'Our Vision',     'text' => 'To establish United Travels as a distinguished international travel and global mobility service provider, recognized for integrity, innovation, professionalism and exceptional customer-focused service.'],
        ['key' => 'commitment', 'icon' => 'fa-handshake',    'title' => 'Our Commitment', 'text' => 'To approach every client’s journey with responsibility, respect, transparency and genuine dedication.'],
        ['key' => 'philosophy', 'icon' => 'fa-lightbulb',    'title' => 'Our Philosophy', 'text' => 'Every ambition deserves attention. Every journey deserves preparation. Every client deserves professional service.'],
    ],

    'gallery_categories' => ['Verified Work Visa Success', 'Client Departure Gallery', 'Airport Moments', 'Video Testimonials', 'Customer Reviews', 'Corporate Activities', 'Social Responsibility'],

    'faqs' => [
        ['q' => 'What is a work permit visa?', 'a' => 'A work permit authorizes eligible foreign nationals to work under applicable conditions. An employment visa may also be required.'],
        ['q' => 'Which countries do you provide work permit assistance for?', 'a' => 'Availability depends on current regulations, verified employer requirements and authorized service arrangements.'],
        ['q' => 'Can I apply without professional experience?', 'a' => 'Eligibility depends on employer, occupation and destination requirements.'],
        ['q' => 'How long does work permit processing take?', 'a' => 'Times vary by country, employer, application category and authorities.'],
        ['q' => 'Is employment or visa approval guaranteed?', 'a' => 'No. Employment decisions depend on employers and visa approvals on relevant authorities.'],
        ['q' => 'Can I obtain permanent residency through a work visa?', 'a' => 'Residency pathways vary. A work visa does not automatically guarantee permanent residency.'],
        ['q' => 'How much does the process cost?', 'a' => 'Expenses depend on destination, category and agreed scope of services.'],
        ['q' => 'Can I track my application online?', 'a' => 'Yes. Every inquiry submitted on this website receives a reference number. Use it with your mobile number on the Track Application page to see the current status recorded by our team.'],
        ['q' => 'Do you provide pre-departure assistance?', 'a' => 'Guidance may be provided according to your service arrangement.'],
    ],

    'disclaimer' => 'United Travels provides professional travel consultancy and visa application assistance. Visa approvals, work permits, employment and immigration decisions are subject to relevant authorities and employers. No visa, employment, residency or immigration outcome is guaranteed. Service availability, timelines and charges may vary. Clients should review service agreements, payment terms and refund policies before proceeding.',

    /* ------------------------------------------------------------------
     | Inquiry form options
     * ----------------------------------------------------------------*/
    'inquiry_types' => [
        'consultation' => 'Consultation Request',
        'assessment'   => 'Career Assessment',
        'apply'        => 'Online Application',
        'visa'         => 'Visa Assistance',
        'ticket'       => 'Air Ticket Quote',
        'umrah'        => 'Hajj & Umrah Inquiry',
        'holiday'      => 'Holiday Package Quote',
        'contact'      => 'Contact Message',
    ],

    'inquiry_statuses' => [
        'new'        => 'Received',
        'reviewing'  => 'Under Review',
        'contacted'  => 'Consultant Assigned',
        'processing' => 'In Progress',
        'completed'  => 'Completed',
        'closed'     => 'Closed',
    ],

    'service_options' => [
        'Work Permit & Employment Visa',
        'Tourist / Visit Visa',
        'Business Visa',
        'Student Visa',
        'Transit Visa',
        'Air Ticketing',
        'Hajj & Umrah',
        'Holiday Package',
        'Other',
    ],

    'qualifications' => ['Below SSC', 'SSC / Equivalent', 'HSC / Equivalent', 'Diploma / Vocational', 'Bachelor’s Degree', 'Master’s Degree or higher'],
    'experience'     => ['No experience', 'Less than 1 year', '1 – 2 years', '3 – 5 years', 'More than 5 years'],
];

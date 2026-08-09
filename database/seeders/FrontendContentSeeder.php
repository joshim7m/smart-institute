<?php

namespace Database\Seeders;

use App\Models\About;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\GalleryCategory;
use App\Models\HeroSlider;
use App\Models\Notice;
use App\Models\SocialLinkSetting;
use App\Models\WebCourse;
use Illuminate\Database\Seeder;

class FrontendContentSeeder extends Seeder
{
    public function run(): void
    {
        HeroSlider::updateOrCreate(['title' => 'Build Your Future With Us'], [
            'subtitle' => 'NSDA Approved Skills Training',
            'description' => 'Hands-on, industry-aligned training programs that prepare you for real jobs.',
            'image' => 'https://picsum.photos/seed/slider1/1600/800',
            'button_text' => 'Apply Now',
            'button_url' => route('front.forms.admission'),
            'sort_order' => 1,
            'is_active' => true,
        ]);

        HeroSlider::updateOrCreate(['title' => 'Learn From Expert Trainers'], [
            'subtitle' => 'Certified & Experienced',
            'description' => 'Our trainers bring years of industry experience into every classroom.',
            'image' => 'https://picsum.photos/seed/slider2/1600/800',
            'button_text' => 'Our Courses',
            'button_url' => route('courses'),
            'sort_order' => 2,
            'is_active' => true,
        ]);

        HeroSlider::updateOrCreate(['title' => 'Join Our Community'], [
            'subtitle' => 'Admissions Open',
            'description' => 'Limited seats available for the upcoming session. Apply today.',
            'image' => 'https://picsum.photos/seed/slider3/1600/800',
            'button_text' => 'Contact Us',
            'button_url' => route('contact'),
            'sort_order' => 3,
            'is_active' => true,
        ]);

        About::updateOrCreate(['title' => 'About Smart Institute'], [
            'description' => 'Smart Institute of Technology is an NSDA-accredited training provider committed to delivering market-driven skills development programs. Since 2018 we have trained hundreds of students across computer applications, electrical, mobile servicing, and more — connecting graduates with real employment opportunities.',
            'image' => 'https://picsum.photos/seed/about/1200/700',
        ]);

        $courses = [
    [
        'title' => 'Caregiving for Elderly Persons - Level 3',
        'slug' => 'caregiving-for-elderly-persons-level-3',
        'duration' => '3 months',
        'description' => 'Develop practical skills in elderly care, including personal care, daily living support, safety, mobility assistance, and basic healthcare practices.'
    ],
    [
        'title' => 'Caregiving for Infants, Toddlers & Children - Level 3',
        'slug' => 'caregiving-for-infants-toddlers-children-level-3',
        'duration' => '3 months',
        'description' => 'Learn essential childcare skills including infant and toddler care, child safety, hygiene, nutrition, daily activities, and basic health support.'
    ],
    [
        'title' => 'Caregiving for Persons with Special Needs - Level 2',
        'slug' => 'caregiving-for-persons-with-special-needs-level-2',
        'duration' => '3 months',
        'description' => 'Gain practical knowledge and skills to support persons with special needs in daily activities, personal care, communication, mobility, and safety.'
    ],
    [
        'title' => 'Dementia Caregiving - Level 3',
        'slug' => 'dementia-caregiving-level-3',
        'duration' => '3 months',
        'description' => 'Learn specialized caregiving techniques for persons living with dementia, including personal care, communication, safety, daily activities, and emotional support.'
    ],
    [
        'title' => 'Primary Healthcare Services - Level 2',
        'slug' => 'primary-healthcare-services-level-2',
        'duration' => '3 months',
        'description' => 'Develop essential skills in primary healthcare services, including basic health assessment, first aid, hygiene, patient support, and preventive healthcare practices.'
    ],
];

        foreach ($courses as $i => $course) {
            WebCourse::updateOrCreate(['slug' => $course['slug']], [
                ...$course,
                'image' => "https://picsum.photos/seed/course{$i}/800/500",
                'is_active' => true,
            ]);
        }

        $categories = ['Campus', 'Workshops', 'Graduation'];
        $categoryModels = [];
        foreach ($categories as $i => $category) {
            $categoryModels[] = GalleryCategory::updateOrCreate(['slug' => str($category)->slug()], ['name' => $category]);
        }

        foreach (range(1, 8) as $i) {
            Gallery::updateOrCreate(['title' => "Gallery image {$i}"], [
                'image' => "https://picsum.photos/seed/gallery{$i}/800/600",
                'description' => 'A snapshot from campus life.',
                'category_id' => $categoryModels[$i % count($categoryModels)]->id,
            ]);
        }

        $events = [
            ['title' => 'National Skills Development Workshop', 'slug' => 'national-skills-workshop', 'location' => 'Dhaka', 'description' => 'A two-day hands-on workshop for trainees with industry experts.'],
            ['title' => 'Job Placement Seminar', 'slug' => 'job-placement-seminar', 'location' => 'Smart Institute Campus', 'description' => 'Meet partner employers and learn how to ace your first job interview.'],
            ['title' => 'Annual Cultural Program', 'slug' => 'annual-cultural-program', 'location' => 'Auditorium', 'description' => 'Celebrate our community with performances from staff and trainees.'],
        ];

        foreach ($events as $i => $event) {
            Event::updateOrCreate(['slug' => $event['slug']], [
                ...$event,
                'date' => now()->addDays(rand(10, 60))->addHours(rand(0, 6))->toDateTimeString(),
                'image' => "https://picsum.photos/seed/event{$i}/800/500",
                'is_active' => true,
            ]);
        }

        $notices = [
            ['title' => 'Admission Notice — New Session', 'slug' => 'admission-notice-new-session', 'description' => 'Admissions are now open for the new session. Submit your application before the deadline.'],
            ['title' => 'Exam Schedule Published', 'slug' => 'exam-schedule-published', 'description' => 'Final examination schedule has been published. Please collect your admit card from the office.'],
            ['title' => 'Center Holiday Notice', 'slug' => 'center-holiday-notice', 'description' => 'The institute will remain closed on public holidays as per government declaration.'],
        ];

        foreach ($notices as $notice) {
            Notice::updateOrCreate(['slug' => $notice['slug']], [
                ...$notice,
                'published_date' => now()->subDays(rand(1, 20))->toDateString(),
                'is_active' => true,
            ]);
        }

        $socials = [
            ['platform' => 'Facebook', 'url' => 'https://facebook.com', 'icon' => 'facebook'],
            ['platform' => 'YouTube', 'url' => 'https://youtube.com', 'icon' => 'youtube'],
            ['platform' => 'LinkedIn', 'url' => 'https://linkedin.com', 'icon' => 'linkedin'],
            ['platform' => 'WhatsApp', 'url' => 'https://wa.me/8801700000000', 'icon' => 'whatsapp'],
        ];

        foreach ($socials as $social) {
            SocialLinkSetting::updateOrCreate(['platform' => $social['platform']], $social);
        }
    }
}

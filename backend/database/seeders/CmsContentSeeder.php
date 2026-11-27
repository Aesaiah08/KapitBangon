<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\GalleryItem;
use App\Models\News;
use App\Models\Page;
use App\Models\Program;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class CmsContentSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->where('email', 'admin@kapitbangon.org')->value('id');

        $this->seedSettings($adminId);
        $this->seedPages($adminId);
        $this->seedNews($adminId);
        $this->seedEvents($adminId);
        $this->seedPrograms($adminId);
        $this->seedGallery($adminId);
    }

    private function seedSettings(?int $adminId): void
    {
        $defaults = [
            ['key' => 'organization_name', 'value' => 'KapItBangon', 'type' => 'text', 'group' => 'general'],
            ['key' => 'tagline', 'value' => 'Hold on. Rise together.', 'type' => 'text', 'group' => 'general'],
            ['key' => 'logo', 'value' => null, 'type' => 'image', 'group' => 'general'],
            ['key' => 'contact_label', 'value' => 'SAY HELLO', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'contact_title', 'value' => "Let's talk.", 'type' => 'text', 'group' => 'contact'],
            ['key' => 'contact_accent', 'value' => 'Write to us.', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'contact_text', 'value' => 'Questions, ideas, or want to help the project? Send a message and it will land straight in our inbox.', 'type' => 'textarea', 'group' => 'contact'],
            ['key' => 'contact_email', 'value' => 'mariondatu81@gmail.com', 'type' => 'email', 'group' => 'contact'],
            ['key' => 'contact_phone', 'value' => '+63 917 555 0148', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'physical_address', 'value' => 'Quezon City, Metro Manila, Philippines', 'type' => 'text', 'group' => 'contact'],
            [
                'key' => 'social_links',
                'value' => json_encode([
                    'facebook' => 'https://facebook.com',
                    'instagram' => 'https://instagram.com',
                    'x' => '',
                    'youtube' => '',
                ]),
                'type' => 'json',
                'group' => 'social',
            ],
            ['key' => 'footer_text', 'value' => 'KapItBangon · A community-centered nonprofit initiative supporting Filipino communities.', 'type' => 'textarea', 'group' => 'footer'],
        ];

        foreach ($defaults as $row) {
            Setting::query()->updateOrCreate(
                ['key' => $row['key']],
                [
                    'value' => $row['value'],
                    'type' => $row['type'],
                    'group' => $row['group'],
                    'updated_by' => $adminId,
                ]
            );
        }
    }

    private function seedPages(?int $adminId): void
    {
        $pages = [
            [
                'title' => 'Our Mission & Bayanihan Charter',
                'slug' => 'our-mission',
                'description' => 'How KapItBangon mobilizes communities, volunteers, and local partners during disaster recovery.',
                'content' => '<h2>People First. Always.</h2><p>KapItBangon exists to ensure no Filipino community faces the aftermath of a calamity alone. Guided by the spirit of <strong>Bayanihan</strong>, we coordinate rapid relief drives, transparent community aid, and digital tools that connect neighbors in need with people ready to help.</p><h3>Core Pillars</h3><ul><li><strong>Rapid Community Mobilization:</strong> Partnering directly with barangay leaders to identify urgent needs.</li><li><strong>Transparent Stewardship:</strong> Tracking supplies, volunteer hours, and funds from donor to household.</li><li><strong>Long-Term Resilience:</strong> Supporting livelihoods, youth education kits, and preparedness workshops.</li></ul>',
                'status' => Page::STATUS_PUBLISHED,
                'published_at' => now()->subDays(12),
                'sort_order' => 1,
            ],
            [
                'title' => 'Volunteer & Partner Guide',
                'slug' => 'volunteer-guide',
                'description' => 'Everything you need to know before joining a KapItBangon relief drive or community workshop.',
                'content' => '<h2>Join Hands With Us</h2><p>Whether you can pack relief boxes on a weekend, lend technical skills, or organize a neighborhood collection point, there is a place for you at KapItBangon.</p><blockquote>No act of care is too small when a whole neighborhood moves together.</blockquote><p>Reach out through our contact form to be matched with an upcoming orientation session.</p>',
                'status' => Page::STATUS_PUBLISHED,
                'published_at' => now()->subDays(5),
                'sort_order' => 2,
            ],
        ];

        foreach ($pages as $page) {
            Page::query()->updateOrCreate(
                ['slug' => $page['slug']],
                array_merge($page, ['author_id' => $adminId])
            );
        }
    }

    private function seedNews(?int $adminId): void
    {
        $articles = [
            [
                'title' => 'KapItBangon Launches Barangay Relief Coordination Hub',
                'slug' => 'kapitbangon-launches-barangay-relief-hub',
                'description' => 'Our digital volunteer coordination initiative connects local responders with real-time supply requests across Metro Manila.',
                'content' => '<p>This month, KapItBangon rolled out a new barangay coordination initiative built in partnership with local youth councils and neighborhood volunteers.</p><p>Through regular check-ins with community leaders, teams can prioritize clean water, hygiene packs, and solar lamps within 24 hours of severe weather events.</p>',
                'status' => News::STATUS_PUBLISHED,
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => '250 School Readiness Kits Delivered to Coastal Families',
                'slug' => '250-school-readiness-kits-delivered',
                'description' => 'Thanks to community donors and student volunteers, 250 students received backpacks, notebooks, and rain gear ahead of classes.',
                'content' => '<p>Recovery does not end when floodwaters recede. With support from generous donors, our volunteers assembled and distributed 250 waterproof school kits to elementary students in typhoon-affected coastal barangays.</p><p>Each kit includes notebooks, writing tools, a sturdy backpack, and a reusable water bottle.</p>',
                'status' => News::STATUS_PUBLISHED,
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Q4 Community Resilience Report Draft',
                'slug' => 'q4-community-resilience-report-draft',
                'description' => 'Internal draft summarizing quarterly volunteer milestones and donor transparency metrics.',
                'content' => '<p>Draft report currently under review by the communications team prior to publication.</p>',
                'status' => News::STATUS_DRAFT,
                'published_at' => null,
            ],
        ];

        foreach ($articles as $article) {
            News::query()->updateOrCreate(
                ['slug' => $article['slug']],
                array_merge($article, ['author_id' => $adminId])
            );
        }
    }

    private function seedEvents(?int $adminId): void
    {
        $events = [
            [
                'title' => 'Bayanihan Relief Packing & Orientation Day',
                'slug' => 'bayanihan-relief-packing-orientation-day',
                'description' => 'Join our volunteer team to assemble 300 emergency hygiene and food packs while learning rapid response protocols.',
                'event_date' => now()->addDays(10)->setTime(9, 0),
                'end_date' => now()->addDays(10)->setTime(15, 0),
                'location' => 'KapItBangon Community Hub, Quezon City',
                'event_status' => Event::STATUS_UPCOMING,
                'is_published' => true,
            ],
            [
                'title' => 'Community Disaster Preparedness Workshop',
                'slug' => 'community-disaster-preparedness-workshop',
                'description' => 'Interactive barangay workshop covering household go-bags, emergency contacts, and neighborhood communication trees.',
                'event_date' => now()->addDays(24)->setTime(13, 30),
                'end_date' => now()->addDays(24)->setTime(17, 0),
                'location' => 'Barangay Hall Auditorium, Marikina City',
                'event_status' => Event::STATUS_UPCOMING,
                'is_published' => true,
            ],
            [
                'title' => 'Coastal School Kit Distribution Drive',
                'slug' => 'coastal-school-kit-distribution-drive',
                'description' => 'Completed distribution of 250 school readiness packs with local teachers and youth volunteers.',
                'event_date' => now()->subDays(14)->setTime(8, 30),
                'end_date' => now()->subDays(14)->setTime(14, 0),
                'location' => 'Navotas Coastal Community Center',
                'event_status' => Event::STATUS_COMPLETED,
                'is_published' => true,
            ],
        ];

        foreach ($events as $event) {
            Event::query()->updateOrCreate(
                ['slug' => $event['slug']],
                array_merge($event, ['author_id' => $adminId])
            );
        }
    }

    private function seedPrograms(?int $adminId): void
    {
        $programs = [
            [
                'title' => 'Agapay Emergency Relief',
                'slug' => 'agapay-emergency-relief',
                'description' => 'Rapid-response food, clean water, and hygiene kit mobilization within 48 hours of typhoons or flooding.',
                'objectives' => "Deploy pre-positioned family relief packs to partner barangays\nMaintain transparent supply tracking from warehouse to household\nCoordinate volunteer dispatch teams safely",
                'program_status' => Program::STATUS_ACTIVE,
                'is_published' => true,
            ],
            [
                'title' => 'Balik-Aral Youth Kits',
                'slug' => 'balik-aral-youth-kits',
                'description' => 'Providing school supplies, waterproof bags, and learning materials to students whose families are recovering from disasters.',
                'objectives' => "Equip 500 students per semester with essential learning kits\nPartner with public elementary teachers to identify urgent needs\nHost community reading and tutoring Saturdays",
                'program_status' => Program::STATUS_ACTIVE,
                'is_published' => true,
            ],
            [
                'title' => 'Bayanihan Digital Bridge',
                'slug' => 'bayanihan-digital-bridge',
                'description' => 'Open-source web tools and local communication networks that help barangays broadcast verified needs and shelter locations.',
                'objectives' => "Connect 25 barangay responders to one verified request board\nPublish open situational updates for donors and partners\nTrain student volunteers in civic technology",
                'program_status' => Program::STATUS_PLANNED,
                'is_published' => true,
            ],
        ];

        foreach ($programs as $program) {
            Program::query()->updateOrCreate(
                ['slug' => $program['slug']],
                array_merge($program, ['author_id' => $adminId])
            );
        }
    }

    private function seedGallery(?int $adminId): void
    {
        $samples = [
            [
                'file' => 'gallery/sample-relief-drive.svg',
                'title' => 'Weekend Relief Packing Drive',
                'description' => 'Volunteers sorting food and hygiene essentials for partner barangays.',
                'category' => 'Relief Operations',
                'bg' => '#FFE0D2',
                'accent' => '#E5483A',
                'label' => 'BAYANIHAN RELIEF',
            ],
            [
                'file' => 'gallery/sample-youth-kits.svg',
                'title' => 'Balik-Aral School Kit Distribution',
                'description' => 'Community volunteers handing out waterproof school kits to students.',
                'category' => 'Community',
                'bg' => '#FFF0C2',
                'accent' => '#14306A',
                'label' => 'YOUTH & EDUCATION',
            ],
            [
                'file' => 'gallery/sample-preparedness.svg',
                'title' => 'Barangay Preparedness Workshop',
                'description' => 'Neighbors mapping local emergency routes and household go-bags.',
                'category' => 'Volunteers',
                'bg' => '#E8EEFC',
                'accent' => '#14306A',
                'label' => 'PREPAREDNESS',
            ],
        ];

        foreach ($samples as $index => $item) {
            if (! Storage::disk('public')->exists($item['file'])) {
                $svg = $this->createSampleSvg($item['bg'], $item['accent'], $item['label'], $item['title']);
                Storage::disk('public')->put($item['file'], $svg);
            }

            GalleryItem::query()->updateOrCreate(
                ['image_path' => $item['file']],
                [
                    'uploaded_by' => $adminId,
                    'title' => $item['title'],
                    'description' => $item['description'],
                    'category' => $item['category'],
                    'sort_order' => $index + 1,
                    'is_published' => true,
                ]
            );
        }
    }

    private function createSampleSvg(string $bg, string $accent, string $kicker, string $title): string
    {
        $safeKicker = htmlspecialchars($kicker, ENT_QUOTES, 'UTF-8');
        $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 560" width="800" height="560">
  <rect width="800" height="560" fill="{$bg}"/>
  <circle cx="650" cy="120" r="90" fill="#FFBF2F" opacity="0.55"/>
  <circle cx="150" cy="440" r="130" fill="{$accent}" opacity="0.14"/>
  <path d="M120 420 C220 310, 360 310, 440 420 C510 330, 620 330, 700 420 L700 500 L120 500 Z" fill="{$accent}" opacity="0.2"/>
  <rect x="64" y="64" width="672" height="432" fill="none" stroke="{$accent}" stroke-width="3" opacity="0.35"/>
  <text x="96" y="210" font-family="sans-serif" font-size="18" font-weight="700" letter-spacing="3" fill="{$accent}">{$safeKicker}</text>
  <text x="96" y="272" font-family="Georgia, serif" font-size="34" font-weight="700" fill="#14306A">{$safeTitle}</text>
  <text x="96" y="324" font-family="sans-serif" font-size="18" fill="#5D6A8A">KapItBangon · Hold On. Rise Together.</text>
</svg>
SVG;
    }
}

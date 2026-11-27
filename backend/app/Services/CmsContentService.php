<?php

namespace App\Services;

use App\Models\Event;
use App\Models\GalleryItem;
use App\Models\News;
use App\Models\Page;
use App\Models\Program;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;

/**
 * Shared CMS persistence and aggregation logic reused by both API and Admin controllers.
 */
class CmsContentService
{
    public function __construct(
        private readonly MediaService $media,
        private readonly SlugService $slugs,
        private readonly HtmlSanitizer $sanitizer,
    ) {}

    public function dashboardSummary(): array
    {
        $recent = collect()
            ->merge(Page::query()->latest('updated_at')->limit(4)->get()->map(fn (Page $p) => [
                'type' => 'Page',
                'title' => $p->title,
                'status' => $p->status,
                'updated_at' => $p->updated_at,
                'url' => route('admin.pages.edit', $p),
            ]))
            ->merge(News::query()->latest('updated_at')->limit(4)->get()->map(fn (News $n) => [
                'type' => 'News',
                'title' => $n->title,
                'status' => $n->status,
                'updated_at' => $n->updated_at,
                'url' => route('admin.news.edit', $n),
            ]))
            ->merge(Event::query()->latest('updated_at')->limit(4)->get()->map(fn (Event $e) => [
                'type' => 'Event',
                'title' => $e->title,
                'status' => $e->is_published ? $e->event_status : 'draft',
                'updated_at' => $e->updated_at,
                'url' => route('admin.events.edit', $e),
            ]))
            ->merge(Program::query()->latest('updated_at')->limit(4)->get()->map(fn (Program $pr) => [
                'type' => 'Program',
                'title' => $pr->title,
                'status' => $pr->is_published ? $pr->program_status : 'draft',
                'updated_at' => $pr->updated_at,
                'url' => route('admin.programs.edit', $pr),
            ]))
            ->sortByDesc('updated_at')
            ->take(8)
            ->values();

        return [
            'counts' => [
                'published_pages' => Page::query()->where('status', Page::STATUS_PUBLISHED)->count(),
                'total_pages' => Page::query()->count(),
                'published_news' => News::query()->where('status', News::STATUS_PUBLISHED)->count(),
                'total_news' => News::query()->count(),
                'published_events' => Event::query()->where('is_published', true)->count(),
                'upcoming_events' => Event::query()->where('is_published', true)->where('event_status', Event::STATUS_UPCOMING)->count(),
                'total_events' => Event::query()->count(),
                'active_programs' => Program::query()->where('is_published', true)->where('program_status', Program::STATUS_ACTIVE)->count(),
                'total_programs' => Program::query()->count(),
                'gallery_items' => GalleryItem::query()->where('is_published', true)->count(),
                'total_users' => User::query()->count(),
            ],
            'recent_updates' => $recent,
        ];
    }

    private function guardPublishPermission(User $actor, bool $wantsPublished): void
    {
        if ($wantsPublished && ! $actor->hasPermission('content.publish')) {
            abort(403, 'You do not have permission to publish content.');
        }
    }

    public function savePage(?Page $page, array $data, ?UploadedFile $image, User $actor): Page
    {
        $this->guardPublishPermission($actor, ($data['status'] ?? 'draft') === Page::STATUS_PUBLISHED);
        $isNew = $page === null;
        $page ??= new Page(['author_id' => $actor->id]);

        $slugSource = ! empty($data['slug']) ? $data['slug'] : $data['title'];
        $page->title = $data['title'];
        $page->slug = $this->slugs->uniqueSlug(Page::class, $slugSource, $isNew ? null : $page->id);
        $page->description = $data['description'] ?? null;
        $page->content = $this->sanitizer->clean($data['content']);
        $page->status = $data['status'];
        $page->sort_order = (int) ($data['sort_order'] ?? 0);

        if ($page->status === Page::STATUS_PUBLISHED && ! $page->published_at) {
            $page->published_at = now();
        } elseif ($page->status === Page::STATUS_DRAFT) {
            $page->published_at = null;
        }

        if (! empty($data['remove_featured_image']) && $page->featured_image) {
            $this->media->deleteImage($page->featured_image);
            $page->featured_image = null;
        }
        $page->featured_image = $this->media->replaceImage($image, $page->featured_image, 'pages');
        $page->save();

        return $page->fresh('author');
    }

    public function deletePage(Page $page): void
    {
        $page->delete();
    }

    public function saveNews(?News $news, array $data, ?UploadedFile $image, User $actor): News
    {
        $this->guardPublishPermission($actor, ($data['status'] ?? 'draft') === News::STATUS_PUBLISHED);
        $isNew = $news === null;
        $news ??= new News(['author_id' => $actor->id]);

        $slugSource = ! empty($data['slug']) ? $data['slug'] : $data['title'];
        $news->title = $data['title'];
        $news->slug = $this->slugs->uniqueSlug(News::class, $slugSource, $isNew ? null : $news->id);
        $news->description = $data['description'] ?? null;
        $news->content = $this->sanitizer->clean($data['content']);
        $news->status = $data['status'];

        if (! empty($data['published_at'])) {
            $news->published_at = $data['published_at'];
        } elseif ($news->status === News::STATUS_PUBLISHED && ! $news->published_at) {
            $news->published_at = now();
        }

        if (! empty($data['remove_featured_image']) && $news->featured_image) {
            $this->media->deleteImage($news->featured_image);
            $news->featured_image = null;
        }
        $news->featured_image = $this->media->replaceImage($image, $news->featured_image, 'news');
        $news->save();

        return $news->fresh('author');
    }

    public function deleteNews(News $news): void
    {
        $news->delete();
    }

    public function saveEvent(?Event $event, array $data, ?UploadedFile $image, User $actor): Event
    {
        $this->guardPublishPermission($actor, (bool) ($data['is_published'] ?? false));
        $isNew = $event === null;
        $event ??= new Event(['author_id' => $actor->id]);

        $slugSource = ! empty($data['slug']) ? $data['slug'] : $data['title'];
        $event->title = $data['title'];
        $event->slug = $this->slugs->uniqueSlug(Event::class, $slugSource, $isNew ? null : $event->id);
        $event->description = $this->sanitizer->clean($data['description']);
        $event->event_date = $data['event_date'];
        $event->end_date = $data['end_date'] ?? null;
        $event->location = $data['location'];
        $event->event_status = $data['event_status'];
        $event->is_published = (bool) ($data['is_published'] ?? false);

        if (! empty($data['remove_cover_image']) && $event->cover_image) {
            $this->media->deleteImage($event->cover_image);
            $event->cover_image = null;
        }
        $event->cover_image = $this->media->replaceImage($image, $event->cover_image, 'events');
        $event->save();

        return $event->fresh('author');
    }

    public function deleteEvent(Event $event): void
    {
        $event->delete();
    }

    public function saveProgram(?Program $program, array $data, ?UploadedFile $image, User $actor): Program
    {
        $this->guardPublishPermission($actor, (bool) ($data['is_published'] ?? false));
        $isNew = $program === null;
        $program ??= new Program(['author_id' => $actor->id]);

        $slugSource = ! empty($data['slug']) ? $data['slug'] : $data['title'];
        $program->title = $data['title'];
        $program->slug = $this->slugs->uniqueSlug(Program::class, $slugSource, $isNew ? null : $program->id);
        $program->description = $this->sanitizer->clean($data['description']);
        $program->objectives = (string) $data['objectives'];
        $program->program_status = $data['program_status'];
        $program->is_published = (bool) ($data['is_published'] ?? false);

        if (! empty($data['remove_featured_image']) && $program->featured_image) {
            $this->media->deleteImage($program->featured_image);
            $program->featured_image = null;
        }
        $program->featured_image = $this->media->replaceImage($image, $program->featured_image, 'programs');
        $program->save();

        return $program->fresh('author');
    }

    public function deleteProgram(Program $program): void
    {
        $program->delete();
    }

    /**
     * @param  list<UploadedFile>  $files
     * @return list<GalleryItem>
     */
    public function storeGalleryItems(array $data, array $files, User $actor): array
    {
        $created = [];
        $baseOrder = (int) ($data['sort_order'] ?? 0);
        $isPublished = array_key_exists('is_published', $data) ? (bool) $data['is_published'] : true;

        foreach ($files as $index => $file) {
            $fallbackTitle = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) ?: 'Gallery Photo';
            $title = ! empty($data['title'])
                ? (count($files) > 1 ? "{$data['title']} (".($index + 1).')' : $data['title'])
                : ucwords(str_replace(['-', '_'], ' ', $fallbackTitle));

            $item = GalleryItem::query()->create([
                'uploaded_by' => $actor->id,
                'title' => mb_substr($title, 0, 200),
                'description' => $data['description'] ?? null,
                'category' => $data['category'],
                'image_path' => $this->media->storeImage($file, 'gallery'),
                'sort_order' => $baseOrder + $index,
                'is_published' => $isPublished,
            ]);

            $created[] = $item->fresh('uploader');
        }

        return $created;
    }

    public function updateGalleryItem(GalleryItem $item, array $data, ?UploadedFile $image): GalleryItem
    {
        $item->title = $data['title'];
        $item->description = $data['description'] ?? null;
        $item->category = $data['category'];
        $item->sort_order = (int) ($data['sort_order'] ?? 0);
        $item->is_published = (bool) ($data['is_published'] ?? false);
        $item->image_path = $this->media->replaceImage($image, $item->image_path, 'gallery');
        $item->save();

        return $item->fresh('uploader');
    }

    public function deleteGalleryItem(GalleryItem $item): void
    {
        $this->media->deleteImage($item->image_path);
        $item->delete();
    }

    public function updateSettings(array $data, ?UploadedFile $logoFile, User $actor): array
    {
        $fields = [
            'organization_name' => ['type' => 'text', 'group' => 'general'],
            'tagline' => ['type' => 'text', 'group' => 'general'],
            'contact_label' => ['type' => 'text', 'group' => 'contact'],
            'contact_title' => ['type' => 'text', 'group' => 'contact'],
            'contact_accent' => ['type' => 'text', 'group' => 'contact'],
            'contact_text' => ['type' => 'textarea', 'group' => 'contact'],
            'contact_email' => ['type' => 'email', 'group' => 'contact'],
            'contact_phone' => ['type' => 'text', 'group' => 'contact'],
            'physical_address' => ['type' => 'text', 'group' => 'contact'],
            'footer_text' => ['type' => 'textarea', 'group' => 'footer'],
        ];

        foreach ($fields as $key => $meta) {
            if (array_key_exists($key, $data)) {
                Setting::query()->updateOrCreate(
                    ['key' => $key],
                    [
                        'value' => $data[$key],
                        'type' => $meta['type'],
                        'group' => $meta['group'],
                        'updated_by' => $actor->id,
                    ]
                );
            }
        }

        if (array_key_exists('social_links', $data)) {
            $social = Arr::only($data['social_links'] ?? [], ['facebook', 'instagram', 'x', 'youtube']);
            Setting::query()->updateOrCreate(
                ['key' => 'social_links'],
                [
                    'value' => json_encode($social),
                    'type' => 'json',
                    'group' => 'social',
                    'updated_by' => $actor->id,
                ]
            );
        }

        $logoSetting = Setting::query()->firstOrNew(['key' => 'logo']);
        $logoSetting->type = 'image';
        $logoSetting->group = 'general';
        $logoSetting->updated_by = $actor->id;

        if (! empty($data['remove_logo']) && $logoSetting->value) {
            $this->media->deleteImage($logoSetting->value);
            $logoSetting->value = null;
        }
        if ($logoFile) {
            $logoSetting->value = $this->media->replaceImage($logoFile, $logoSetting->value, 'settings');
        }
        $logoSetting->save();

        return Setting::keyValueMap();
    }
}

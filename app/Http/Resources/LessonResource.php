<?php

namespace App\Http\Resources;

use App\Models\Lesson;
use App\Support\LessonHtmlSanitizer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Lesson
 */
class LessonResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => LessonHtmlSanitizer::clean($this->content),
            'video_url' => $this->safeVideoUrl(),
            'attachment' => $this->attachment,
            'attachment_url' => $this->attachmentUrl(),
            'duration_minutes' => $this->duration_minutes,
            'position' => $this->position,
        ];
    }

    protected function safeVideoUrl(): ?string
    {
        if (blank($this->video_url)) {
            return null;
        }

        $scheme = parse_url($this->video_url, PHP_URL_SCHEME);

        if (! is_string($scheme) || ! in_array(strtolower($scheme), ['http', 'https'], true)) {
            return null;
        }

        return $this->video_url;
    }

    protected function attachmentUrl(): ?string
    {
        if (blank($this->attachment)) {
            return null;
        }

        if (str_starts_with($this->attachment, 'http://') || str_starts_with($this->attachment, 'https://')) {
            return $this->attachment;
        }

        return route('lessons.attachment', [
            'course' => $this->course,
            'lesson' => $this->resource,
        ]);
    }
}

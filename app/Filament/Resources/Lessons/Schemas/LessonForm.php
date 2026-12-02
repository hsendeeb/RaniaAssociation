<?php

namespace App\Filament\Resources\Lessons\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LessonForm
{
    public static function configure(Schema $schema, bool $includeCourseField = true): Schema
    {
        return $schema
            ->components([
                Section::make('بيانات الدرس')
                    ->columns(2)
                    ->components([
                        ...($includeCourseField ? [static::courseField()] : []),
                        TextInput::make('title')
                            ->label('العنوان')
                            ->required()
                            ->maxLength(255),
                        RichEditor::make('content')
                            ->label('المحتوى')
                            ->columnSpanFull(),
                    ]),
                Section::make('الوسائط')
                    ->columns(2)
                    ->components([
                        TextInput::make('video_url')
                            ->label('رابط الفيديو')
                            ->url()
                            ->rule('url:http,https')
                            ->maxLength(255),
                        FileUpload::make('attachment')
                            ->label('المرفق')
                            ->disk('local')
                            ->visibility('private')
                            ->directory('lessons')
                            ->acceptedFileTypes([
                                'application/pdf',
                                'application/msword',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'application/vnd.ms-powerpoint',
                                'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                                'application/vnd.ms-excel',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'text/plain',
                                'application/zip',
                                'image/jpeg',
                                'image/png',
                                'image/webp',
                            ])
                            ->maxSize(20480),
                    ]),
                Section::make('الإعدادات')
                    ->columns(3)
                    ->components([
                        TextInput::make('duration_minutes')
                            ->label('المدة (دقائق)')
                            ->numeric()
                            ->minValue(0),
                        TextInput::make('position')
                            ->label('الترتيب')
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_published')
                            ->label('منشور')
                            ->default(true),
                    ]),
            ]);
    }

    protected static function courseField(): Select
    {
        return Select::make('course_id')
            ->label('الدورة')
            ->relationship('course', 'title', function ($query) {
                $user = auth()->user();

                if ($user && $user->is_teacher && ! $user->is_admin) {
                    $query->where('instructor_id', $user->instructor?->id);
                }

                return $query;
            })
            ->searchable()
            ->preload()
            ->required();
    }
}

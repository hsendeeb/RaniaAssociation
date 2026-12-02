<?php

namespace App\Filament\Pages;

use App\Enums\EnrollmentStatus;
use App\Enums\StudentStatus;
use App\Models\Course;
use App\Models\Student;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class MyStudents extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|UnitEnum|null $navigationGroup = 'إدارة المحتوى';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'طلابي';

    protected static ?string $title = 'طلابي';

    protected static ?string $slug = 'my-students';

    public static function canAccess(): bool
    {
        return auth()->user()?->is_teacher ?? false;
    }

    public function table(Table $table): Table
    {
        $instructorId = auth()->user()?->instructor?->id;

        $query = Student::query();

        if ($instructorId === null) {
            $query->whereRaw('1 = 0');
        } else {
            $query
                ->whereHas('enrollments', fn (Builder $query) => $query
                    ->where('status', '!=', EnrollmentStatus::Cancelled->value)
                    ->whereHas('course', fn (Builder $query) => $query
                        ->where('instructor_id', $instructorId)))
                ->with(['courses' => fn ($query) => $query
                    ->where('courses.instructor_id', $instructorId)
                    ->wherePivot('status', '!=', EnrollmentStatus::Cancelled->value)
                    ->orderBy('courses.title')]);
        }

        return $table
            ->query($query)
            ->columns([
                TextColumn::make('name')
                    ->label('الاسم')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('phone')
                    ->label('الهاتف')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('البريد الإلكتروني')
                    ->searchable(),
                TextColumn::make('enrolled_courses')
                    ->label('الدورات')
                    ->state(fn (Student $record): string => $record->courses->pluck('title')->join('، '))
                    ->wrap(),
                TextColumn::make('status')
                    ->label('الحالة')
                    ->badge(),
                TextColumn::make('created_at')
                    ->label('تاريخ الانضمام')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('name')
            ->filters([
                SelectFilter::make('status')
                    ->label('الحالة')
                    ->options(StudentStatus::class),
                SelectFilter::make('course_id')
                    ->label('الدورة')
                    ->options(fn (): array => $instructorId === null ? [] : Course::query()
                        ->where('instructor_id', $instructorId)
                        ->orderBy('title')
                        ->pluck('title', 'id')
                        ->all())
                    ->query(function (Builder $query, array $data): void {
                        if (blank($data['value'] ?? null)) {
                            return;
                        }

                        $query->whereHas('enrollments', fn (Builder $query) => $query
                            ->where('course_id', $data['value'])
                            ->where('status', '!=', EnrollmentStatus::Cancelled->value));
                    }),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                EmbeddedTable::make(),
            ]);
    }
}

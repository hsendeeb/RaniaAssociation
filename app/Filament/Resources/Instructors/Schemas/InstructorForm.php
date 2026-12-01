<?php

namespace App\Filament\Resources\Instructors\Schemas;

use App\Models\User;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InstructorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('البيانات الشخصية')
                    ->columns(2)
                    ->components([
                        TextInput::make('name')
                            ->label('الاسم')
                            ->required()
                            ->maxLength(255),
                        Select::make('user_id')
                            ->label('حساب المستخدم (مدرّب)')
                            ->relationship('user', 'name', fn ($query) => $query->where('is_teacher', true))
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label('الاسم')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('email')
                                    ->label('البريد الإلكتروني')
                                    ->email()
                                    ->required()
                                    ->unique(User::class, 'email')
                                    ->maxLength(255),
                                TextInput::make('password')
                                    ->label('كلمة المرور')
                                    ->password()
                                    ->required()
                                    ->minLength(8)
                                    ->maxLength(255),
                            ])
                            ->createOptionUsing(function (array $data): int {
                                $user = User::create([
                                    'name' => $data['name'],
                                    'email' => $data['email'],
                                    'password' => $data['password'],
                                    'is_teacher' => true,
                                    'email_verified_at' => now(),
                                ]);

                                return $user->id;
                            })
                            ->helperText('ربط هذا المدرّب بحساب مستخدم (معلّم). استخدم "إنشاء" لإضافة حساب جديد.'),
                        TextInput::make('specialization')
                            ->label('التخصص')
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('البريد الإلكتروني')
                            ->email()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->label('رقم الهاتف')
                            ->tel()
                            ->maxLength(50),
                        Textarea::make('bio')
                            ->label('نبذة تعريفية')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
                Section::make('الصورة والحالة')
                    ->columns(2)
                    ->components([
                        FileUpload::make('avatar')
                            ->label('الصورة الشخصية')
                            ->disk('public')
                            ->visibility('public')
                            ->image()
                            ->directory('instructors')
                            ->imageEditor(),
                        Toggle::make('is_active')
                            ->label('مفعّل')
                            ->default(true),
                    ]),
            ]);
    }
}

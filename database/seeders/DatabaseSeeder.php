<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Użytkownicy
        User::factory(800)->create();

        // Admin testowy (placeholdery)
        User::factory()->create([
            'first_name' => 'Admin',
            'last_name' => 'King',
            'email' => 'admin@admin.admin',
            'password' => Hash::make('qwerty123'),
        ]);

        // Dane „bazowe”
        $this->call(RolesSeeder::class);
        $this->call(SchoolsSeeder::class);

        // Struktura szkoły
        $this->call(ClassesSeeder::class);
        $this->call(SubjectsSeeder::class);
        $this->call(ClassroomsSeeder::class);

        // Kategorie ocen / podręczniki
        $this->call(GradeCategorySeeder::class);
        $this->call(TextbooksSeeder::class);
        $this->call(ClassTextbooksSeeder::class);

        // Plan i jego zmiany
        $this->call(ScheduleSeeder::class);
        $this->call(ScheduleModificationsSeeder::class);

        // Spotkania
        $this->call(MeetingsSeeder::class);
        $this->call(MeetingParticipantsSeeder::class);

        // Testy i zadania
        $this->call(TestsHomeworksSeeder::class);
        $this->call(StudentsTestsHomeworksSeeder::class);

        // Oceny i frekwencja
        $this->call(GradesSeeder::class);
        $this->call(AttendanceSeeder::class);

        // Treści
        $this->call(EventSeeder::class);
        $this->call(PostSeeder::class);
        $this->call(NewsletterSeeder::class);

        // Pivot-y / relacje
        $this->call(UserRoleSeeder::class);
        $this->call(UserClassSeeder::class);
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Str;

class AnonymizeStudents extends Command
{
    protected $signature = 'students:anonymize-info';
    protected $description = 'Update all users with person_type App\Models\Student and their related person info';

    public function handle()
    {
        $users = User::where('person_type', 'App\Models\Student')->get();

        $this->info("Found {$users->count()} student users.");

        foreach ($users as $user) {
            $firstName = fake()->firstName;
            $lastName = fake()->lastName;
            $email = Str::slug("{$firstName}.{$lastName}") . '@example.wbu';

            // Update user
            $user->email = $email;
            $user->save();

            // Update related person
            $person = $user->person;
            if ($person) {
                $person->first_name = $firstName;
                $person->last_name = $lastName;
                $person->personal_email = $email;
                $person->email = $email;
                $person->father_name = fake()->name('male');
                $person->father_phone = fake()->phoneNumber;
                $person->mother_phone = fake()->phoneNumber;
                $person->home_phone = fake()->phoneNumber;
                $person->phone = fake()->phoneNumber;
                $person->address = fake()->address;
                $person->family_address = fake()->address;
                $person->save();
            }

            $this->line("Updated user: {$user->id} -> $email");
        }

        $this->info('Update complete.');
    }
}

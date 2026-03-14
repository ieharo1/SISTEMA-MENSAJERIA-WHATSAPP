<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Template;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@messaging.com',
        ]);

        $templates = Template::factory(10)->create();
        $contacts = Contact::factory(15)->create();

        foreach ($contacts as $contact) {
            $conversation = Conversation::factory()->create([
                'contact_id' => $contact->id,
            ]);

            Message::factory(rand(3, 10))->create([
                'conversation_id' => $conversation->id,
            ]);
        }
    }
}

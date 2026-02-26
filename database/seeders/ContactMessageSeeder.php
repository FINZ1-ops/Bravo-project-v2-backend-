<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use Illuminate\Database\Seeder;

class ContactMessageSeeder extends Seeder
{
    public function run(): void
    {
        ContactMessage::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@mail.com',
            'message' => 'Saya tertarik dengan Bravo Durandal, bagaimana cara pre-order 100 unit saya beli 2 kali lipat?'
        ]);
    }
}

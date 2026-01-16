<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceRequest;
use App\Models\User;

class SampleDataSeeder extends Seeder
{
    public function run()
    {
        $client = User::where('role','client')->first();
        ServiceRequest::create([
            'title'=>'Fix kitchen sink',
            'description'=>'Leaking pipe under sink. Need a plumber for a quick repair.',
            'category'=>'Plumbing',
            'location'=>'Client address',
            'preferred_datetime'=>now()->addDays(3),
            'client_id'=>$client->user_id
        ]);

        ServiceRequest::create([
            'title'=>'Paint bedroom',
            'description'=>'Paint one bedroom, 12x12. Provide paint and labor.',
            'category'=>'Painting',
            'location'=>'Client address',
            'preferred_datetime'=>now()->addDays(7),
            'client_id'=>$client->user_id
        ]);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\UserCommunities;

class UserCommunitiesSeeder extends Seeder
{
    public function run(): void
    {
        $communities = [
            [
                'name' => '🌍 EcoLiving Network',
                'description' => 'A community focused on sustainable living, eco‑friendly habits, and environmental awareness. Members share tips, organize clean‑ups, and inspire each other to make greener choices.',
                'website' => 'https://urbanpulse.io',
            ],
            [
                'name' => '🎨 Creators Collective',
                'description' => 'A space for designers, developers, writers, and artists to collaborate, showcase their work, exchange feedback, and grow together. Perfect for anyone building something creative.',
                'website' => 'https://collective.io',
            ],
            [
                'name' => '🌱 Urban Pulse',
                'description' => 'A community for city explorers who love discovering hidden cafés, street art, local events, and unique urban experiences. Share tips, meet new people, and stay connected to the heartbeat of your city.',
                'website' => 'https://urbanpulse.io',
            ],
            [
                'name' => 'Urban Pulse',
                'description' => 'A collaborative space for designers, developers, and artists to share and grow together.',
                'website' => 'https://collective.io',
            ],
            [
                'name' => 'EcoLiving Network',
                'description' => 'A sustainability-focused community promoting eco-friendly habits and green living.',
                'website' => 'https://ecoliving.net',
            ],
            [
                'name' => 'Tech Innovators Hub',
                'description' => 'A group for tech enthusiasts building the future through innovation and collaboration.',
                'website' => 'https://techinnovators.dev',
            ],
            [
                'name' => 'Fitness Tribe',
                'description' => 'A motivational fitness community sharing workouts, progress, and healthy lifestyle tips.',
                'website' => 'https://fittribe.com',
            ],
            [
                'name' => 'Mindful Moments',
                'description' => 'A calm space for meditation, mindfulness, and mental well-being.',
                'website' => 'https://mindfulmoments.org',
            ],
            [
                'name' => 'Gamer Nexus',
                'description' => 'A gaming community for casual and competitive players to connect and play together.',
                'website' => 'https://gamernexus.gg',
            ],
            [
                'name' => 'Travel Stories',
                'description' => 'A global community sharing travel experiences, tips, and hidden gems.',
                'website' => 'https://travelstories.world',
            ],
            [
                'name' => 'Startup Builders',
                'description' => 'Entrepreneurs helping each other launch, scale, and grow new ventures.',
                'website' => 'https://startupbuilders.io',
            ],
            [
                'name' => 'Foodies United',
                'description' => 'A delicious community for people who love cooking, tasting, and exploring food culture.',
                'website' => 'https://foodiesunited.co',
            ],
        ];

        foreach ($communities as $community) {
            UserCommunities::create([
                'user_id'      => 4,
                'name'         => $community['name'],
                'description'  => $community['description'],
                'website'      => $community['website'],
                'access_token' => Str::uuid(),
                'is_public' => fake()->boolean,
                'archived_at'  => null,
            ]);
        }
    }
}

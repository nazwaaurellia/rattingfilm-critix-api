<?php

namespace Database\Seeders;

use App\Models\AppNotification;
use App\Models\Article;
use App\Models\Genre;
use App\Models\Movie;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Data awal CRITIX (disalin dari dummy data di aplikasi Flutter).
 * Jalankan: php artisan db:seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- Users ----------
        $users = [];
        $accounts = [
            ['Cello', 'cello_movies', 'cello@critix.app', 'password123', false],
            ['Film Buff', 'filmbuff21', 'filmbuff21@critix.app', 'password123', false],
            ['Night Owl', 'nightowl', 'nightowl@critix.app', 'password123', false],
            ['Admin CRITIX', 'admin', 'admin@critix.app', 'admin123', true],
        ];
        foreach ($accounts as [$name, $username, $email, $password, $isAdmin]) {
            $u = User::where('username', $username)->first() ?? new User();
            $u->name = $name;
            $u->username = $username;
            $u->email = $email;
            $u->password = Hash::make($password);
            $u->is_admin = $isAdmin;
            $u->save();
            $users[$username] = $u;
        }

        // ---------- Genres ----------
        foreach (['Action', 'Comedy', 'Drama', 'Horror', 'Romance', 'Sci-Fi', 'Thriller', 'Fantasy', 'Animation', 'Adventure'] as $g) {
            Genre::firstOrCreate(['name' => $g]);
        }

        // ---------- Movies ----------
        $movies = [
            ['title' => 'Interstellar', 'year' => 2014, 'duration_minutes' => 169,
             'genres' => ['Sci-Fi', 'Drama'],
             'synopsis' => 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity\'s survival.',
             'poster_url' => 'https://image.tmdb.org/t/p/w500/gEU2QniE6E77NI6lCU6MxlNBvIx.jpg'],
            ['title' => 'Inception', 'year' => 2010, 'duration_minutes' => 148,
             'genres' => ['Sci-Fi', 'Thriller'],
             'synopsis' => 'A thief who steals corporate secrets through dream-sharing technology is given a chance to have his criminal history erased.',
             'poster_url' => 'https://image.tmdb.org/t/p/w500/oYuLEt3zVCKq57qu2F8dT7NIa6f.jpg'],
            ['title' => 'The Dark Knight', 'year' => 2008, 'duration_minutes' => 152,
             'genres' => ['Action', 'Drama'],
             'synopsis' => 'When the menace known as the Joker wreaks havoc on Gotham, Batman must accept one of the greatest psychological tests.',
             'poster_url' => 'https://image.tmdb.org/t/p/w500/qJ2tW6WMUDux911r6m7haRef0WH.jpg'],
            ['title' => 'Parasite', 'year' => 2019, 'duration_minutes' => 132,
             'genres' => ['Drama', 'Thriller'],
             'synopsis' => 'Greed and class discrimination threaten the newly formed symbiotic relationship between the wealthy Park family and the poor Kim family.',
             'poster_url' => 'https://image.tmdb.org/t/p/w500/7IiTTgloJzvGI1TAYymCfbfl3vT.jpg'],
            ['title' => 'La La Land', 'year' => 2016, 'duration_minutes' => 128,
             'genres' => ['Romance', 'Drama'],
             'synopsis' => 'A jazz pianist falls for an aspiring actress in Los Angeles while pursuing their dreams and each other.',
             'poster_url' => 'https://image.tmdb.org/t/p/w500/uDO8zWDhfWwoFdKS4fzkUJt0Rf0.jpg'],
            ['title' => 'Whiplash', 'year' => 2014, 'duration_minutes' => 106,
             'genres' => ['Drama'],
             'synopsis' => 'A young drummer enrolls at a cutthroat music conservatory where his dreams are mentored by an instructor who will stop at nothing.',
             'poster_url' => 'https://image.tmdb.org/t/p/w500/7fn624j5lj3xTme2SgiLCeuedmO.jpg'],
            ['title' => 'Dune', 'year' => 2021, 'duration_minutes' => 155,
             'genres' => ['Sci-Fi', 'Adventure'],
             'synopsis' => 'A noble family becomes embroiled in a war for control over the galaxy\'s most valuable asset on a desert planet.',
             'poster_url' => 'https://image.tmdb.org/t/p/w500/d5NXSklXo0qyIYkgV94XAgMIckC.jpg'],
            ['title' => 'Oppenheimer', 'year' => 2023, 'duration_minutes' => 180,
             'genres' => ['Drama', 'Thriller'],
             'synopsis' => 'The story of American scientist J. Robert Oppenheimer and his role in the development of the atomic bomb.',
             'poster_url' => 'https://image.tmdb.org/t/p/w500/8Gxv8gSFCU0XGDykEGv7zR1n2ua.jpg'],
            ['title' => 'Spider-Man: Into the Spider-Verse', 'year' => 2018, 'duration_minutes' => 117,
             'genres' => ['Animation', 'Action'],
             'synopsis' => 'Teen Miles Morales becomes Spider-Man and joins forces with other Spider-People from parallel universes.',
             'poster_url' => 'https://image.tmdb.org/t/p/w500/iiZZdoQBEYBv6id8su7ImL0oCbD.jpg'],
            ['title' => 'Everything Everywhere All at Once', 'year' => 2022, 'duration_minutes' => 139,
             'genres' => ['Comedy', 'Sci-Fi'],
             'synopsis' => 'An aging Chinese immigrant is swept up into an insane adventure where she alone can save the multiverse.',
             'poster_url' => 'https://image.tmdb.org/t/p/w500/w3LxiVYdWWRvEVdn5RYq6jIqkb1.jpg'],
        ];
        foreach ($movies as $m) {
            $movie = Movie::updateOrCreate(
                ['title' => $m['title']],
                [
                    'year' => $m['year'],
                    'duration_minutes' => $m['duration_minutes'],
                    'synopsis' => $m['synopsis'],
                    'poster_url' => $m['poster_url'],
                ]
            );
            $movie->genres()->sync(Genre::whereIn('name', $m['genres'])->pluck('id'));
        }

        // ---------- Reviews ----------
        $reviews = [
            ['cello_movies', 'Interstellar', 5.0, 'Absolutely beautiful, one of the best sci-fi films ever made.'],
            ['filmbuff21', 'Parasite', 4.5, 'Sharp writing and a perfect ending. Truly deserved the Oscar.'],
            ['nightowl', 'Whiplash', 5.0, 'Intense from start to finish, the drumming scenes are insane.'],
        ];
        foreach ($reviews as [$username, $title, $rating, $comment]) {
            Review::updateOrCreate(
                ['user_id' => $users[$username]->id, 'movie_id' => Movie::where('title', $title)->value('id')],
                ['rating' => $rating, 'comment' => $comment, 'tags' => []]
            );
        }

        // ---------- Articles ----------
        $articles = [
            ['title' => '5 Reasons You Should Watch Interstellar', 'category' => 'Recommendation',
             'description' => 'From its stunning visuals to its emotional core, here is why Interstellar still holds up today.',
             'read_time' => '4 min read', 'image_url' => 'https://picsum.photos/seed/article1/400/300',
             'content' => ['Few films mix big ideas and big feelings as well as Interstellar. Years after its release, it still feels like an event whenever it comes on screen.', '1. The visuals. The wormhole, the water planet, and the black hole were built to look as believable as possible, and they still look stunning today.', '2. The emotional core. Beneath the space travel is a story about a father and his daughter, and it lands harder than most science fiction ever tries to.', '3. The score. The organ-driven music gives every scene a sense of awe and urgency.', '4. The ideas. Time, gravity, and survival are explored in a way that is easy to follow but still leaves you thinking after the credits.', '5. The rewatch value. You notice new details each time, which is why people keep coming back to it. If you have not watched it yet, plan for a big screen and a free evening.']],
            ['title' => 'Oscar Highlights', 'category' => 'News',
             'description' => 'A quick recap of the biggest moments from this year\'s Academy Awards.',
             'read_time' => '3 min read', 'image_url' => 'https://picsum.photos/seed/article2/400/300',
             'content' => ['Awards night had its share of surprises, emotional speeches, and a few moments nobody saw coming.', 'Several films that audiences loved all year finally got their moment on stage, while a few favourites went home empty-handed.', 'The most talked-about moments were the acceptance speeches, many of which thanked small crews and families who rarely get any spotlight.', 'Whether or not you agree with the winners, the night is a good reminder of how much work goes into every film. Use it as a watchlist for the weeks ahead.']],
            ['title' => 'Upcoming Movies You Shouldn\'t Miss', 'category' => 'Upcoming',
             'description' => 'The most anticipated films releasing over the next few months.',
             'read_time' => '5 min read', 'image_url' => 'https://picsum.photos/seed/article3/400/300',
             'content' => ['Another busy season of cinema is on the way, with blockbusters, quiet dramas, and a few animated films worth planning around.', 'Big sequels are returning to theatres, and several directors known for original stories have new projects close to release.', 'If you prefer smaller films, keep an eye on festival favourites that are heading to regular cinemas and streaming over the next few months.', 'Our tip: pick two or three titles you are most excited about, and save your viewing nights for them.']],
            ['title' => 'Actors Who Stole The Show', 'category' => 'Feature',
             'description' => 'Supporting roles that ended up being more memorable than the leads.',
             'read_time' => '4 min read', 'image_url' => 'https://picsum.photos/seed/article4/400/300',
             'content' => ['Great leads carry a film, but sometimes it is the supporting cast who people remember on the way out of the cinema.', 'These performances often work because the characters are given a single sharp moment: a monologue, a surprising joke, or a quiet look that says everything.', 'Look back at your favourite films and ask who you remember most. Chances are, at least one answer is not the main character.', 'Tell us about your favourite scene-stealer by writing a review on CRITIX.']],
            ['title' => 'Best Movies To Watch This Weekend', 'category' => 'Recommendation',
             'description' => 'A curated list for your weekend movie marathon.',
             'read_time' => '3 min read', 'image_url' => 'https://picsum.photos/seed/article5/400/300',
             'content' => ['Planning a movie marathon? Start with a mood, then pick films that fit it.', 'For a thoughtful night, try a sci-fi drama such as Interstellar followed by Inception. For something more intense, Whiplash and Parasite make a gripping pair.', 'In the mood for something lighter or more colourful? La La Land and Spider-Man: Into the Spider-Verse are easy to enjoy with friends.', 'Make snacks, silence your phone, and when the credits roll, leave a rating and review on CRITIX.']],
        ];
        foreach ($articles as $a) {
            Article::updateOrCreate(['title' => $a['title']], $a);
        }

        // ---------- Notifications ----------
        $notifications = [
            ['New Movie', 'Dune has been added to CRITIX.'],
            ['New Article', '5 Movies You Should Watch This Weekend.'],
            ['CRITIX Update', 'We improved the review page for a smoother experience.'],
            ['Movie Update', 'Oppenheimer now has over 200 reviews on CRITIX.'],
            ['New Article', 'Oscar Highlights is now live in your Journal.'],
        ];
        foreach ($notifications as [$title, $message]) {
            AppNotification::updateOrCreate(['title' => $title, 'message' => $message]);
        }
    }
}

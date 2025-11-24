<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobOffer; 

class JobOfferController extends Controller
{
    public function index()
    {
        // Hardcoded sample data for testing (temporary)
        $cards = collect([
            (object) [
                'title' => 'Frontend Developer',
                'startDate' => '2025-10-01',
                'schedule' => 'Full-time',
                'description' => 'Develop amazing user interfaces using Laravel + Vue/React.',
                'salary' => 30000.00,
                'employer' => (object) [
                    'user' => (object) [
                        'profilePicturePath' => null,
                        'name' => 'Acme Corp',
                        'location' => 'Porto, PT'
                    ]
                ]
            ],
            (object) [
                'title' => 'Backend Engineer',
                'startDate' => '2025-09-15',
                'schedule' => 'Part-time',
                'description' => 'Work on APIs and database design with PHP and Postgres v lqegrc oqrgnfo hefcei fcoeqrgw eboWork on APIs and database design with PHP and Postgres v lqegrc oqrgnfohefcei fcoeqrgweboWork on APIs and database design with PHP and Postgres v lqegrc oqrgnfohefcei fcoeqrgweboWork on APIs and database design with PHP and Postgres v lqegrc oqrgnfohefcei fcoeqrgweboWork on APIs and database design with PHP and Postgres v lqegrc oqrgnfohefcei fcoeqrgweboWork on APIs and database design with PHP and Postgres v lqegrc oqrgnfohefcei fcoeqrgweboWork on APIs and database design with PHP and Postgres v lqegrc oqrgnfohefcei fcoeqrgweboWork on APIs and database design with PHP and Postgres v lqegrc oqrgnfohefcei fcoeqrgweboWork on APIs and database design with PHP and Postgres v lqegrc oqrgnfohefcei fcoeqrgwebo.',
                'salary' => 22000.50,
                'employer' => (object) [
                    'user' => (object) [
                        'profilePicturePath' => null,
                        'name' => 'TechStudio',
                        'location' => 'Lisboa, PT'
                    ]
                ]
            ],
            (object) [
                'title' => 'Frontend Developer',
                'startDate' => '2025-10-01',
                'schedule' => 'Full-time',
                'description' => 'Develop amazing user interfaces using Laravel + Vue/React.',
                'salary' => 30000.00,
                'employer' => (object) [
                    'user' => (object) [
                        'profilePicturePath' => null,
                        'name' => 'Acme Corp',
                        'location' => 'Porto, PT'
                    ]
                ]
            ],
        ]);

        return view('pages.cards', compact('cards'));
    }

    /**
     * Search action for the cards page. Filters the same hardcoded cards (temporary).
     */
    public function search(Request $request)
    {
        $q = $request->query('query');

        // Same hardcoded list as index
        $cards = collect([
            (object) [
                'title' => 'Frontend Developer',
                'startDate' => '2025-10-01',
                'schedule' => 'Full-time',
                'description' => 'Develop amazing user interfaces using Laravel + Vue/React.',
                'salary' => 30000.00,
                'employer' => (object) [
                    'user' => (object) [
                        'profilePicturePath' => null,
                        'name' => 'Acme Corp',
                        'location' => 'Porto, PT'
                    ]
                ]
            ],
            (object) [
                'title' => 'Backend Engineer',
                'startDate' => '2025-09-15',
                'schedule' => 'Part-time',
                'description' => 'Work on APIs and database design with PHP and Postgres.',
                'salary' => 22000.50,
                'employer' => (object) [
                    'user' => (object) [
                        'profilePicturePath' => null,
                        'name' => 'TechStudio',
                        'location' => 'Lisboa, PT'
                    ]
                ]
            ],
        ]);

        if ($q) {
            $cards = $cards->filter(function ($job) use ($q) {
                $hay = strtolower($job->title . ' ' . $job->description);
                return strpos($hay, strtolower($q)) !== false;
            })->values();
        }

        return view('pages.cards', compact('cards'));
    }
}
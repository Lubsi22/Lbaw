<?php

namespace App\Services;

use App\Models\JobOffer;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Models\Job_Seeker;
use App\Mail\MatchingJob;
use Illuminate\Support\Facades\DB;
use App\Models\Notifications;
use App\Events\NewNotification;

use Illuminate\Support\Facades\Log;


class JobMatchingService {

    public function notifyMatchingJobSeeker(JobOffer $job_offer) {

        $profileMatches = $this->findMatchingJobSeekers(
            $this->buildSearchText($job_offer)
        );
        $favoriteMatches = $this->findJobSeekersByFavoriteSimilarity($job_offer);

        $jobSeekerIds = $profileMatches
            ->merge($favoriteMatches)
            ->pluck('idjobseeker')
            ->unique()
            ->values();

        $jobSeekers = Job_Seeker::with('user')
            ->whereIn('idjobseeker', $jobSeekerIds)
            ->get();


        $this->createNotifications($jobSeekers, $job_offer);

    }

    protected function buildSearchText(JobOffer $job_offer): string{


        return implode(' ', array_filter([
            $job_offer->title, 
            $job_offer -> tag,
            $job_offer -> description,
        ]));

    }

    protected function findMatchingJobSeekers(string $searchText)
    {   
        // Transformar string em array de Palavras unicas e com tamanho maior que 2.
        $keywords = collect(preg_split('/\s+/', strtolower($searchText)))
            ->filter(fn ($k) => strlen($k) > 2)
            ->unique()
            ->values();

        if ($keywords->isEmpty()) {
            return collect();
        }
        

        $tsQuery = implode(' | ', $keywords->all());

        //Full-Text Search
        $ftsMatches = DB::table('job_seeker')
            ->join('users', 'users.id', '=', 'job_seeker.idjobseeker')
            ->where('users.userstatus', 'Active')
            ->whereRaw(
                "job_seeker_weighted_tsvector(
                    aboutme, resume, experience, education, certifications, languages, personallinks
                ) @@ to_tsquery('english', ?)",
                [$tsQuery]
            )
            ->select('job_seeker.idjobseeker')
            ->distinct()
            ->get();

        return $ftsMatches;
    }


    protected function findJobSeekersByFavoriteSimilarity(JobOffer $job_offer){
        $searchText = $this->buildSearchText($job_offer);

        $keywords = collect(preg_split('/\s+/', strtolower($searchText)))
            ->filter(fn ($k) => strlen($k) > 2)
            ->unique()
            ->values();

        if ($keywords->isEmpty()) {
            return collect();
        }

        $tsQuery = implode(' | ', $keywords->all());

        return DB::table('favorite')
            ->join('job_offer', 'job_offer.idoffer', '=', 'favorite.idoffer')
            ->join('users', 'users.id', '=', 'favorite.idjobseeker')
            ->where('users.userstatus', 'Active')
            ->whereRaw(
                "to_tsvector('english',
                    coalesce(job_offer.title,'') || ' ' ||
                    coalesce(job_offer.tag,'') || ' ' ||
                    coalesce(job_offer.description,'')
                ) @@ to_tsquery('english', ?)",
                [$tsQuery]
            )
            ->select('favorite.idjobseeker')
            ->distinct()
            ->get();
    }
    protected function createNotifications($jobSeekers, JobOffer $job_offer): void {

        foreach($jobSeekers as $jobSeeker){

             $notification = Notifications::create([
                'content'   => 'New job for you: ' . $job_offer->title,
                'id'        => $jobSeeker->idjobseeker,
                'timestamp' => now(),
                'isread'    => false,
            ]);

            broadcast(new NewNotification($notification, $notification->id))->toOthers();
        }

    }


}


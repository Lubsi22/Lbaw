<?php

namespace App\Services;

use App\Models\JobOffer;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Log;


class JobMatchingService {

    public function notifyMatchingJobSeeker(JobOffer $job_offer) {

        $searchText = $this -> buildSearchText($job_offer);

        $jobSeekers = $this -> findMatchingJobSeekers($searchText);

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



    protected function createNotifications($jobSeekers, JobOffer $job_offer): void {

        foreach($jobSeekers as $jobSeeker){
            DB::table('notification') -> insert([
                'content'   => 'New job matching your profile: ' . $job_offer->title,
                'id'        => $jobSeeker->idjobseeker,
                'timestamp' => now(),
                'isread'    => false,
            ]);
        }

    }


}


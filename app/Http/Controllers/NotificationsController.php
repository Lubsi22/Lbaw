<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Notifications;
use App\Models\JobOffer;


class NotificationsController extends Controller{


    public function show(){
        $user = Auth()->user()->id;
        $notifications = Notifications::where('id', $user)->orderBy('timestamp', 'desc')->get();

        return view('notifications.notifications',
        [
            'notifications' => $notifications
        ]
    );

    }

    public function markRead($id){
        $notification = Notifications::findOrFail($id);
        if ($notification->id != auth()->id()) {
            return response()->json(['success' => false], 403);
        }
        if (!$notification->isread) {
            $notification->isread = true;
            $notification->save();
        }

        return response()->json(['success' => true, 'isread' => $notification->isread]);
    }

    public function destroy($id){
        $notification = Notifications::findOrFail($id);
        if ($notification->id != auth()->id()) {
            return response()->json(['success' => false], 403);
        }
        $notification->delete();

        return response()->json(['success' => true]);
    }

    public function detail($id){
        $notification = Notifications::findOrFail($id);
        // Ensure the notification belongs to the current user
        if ($notification->id != auth()->user()->id) {
            abort(403);
        }

        $content = strtolower($notification->content);

        // Check for application status notifications
        if (str_contains($content, 'application for') && (str_contains($content, 'accepted') || str_contains($content, 'rejected'))) {
            // Mark as read before redirecting
            if (!$notification->isread) {
                $notification->isread = true;
                $notification->save();
            }
            
            return redirect()->route('jobseeker.applications');
        }

        // Check if this is a new application notification for employers
        if (str_contains($content, 'received a new application')) {
            // Mark as read before redirecting
            if (!$notification->isread) {
                $notification->isread = true;
                $notification->save();
            }
            
            return redirect()->route('applications.show');
        }

        // Check for job offer expiration
        if (str_contains($content, 'job offer')) {
            $job = null;
            $pos = strpos($notification->content, 'job offer');
            if ($pos !== false) {
                $colon_pos = strpos($notification->content, ':', $pos);
                if ($colon_pos !== false) {
                    $title = trim(substr($notification->content, $colon_pos + 1));
                    $job = \App\Models\JobOffer::where('title', $title)->first();
                    if ($job) {
                        // Mark as read before redirecting
                        if (!$notification->isread) {
                            $notification->isread = true;
                            $notification->save();
                        }
                        return redirect()->route('job-offers.show', $job->idoffer);
                    }
                }
            }
            if (!$job) {
                // Fallback to number if title not found
                preg_match('/\d+/', $notification->content, $matches);
                if (!empty($matches)) {
                    // Mark as read before redirecting
                    if (!$notification->isread) {
                        $notification->isread = true;
                        $notification->save();
                    }
                    return redirect()->route('job-offers.show', $matches[0]);
                }
            }
        }

        // Check for reports
        if (str_contains($content, 'report')) {
            preg_match('/\d+/', $notification->content, $matches);
            if (!empty($matches)) {
                // Mark as read before redirecting
                if (!$notification->isread) {
                    $notification->isread = true;
                    $notification->save();
                }
                return redirect("/reports/{$matches[0]}");
            }
        }

        return view('notifications.detail', compact('notification'));
    }


}
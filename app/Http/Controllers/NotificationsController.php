<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Notifications;
use App\Models\JobOffer;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;


class NotificationsController extends Controller {


    public function show(Request $request) {
        $user = Auth()->user()->id;
        Gate::authorize('viewAny', Notifications::class);

        $view = $request->get('view', 'unread');

        $query = Notifications::where('id', $user)->orderBy('timestamp', 'desc');

        if ($view === 'read') {
            $query->where('isread', true);
        } else {
            $query->where('isread', false);
        }

        $notifications = $query->get();

        return view(
            'notifications.notifications',
            [
                'notifications' => $notifications,
                'view' => $view
            ]
        );
    }

    public function markRead($id) {
        $notification = Notifications::findOrFail($id);

        Gate::authorize('update', $notification);

        if (!$notification->isread) {
            $notification->isread = true;
            $notification->save();
        }

        return response()->json(['success' => true, 'isread' => $notification->isread]);
    }

    public function destroy($id) {
        $notification = Notifications::findOrFail($id);
        Gate::authorize('delete', $notification);
        $notification->delete();

        return response()->json(['success' => true]);
    }

    public function detail($id) {
        $notification = Notifications::findOrFail($id);
        
        Gate::authorize('view', $notification);

        if (!$notification->isread) {
            $notification->isread = true;
            $notification->save();
        }

        $content = strtolower($notification->content);

        // Check for application status notifications
        if (str_contains($content, 'application for') && (str_contains($content, 'accepted') || str_contains($content, 'rejected'))) {
        
            return redirect()->route('jobseeker.applications');
        }

        // Check if this is a new application notification for employers
        if (str_contains($content, 'received a new application')) {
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
                        return redirect()->route('job-offers.show', $job->idoffer);
                    }
                }
            }
            if (!$job) {
                // Fallback to number if title not found
                preg_match('/\d+/', $notification->content, $matches);
                if (!empty($matches)) {
                    return redirect()->route('job-offers.show', $matches[0]);
                }
            }
        }

        // Check for reports
        if (str_contains($content, 'report')) {
            preg_match('/\d+/', $notification->content, $matches);
            if (!empty($matches)) {
                return redirect("/reports/{$matches[0]}");
            }
        }

        return view('notifications.detail', compact('notification'));
    }
}

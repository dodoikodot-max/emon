<?php

namespace App\Http\Controllers;
use App\Models\Notification as UserNotification;
use Illuminate\Http\Request;
class NotificationController extends Controller
{
    public function index(Request $request) { $items=UserNotification::where('user_id',$request->user()->id)->latest()->paginate(20); return view('notifications.index',compact('items')); }
    public function read(Request $request, UserNotification $notification) { abort_unless($notification->user_id===$request->user()->id,404); $notification->update(['read_at'=>now()]); return redirect($notification->url ?: route('notifications.index')); }
}

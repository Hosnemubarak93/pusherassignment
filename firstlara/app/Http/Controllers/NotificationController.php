<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\NewNotification;


class NotificationController extends Controller
{
    public function send(Request $request){

         $message = $request->query('message');

        event(new NewNotification($message));

        return response()->json([
            'status'=>'success',
            'message'=>'A ticket was booked for You'
        ]);
    }
}

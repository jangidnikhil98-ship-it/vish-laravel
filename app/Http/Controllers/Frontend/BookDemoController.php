<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\BookDemo;
use Carbon\Carbon;
use App\Notifications\DemoEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;


class BookDemoController extends Controller
{
    /**
     * Method createDemo
     * @param Request null
     * Desc - insert book a demo form data
     *  return view
     */

    public function index()
    {       
        $countryList = DB::table('countries')->pluck('name', 'id')->toArray();
        return view('frontend.demo.book_demo', compact('countryList'));
    }

    public function createDemo(Request $request)
    {
        // Insert Data into Database
        $demo = BookDemo::create([
            'first_name' => $request->firstName,
            'last_name' => $request->lastName,
            'email' => $request->email,
            'country_code' => $request->countryCode,
            'phone' => $request->phone,
            'company_name' => $request->companyName,
            'job_position' => $request->jobPosition,
            'request_reason' => $request->request_reason,
            'demo_date' => $request->demo_date,
            'demo_time' => $request->demo_time,
            'status' => 'Pending', // Default status
        ]);

        $demoArr = array(
            'fullName' => $request->firstName.' '.$request->lastName,
            'email' => $request->email,
            'phone' => $request->countryCode.''.$request->phone,
            'request_reason' => $request->request_reason,
            'demo_date' => $request->demo_date,
            'demo_time' => $request->demo_time,
        );

        //$demo->notify(new DemoEmail($demoArr));

        Notification::route('mail', env('ADMIN_EMAIL'))
        ->notify(new DemoEmail($demoArr));

        // Return Response
        if ($demo) {
        return response()->json([
                'status' => 'success', // Change 'success' => true to 'status' => 'success'
                'message' => 'Demo request submitted successfully.'
            ]);
        } else {
            return response()->json([
                'status' => 'error', // Change 'success' => false to 'status' => 'error'
                'message' => 'Failed to submit demo request.'
            ], 500);
        }
    }
}

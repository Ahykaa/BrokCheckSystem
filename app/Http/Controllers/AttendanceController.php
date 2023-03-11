<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use DateTime;
use DateTimeZone;

use Auth;


class AttendanceController extends Controller
{
    public function insert(Request $request)
    {
        $new = Auth::user()->id;
        $timezone = 'Asia/Manila';
        $date = new DateTime('now', new DateTimeZone($timezone));
        $date->setTimezone(new DateTimeZone($timezone));
        $ldate = $date->format('Y-m-d H:i:s');
        DB::table('attendances')->insert(['studentId' => $new, 'timeIn' => $ldate, 'event' => '1']); 
        $status = 'Successfully Login';
        return view('success', compact('status'));
    }
    public function insertOut(Request $request)
    {
        $new = Auth::user()->id;
            $timezone = 'Asia/Manila';
            $date = new DateTime('now', new DateTimeZone($timezone));
            $date->setTimezone(new DateTimeZone($timezone)); 
            $ldate = $date->format('Y-m-d H:i:s');
            DB::table('attendances')->insert(['studentId' => $new, 'timeOut' => $ldate, 'event' => '1']); 
            $status = 'Successfully Log Out';
            return view('success', compact('status'));
    }
}

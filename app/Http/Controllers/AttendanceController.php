<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use DateTime;
use DateTimeZone;

use Auth;


class AttendanceController extends Controller
{
    public function insert(Request $request, $id)
    {
        $new = Auth::user()->id;
        $timezone = 'Asia/Manila';
        $date = new DateTime('now', new DateTimeZone($timezone));
        $date->setTimezone(new DateTimeZone($timezone));
        $ldate = $date->format('Y-m-d H:i:s');
        $check = DB::table('attendances')->select('*')->where('studentId', $new)->first();
        
        // if ($check->timeIn !== null)
        if ($check !== null && $check -> timeIn !== null) {
            $status = 'Already login';
            return view('success', compact('status'));
        }
        else
        {
            DB::table('attendances')->insert(['studentId' => $new, 'timeIn' => $ldate, 'event' => $id]); 
            $status = 'Successfully Login';
            return view('success', compact('status'));
        }
    }
    public function insertOut(Request $request, $id)
    {
        $new = Auth::user()->id;
            $timezone = 'Asia/Manila';
            $date = new DateTime('now', new DateTimeZone($timezone));
            $date->setTimezone(new DateTimeZone($timezone)); 
            $ldate = $date->format('Y-m-d H:i:s');
            $check = DB::table('attendances') -> select('*') ->where('studentId', $new)->first();

            if ($check !== null && $check -> timeOut === null){
                DB::table('attendances')->where('studentId', $new)->whereNull('timeOut')->update(['timeOut' => $ldate]);
                $status = 'Successfully Logged Out';
                return view('success', compact('status'));
            }
            else
            {
                $status = 'Already Log Out';
                return view('success', compact('status'));  
            }
    }
}

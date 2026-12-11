<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::all();
        return view('admin.booking.index',compact('bookings'));
    }
    public function create()
    {
        $user = User::all();
        $flight = Flight::all();
        return view('admin.booking.create',compact('user','flight'));

    }
    public function store(StoreBookingRequest $request)
    {
        try {
            $data = $request->validated();

        }catch(\Exception $exception){
            Log::error($exception->getMessage());
            return back()
                ->withErrors('خطایی در درج اطلاعات رخ داده است')
                ->withInput();
        }

    }
    public function show(Booking $bookings)
    {

    }
    public function edit(Booking $bookings)
    {

    }
    public function update(Request $request, Booking $bookings)
    {

    }
    public function destroy(Booking $bookings)
    {

    }

}

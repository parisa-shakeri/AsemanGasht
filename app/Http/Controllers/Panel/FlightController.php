<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\StoreFlightRequest;
use App\Http\Requests\Panel\UpdateFlightRequest;
use App\Models\Airline;
use App\Models\Airport;
use App\Models\Flight;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FlightController extends Controller
{
    public function index()
    {
        $flights=Flight::all();
        return view('admin.flight.index',compact('flights'));
    }
    public function create()
    {
        $airlines=Airline::all();
        $airports=Airport::all();
        return view('admin.flight.create',compact('airlines','airports'));
    }
    public function store(StoreFlightRequest $request)
    {
        try {

            $data = $request->validated();

            $departure = verta()->parse($data['departure_datetime']);
            $arrival = verta()->parse($data['arrival_datetime']);

            if ($departure->timestamp < now()->timestamp) {
                return back()
                    ->withErrors([
                        'departure_datetime' => 'زمان حرکت نمی‌تواند قبل از زمان فعلی باشد.'
                    ])
                    ->withInput();
            }

            $data['departure_datetime'] = $departure->formatGregorian('Y-m-d H:i:s');
            $data['arrival_datetime'] = $arrival->formatGregorian('Y-m-d H:i:s');

            Flight::create($data);

            return redirect()->route('admin.flights.index');

        }catch(\Exception $exception){
            Log::error($exception->getMessage());
            return back()
                ->withErrors('خطایی پیش امده!')
                ->withInput();
        }
    }
    public function show(Flight $flight)
    {
        return view('admin.flight.show',compact('flight'));
    }
    public function edit(Flight $flight)
    {
        $airlines=Airline::all();
        $airports=Airport::all();
        return view('admin.flight.edit',compact('flight','airlines','airports'));
    }
    public function update(UpdateFlightRequest $request, Flight $flight)
    {
        try {
            $data=$request->validated();

            $departure = \Hekmatinasser\Verta\Verta::parseFormat(
                'j/n/Y H:i',
                $data['departure_datetime']
            );

            $arrival = \Hekmatinasser\Verta\Verta::parseFormat(
                'j/n/Y H:i',
                $data['arrival_datetime']
            );

            if ($departure->timestamp < now()->timestamp) {
                return back()
                    ->withErrors([
                        'departure_datetime' => 'زمان حرکت نمی‌تواند قبل از زمان فعلی باشد.'
                    ])
                    ->withInput();
            }

            $data['departure_datetime'] = $departure->formatGregorian('Y-m-d H:i:s');
            $data['arrival_datetime'] = $arrival->formatGregorian('Y-m-d H:i:s');

            $flight->update($data);
            return redirect()->route('admin.flights.index');

        }catch(\Exception $exception){
            Log::error($exception->getMessage());
            return back()
                ->withErrors('مشکلی پیش امده!')
                ->withInput();
        }

    }
    public function destroy(Flight $flight)
    {
        try {

            $flight->delete();
            return redirect()->route('admin.flights.index',compact('flight'));

        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            return back()
                ->withErrors('مشکلی پیش امده!')
                ->withInput();
        }
    }
}

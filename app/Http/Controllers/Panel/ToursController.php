<?php

namespace App\Http\Controllers\Panel;

use App\Enums\TourStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\StoreTourRequest;
use App\Http\Requests\Panel\UpdateFlightRequest;
use App\Http\Requests\Panel\UpdateTourRequest;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ToursController extends Controller
{
    public function index()
    {
        $tours = Tour::all();
        return view('admin.tour.index', compact('tours'));
    }

    public function create()
    {
        return view('admin.tour.create');
    }

    public function store(StoreTourRequest $request)
    {
        try {
            $tour = $request->validated();
            $startDate = \Hekmatinasser\Verta\Verta::parseFormat(
                'j/n/Y H:i',
                $tour['start_date']
            );
            $endDate = \Hekmatinasser\Verta\Verta::parseFormat(
                'j/n/Y H:i',
                $tour['end_date']
            );
            if ($endDate->timestamp <= $startDate->timestamp) {
                return back()
                    ->withErrors([
                        'end_date' => 'زمان پایان تور باید بعد از زمان شروع باشد.'
                    ])
                    ->withInput();
            }

            $tour['start_date'] = $startDate->formatGregorian('Y-m-d H:i:s');
            $tour['end_date'] = $endDate->formatGregorian('Y-m-d H:i:s');

            if ($request->hasFile('image')) {
                $tour['image'] = $request->file('image')->store('tours', 'public');
            }
            Tour::create($tour);
            return redirect()
                ->route('admin.tours.index')
                ->with('success', 'تور با موفقیت ثبت شد.');

        } catch (\Exception $exception) {

            Log::error($exception);

            return back()
                ->withErrors('خطایی رخ داده است.')
                ->withInput();
        }
    }

    public function show(Tour $tours)
    {
        return view('admin.tour.show', compact('tours'));

    }

    public function edit(Tour $tours)
    {
        return view('admin.tour.edit', compact('tours'));
    }

    public function update(UpdateTourRequest $request, Tour $tours)
    {
        try {
            $tour = $request->validated();

            $start_date = \Hekmatinasser\Verta\Verta::parseFormat(
                'j/n/Y H:i',
                $tour['start_date']
            );

            $end_date = \Hekmatinasser\Verta\Verta::parseFormat(
                'j/n/Y H:i',
                $tour['end_date']
            );

            if ($end_date->timestamp <= $start_date->timestamp) {
                return back()
                    ->withErrors([
                        'end_date' => 'زمان پایان تور باید بعد از زمان شروع باشد.'
                    ])
                    ->withInput();
            }

            $tour['start_date'] = $start_date->formatGregorian('Y-m-d H:i:s');
            $tour['end_date'] = $end_date->formatGregorian('Y-m-d H:i:s');

            if ($request->hasFile('image')) {
                $tour['image'] = $request->file('image')->store('tours', 'public');
            }

            $tours->update($tour);

            return redirect()
                ->route('admin.tours.index')
                ->with('success', 'تور با موفقیت ویرایش شد.');

        } catch (\Exception $exception) {
            Log::error($exception);

            return back()
                ->withErrors('مشکلی پیش آمده است.')
                ->withInput();
        }
    }

    public function destroy(Tour $tours)
    {
        try {

            $tours->delete();
            return redirect()->route('admin.tours.index');

        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return back()
                ->withErrors('مشکلی پیش امده!')
                ->withInput();
        }

    }
}

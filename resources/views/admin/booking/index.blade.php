@extends('layouts.admin')
@section('title','مدیریت رزروها')
@section('heading','مدیریت رزروها')
@section('content')
    <div class="card card-pad">
        <h2>فهرست رزروها</h2>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>ردیف</th>
                    <th>کد رزرو</th>
                    <th>کاربر</th>
                    <th>پرواز</th>
                    <th>مبلغ</th>
                    <th>وضعیت</th>
                    <th>تاریخ ثبت</th>
                </tr>
                </thead>
                <tbody>

                @if($bookings->count()>0)
                    @foreach($bookings as $key=>$booking)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>{{ $booking->booking_code }}</td>
                            <td>{{ $booking->user?->first_name .' '.$booking->user?->last_name ?? 'ثبت نشده' }}</td>
                            <td>{{ $booking->flight?->flight_number ?? 'ثبت نشده' }}</td>
                            <td>{{ $booking->total_price !== null ? number_format($booking->total_price) : 'ثبت نشده' }}</td>
                            <td>
                                {{ $booking->status->title() }}
                            </td>
                            <td>
                                {{ verta($booking->created_at)->format('Y/m/d H:i') }}
                            </td>
                        </tr>

                    @endforeach
                @else
                    <tr>
                        <td colspan="7">رزروی ثبت نشده است.</td>
                    </tr>
                @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection

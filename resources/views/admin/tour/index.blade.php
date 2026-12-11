@extends('layouts.admin')
@section('title','مدیریت تورها')
@section('heading','مدیریت تورها')
@section('content')
    <div class="section-head">
        <div><h2>فهرست تورها</h2>
            <p>مدیریت تورهای گردشگری</p></div>
        <a class="btn btn-primary" href="{{ route('admin.tours.create') }}">+ افزودن تور</a></div>
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>ردیف</th>
                <th>عنوان تور</th>
                <th>مبدأ</th>
                <th>مقصد</th>
                <th>ظرفیت</th>
                <th>قیمت</th>
                <th>وضعیت</th>
                <th>تاریخ شروع</th>
                <th>تاریخ پایان</th>
                <th>عملیات</th>
            </tr>
            </thead>
            <tbody>
            @if($tours->count()>0)
                @foreach( $tours as $key=>$tour)
                    <tr>
                        <td>{{ $key+1 }}</td>
                        <td>{{ $tour->title }}</td>
                        <td>{{ $tour->departure }}</td>
                        <td>{{ $tour->destination }}</td>
                        <td>{{ $tour->capacity }}</td>
                        <td>{{ number_format($tour->price) }}</td>
                        <td>{{ $tour->status->title() }}</td>
                        <td>{{ verta($tour->start_date)->format('Y/m/d H:i') }}</td>
                        <td>{{ verta($tour->end_date)->format('Y/m/d H:i') }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">

                                <a href="{{ route('admin.tours.tours.show', $tour->id) }}"
                                   class="btn btn-primary btn-sm"
                                   title="مشاهده">
                                    <i class="ri-eye-line"></i>
                                </a>

                                <a href="{{ route('admin.tours.tours.edit', $tour->id) }}"
                                   class="btn btn-secondary btn-sm"
                                   title="ویرایش">
                                    <i class="ri-pencil-line"></i>
                                </a>

                                <form action="{{ route('admin.tours.tours.destroy', $tour->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('آیا از حذف این تور مطمئن هستید؟')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            title="حذف">
                                        <i class="ri-delete-bin-line"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="6">توری ثبت نشده است.</td>
                </tr>
            @endif


            </tbody>
        </table>
    </div>
@endsection

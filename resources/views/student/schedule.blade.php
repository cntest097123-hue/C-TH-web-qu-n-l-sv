@extends('layouts.student')

@section('title', 'Thời khóa biểu - MGST')
@section('heading', 'Thời khóa biểu')

@section('content')
    <section class="student-information" aria-label="Thông tin sinh viên" data-student-information data-student-schedule-page>
        <div class="student-information-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3"/><path d="M5 20v-1a7 7 0 0 1 14 0v1z"/></svg>
        </div>
        <dl class="student-information-list">
            <div>
                <dt>Mã lớp</dt>
                <dd data-student-class-code>—</dd>
            </div>
            <div>
                <dt>Tên lớp</dt>
                <dd data-student-class-name>—</dd>
            </div>
            <div>
                <dt>Niên khóa</dt>
                <dd data-student-course>—</dd>
            </div>
            <div>
                <dt>Mã sinh viên</dt>
                <dd data-student-id>—</dd>
            </div>
            <div class="student-semester-field">
                <label for="student-semester">Học kỳ</label>
                <select id="student-semester" data-student-semester aria-label="Chọn học kỳ"></select>
            </div>
        </dl>
    </section>

    <p class="student-schedule-message" data-student-schedule-message role="status" hidden></p>

    <section class="student-timetable-card" aria-label="Thời khóa biểu tuần" data-student-timetable-section>
        <div class="student-timetable-scroll">
            <table class="student-timetable">
                <thead>
                    <tr>
                        <th scope="col">Thời gian</th>
                        <th scope="col">Thứ Hai</th>
                        <th scope="col">Thứ Ba</th>
                        <th scope="col">Thứ Tư</th>
                        <th scope="col">Thứ Năm</th>
                        <th scope="col">Thứ Sáu</th>
                        <th scope="col">Thứ Bảy</th>
                        <th scope="col">Chủ nhật</th>
                    </tr>
                </thead>
                <tbody data-student-timetable-body>
                    @php
                        $periodTimes = [
                            ['07:00', '09:00'],
                            ['', ''],
                            ['', ''],
                            ['09:15', '11:15'],
                            ['', ''],
                            ['', ''],
                            ['13:00', '15:00'],
                            ['', ''],
                            ['', ''],
                            ['15:15', '17:15'],
                            ['', ''],
                            ['', ''],
                        ];
                    @endphp
                    @foreach ($periodTimes as $index => [$startTime, $endTime])
                        <tr data-timetable-period="{{ $index + 1 }}">
                            <th scope="row">
                                <span class="student-period-label">
                                    <strong>Tiết {{ $index + 1 }}</strong>
                                    <span>{{ $startTime }} - {{ $endTime }}</span>
                                </span>
                            </th>
                            @for ($day = 0; $day < 7; $day++)
                                <td></td>
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <dialog class="student-schedule-dialog" aria-labelledby="student-schedule-dialog-title" data-student-schedule-dialog>
        <div class="student-dialog-heading">
            <div>
                <span>Chi tiết lịch học</span>
                <h2 id="student-schedule-dialog-title" data-student-dialog-subject></h2>
            </div>
            <button type="button" class="student-dialog-close" aria-label="Đóng" data-student-dialog-close>&times;</button>
        </div>
        <dl class="student-dialog-details">
            <div><dt>Thứ</dt><dd data-student-dialog-day></dd></div>
            <div><dt>Tiết học</dt><dd data-student-dialog-periods></dd></div>
            <div><dt>Phòng học</dt><dd data-student-dialog-room></dd></div>
            <div><dt>Học kỳ</dt><dd data-student-dialog-semester></dd></div>
        </dl>
    </dialog>
@endsection

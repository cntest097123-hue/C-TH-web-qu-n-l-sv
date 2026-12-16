@extends('layouts.student')

@section('title', 'Kết quả học tập - MGST')
@section('heading', 'Kết quả học tập')

@section('content')
    <section class="student-information" aria-label="Thông tin sinh viên" data-student-results-page>
        <div class="student-information-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3"/><path d="M5 20v-1a7 7 0 0 1 14 0v1z"/></svg>
        </div>
        <dl class="student-information-list">
            <div>
                <dt>Mã lớp</dt>
                <dd data-results-class-code>—</dd>
            </div>
            <div>
                <dt>Tên lớp</dt>
                <dd data-results-class-name>—</dd>
            </div>
            <div>
                <dt>Niên khóa</dt>
                <dd data-results-course>—</dd>
            </div>
            <div>
                <dt>Mã sinh viên</dt>
                <dd data-results-student-id>—</dd>
            </div>
            <div class="student-semester-field">
                <label for="student-results-semester">Học kỳ</label>
                <select id="student-results-semester" data-student-results-semester aria-label="Lọc kết quả theo học kỳ">
                    <option value="">Chưa có học kỳ</option>
                </select>
            </div>
        </dl>
    </section>

    <section class="student-results-stats" aria-label="Thống kê kết quả học tập" data-student-results-stats hidden>
        <article class="student-results-stat-card">
            <span class="student-results-stat-icon is-blue" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M5 19V9m7 10V5m7 14v-7"/></svg>
            </span>
            <span class="student-results-stat-copy">
                <span>GPA học kỳ</span>
                <strong data-results-gpa>—</strong>
            </span>
        </article>
        <article class="student-results-stat-card">
            <span class="student-results-stat-icon is-green" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/></svg>
            </span>
            <span class="student-results-stat-copy">
                <span>Tín chỉ đạt</span>
                <strong data-results-passed-credits>0</strong>
            </span>
        </article>
        <article class="student-results-stat-card">
            <span class="student-results-stat-icon is-blue" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M5 4h14v16H5zM8 8h8M8 12h8M8 16h5"/></svg>
            </span>
            <span class="student-results-stat-copy">
                <span>Môn có điểm</span>
                <strong data-results-graded-courses>0</strong>
            </span>
        </article>
        <article class="student-results-stat-card">
            <span class="student-results-stat-icon is-green" aria-hidden="true">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><path d="m8.5 12 2.3 2.3 4.8-4.8"/></svg>
            </span>
            <span class="student-results-stat-copy">
                <span>Môn đạt</span>
                <strong data-results-passed-courses>0</strong>
            </span>
        </article>
    </section>

    <section class="student-results-empty" aria-labelledby="student-results-empty-title" data-student-results-empty>
        <span class="student-results-empty-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24"><path d="M7 3h7l5 5v13H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/><path d="M14 3v5h5M9 13h6M9 17h4"/></svg>
        </span>
        <h2 id="student-results-empty-title">Chưa có kết quả học tập</h2>
        <p>Kết quả học tập sẽ hiển thị tại đây sau khi điểm các môn học được cập nhật.</p>
    </section>

    <section class="student-results-table-card" aria-label="Bảng điểm chi tiết" data-student-results-table-card hidden>
        <div class="student-results-table-scroll">
            <table class="student-results-table">
                <thead>
                    <tr>
                        <th scope="col">STT</th>
                        <th scope="col">Mã môn</th>
                        <th scope="col">Tên môn học</th>
                        <th scope="col">Tín chỉ</th>
                        <th scope="col">Điểm quá trình</th>
                        <th scope="col">Điểm thi</th>
                        <th scope="col">Điểm tổng kết</th>
                        <th scope="col">Điểm chữ</th>
                        <th scope="col">Kết quả</th>
                    </tr>
                </thead>
                <tbody data-student-results-rows></tbody>
            </table>
        </div>
        <footer class="student-results-footer">
            <span data-student-results-count></span>
            <nav aria-label="Phân trang kết quả học tập" data-student-results-pagination></nav>
        </footer>
    </section>
@endsection

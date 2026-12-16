@extends('layouts.admin')

@section('title', 'Kết quả học tập - MGST')
@section('heading', 'Kết quả học tập')
@section('body-class', 'admin-dashboard admin-results')

@section('content')
    <section class="results-page-heading" aria-labelledby="results-list-title" data-results-page>
        <h2 id="results-list-title">Tra cứu kết quả học tập</h2>
    </section>

    <section class="results-toolbar" aria-label="Tìm kiếm và lọc kết quả học tập">
        <label class="results-search">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.3"/><path d="m16 16 4.5 4.5"/></svg>
            <span class="results-visually-hidden">Tìm kiếm theo mã sinh viên hoặc họ tên</span>
            <input type="search" placeholder="Tìm kiếm theo mã sinh viên hoặc họ tên" data-results-search>
        </label>
        <label class="results-visually-hidden" for="results-class-filter">Lọc theo lớp</label>
        <select class="results-filter" id="results-class-filter" data-results-class-filter>
            <option value="">Tất cả lớp</option>
        </select>
        <label class="results-visually-hidden" for="results-subject-filter">Lọc theo môn học</label>
        <select class="results-filter" id="results-subject-filter" data-results-subject-filter>
            <option value="">Tất cả môn học</option>
        </select>
        <label class="results-visually-hidden" for="results-semester-filter">Lọc theo học kỳ</label>
        <select class="results-filter" id="results-semester-filter" data-results-semester-filter>
            <option value="">Tất cả học kỳ</option>
        </select>
        <button class="results-reset-button" type="button" data-results-reset>Đặt lại</button>
    </section>

    <section class="results-statistics" aria-label="Thống kê kết quả học tập">
        <article class="results-stat-card">
            <span class="results-stat-icon results-stat-icon-blue" aria-hidden="true">
                <svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3.5 19v-1.5a5.5 5.5 0 0 1 11 0V19zM16 5.5a3 3 0 0 1 0 5.8M18 14a4.5 4.5 0 0 1 2.5 4v1"/></svg>
            </span>
            <span class="results-stat-copy">
                <span class="results-stat-label">Tổng số sinh viên</span>
                <strong class="results-stat-value results-stat-value-blue" data-results-total-students>0</strong>
            </span>
        </article>
        <article class="results-stat-card">
            <span class="results-stat-icon results-stat-icon-green" aria-hidden="true">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><path d="m8.5 12 2.3 2.3 4.8-4.8"/></svg>
            </span>
            <span class="results-stat-copy">
                <span class="results-stat-label">Số sinh viên đạt</span>
                <strong class="results-stat-value results-stat-value-green" data-results-passed-students>0</strong>
            </span>
        </article>
        <article class="results-stat-card">
            <span class="results-stat-icon results-stat-icon-red" aria-hidden="true">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><path d="m9 9 6 6m0-6-6 6"/></svg>
            </span>
            <span class="results-stat-copy">
                <span class="results-stat-label">Số sinh viên chưa đạt</span>
                <strong class="results-stat-value results-stat-value-red" data-results-failed-students>0</strong>
            </span>
        </article>
        <article class="results-stat-card">
            <span class="results-stat-icon results-stat-icon-blue" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M5 19V9m7 10V5m7 14v-7"/></svg>
            </span>
            <span class="results-stat-copy">
                <span class="results-stat-label">Điểm trung bình</span>
                <strong class="results-stat-value results-stat-value-blue" data-results-average-score>0</strong>
            </span>
        </article>
    </section>

    <section class="results-table-card" aria-label="Danh sách kết quả học tập">
        <div class="results-table-wrap">
            <table class="results-table">
                <thead>
                    <tr>
                        <th scope="col">STT</th>
                        <th scope="col">Mã sinh viên</th>
                        <th scope="col">Họ và tên</th>
                        <th scope="col">Lớp</th>
                        <th scope="col">Môn học</th>
                        <th scope="col">Điểm tổng kết</th>
                        <th scope="col">Xếp loại</th>
                        <th scope="col">Kết quả</th>
                    </tr>
                </thead>
                <tbody data-results-rows></tbody>
            </table>
        </div>

        <footer class="results-table-footer">
            <span class="results-count" data-results-count></span>
            <nav class="results-pagination" aria-label="Phân trang kết quả học tập" data-results-pagination></nav>
        </footer>
    </section>
@endsection

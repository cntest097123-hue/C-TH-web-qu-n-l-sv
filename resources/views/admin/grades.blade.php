@extends('layouts.admin')

@section('title', 'Quản lý điểm - MGST')
@section('heading', 'Quản lý điểm')
@section('body-class', 'admin-dashboard admin-grades')

@section('content')
    <section class="grades-page-heading" aria-labelledby="grade-list-title" data-grades-page>
        <h2 id="grade-list-title">Danh sách điểm sinh viên</h2>
        <button class="grades-add-button" type="button" data-grade-add>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            <span>Nhập điểm</span>
        </button>
    </section>

    <section class="grades-toolbar" aria-label="Tìm kiếm và lọc điểm">
        <label class="grades-search">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.3"/><path d="m16 16 4.5 4.5"/></svg>
            <span class="grades-visually-hidden">Tìm kiếm điểm theo mã sinh viên hoặc họ tên</span>
            <input type="search" placeholder="Tìm kiếm theo mã sinh viên hoặc họ tên" data-grade-search>
        </label>
        <label class="grades-visually-hidden" for="grade-class-filter">Lọc theo lớp</label>
        <select class="grades-filter" id="grade-class-filter" data-grade-class-filter>
            <option value="">Tất cả lớp</option>
        </select>
        <label class="grades-visually-hidden" for="grade-subject-filter">Lọc theo môn học</label>
        <select class="grades-filter" id="grade-subject-filter" data-grade-subject-filter>
            <option value="">Tất cả môn học</option>
        </select>
        <label class="grades-visually-hidden" for="grade-semester-filter">Lọc theo học kỳ</label>
        <select class="grades-filter" id="grade-semester-filter" data-grade-semester-filter>
            <option value="">Tất cả học kỳ</option>
        </select>
    </section>

    <section class="grades-table-card" aria-label="Danh sách điểm sinh viên">
        <div class="grades-table-wrap">
            <table class="grades-table">
                <thead>
                    <tr>
                        <th scope="col">STT</th>
                        <th scope="col">Mã sinh viên</th>
                        <th scope="col">Họ và tên</th>
                        <th scope="col">Lớp</th>
                        <th scope="col">Môn học</th>
                        <th scope="col">Điểm quá trình</th>
                        <th scope="col">Điểm thi</th>
                        <th scope="col">Điểm tổng kết</th>
                        <th scope="col">Thao tác</th>
                    </tr>
                </thead>
                <tbody data-grade-rows></tbody>
            </table>
        </div>

        <footer class="grades-table-footer">
            <span class="grades-count" data-grade-count></span>
            <nav class="grades-pagination" aria-label="Phân trang danh sách điểm" data-grade-pagination></nav>
        </footer>
    </section>

    <dialog class="grade-dialog" aria-labelledby="grade-dialog-title" data-grade-dialog>
        <div class="grade-dialog-heading">
            <h2 id="grade-dialog-title" data-grade-dialog-title>Nhập điểm</h2>
            <button class="grade-dialog-close" type="button" aria-label="Đóng" data-grade-dialog-close>&times;</button>
        </div>

        <dl class="grade-details" data-grade-details hidden>
            <div><dt>Mã sinh viên</dt><dd data-grade-detail-student-id></dd></div>
            <div><dt>Họ và tên</dt><dd data-grade-detail-student-name></dd></div>
            <div><dt>Lớp</dt><dd data-grade-detail-class></dd></div>
            <div><dt>Môn học</dt><dd data-grade-detail-subject></dd></div>
            <div><dt>Học kỳ</dt><dd data-grade-detail-semester></dd></div>
            <div><dt>Điểm quá trình</dt><dd data-grade-detail-coursework></dd></div>
            <div><dt>Điểm thi</dt><dd data-grade-detail-exam></dd></div>
            <div><dt>Điểm tổng kết</dt><dd data-grade-detail-final></dd></div>
        </dl>

        <form class="grade-form" data-grade-form>
            <div class="grade-form-grid">
                <label>
                    <span>Sinh viên</span>
                    <select name="studentId" data-grade-form-student required></select>
                </label>
                <label>
                    <span>Môn học</span>
                    <select name="subjectCode" data-grade-form-subject required></select>
                </label>
                <label class="grade-form-wide">
                    <span>Học kỳ</span>
                    <select name="semester" data-grade-form-semester required></select>
                </label>
                <label>
                    <span>Điểm quá trình</span>
                    <input name="coursework" type="number" min="0" max="10" step="0.01" inputmode="decimal" required>
                </label>
                <label>
                    <span>Điểm thi</span>
                    <input name="exam" type="number" min="0" max="10" step="0.01" inputmode="decimal" required>
                </label>
                <label class="grade-form-wide">
                    <span>Điểm tổng kết (40% quá trình + 60% thi)</span>
                    <output class="grade-total-preview" data-grade-total>—</output>
                </label>
            </div>
            <p class="grade-form-error" data-grade-form-error role="alert" hidden></p>
            <div class="grade-form-actions">
                <button class="grade-form-cancel" type="button" data-grade-dialog-close>Đóng</button>
                <button class="grade-form-save" type="submit" data-grade-form-save>Lưu điểm</button>
            </div>
        </form>
    </dialog>
@endsection

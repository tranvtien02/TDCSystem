@extends('layouts.app')

@section('title', 'Nộp hồ sơ sinh viên')

@section('content')

<div class="app-wrapper">

    <div class="app-container">

        {{-- =====================================================
             HEADER
        ====================================================== --}}
        <div class="app-header">

            {{-- BÊN TRÁI --}}
            <div class="header-left">

                <div class="icon-large">
                    <i class="fas fa-file-alt"></i>
                </div>

                <div class="title-group">

                    <div class="title">
                        Nộp hồ sơ sinh viên
                    </div>

                    <div class="sub">
                        Hệ thống quản lý hồ sơ khoa
                    </div>

                </div>

            </div>


            {{-- BÊN PHẢI: TÌM MSSV --}}
            <div class="header-right">

                <form id="studentSearchForm">

                    <div class="input-group">

                        <input
                            type="text"
                            class="field"
                            id="studentId"
                            name="mssv"
                            placeholder="Nhập MSSV, ví dụ: 20231234"
                            autocomplete="off"
                        >

                        <button
                            type="submit"
                            class="btn-check"
                            id="checkBtn"
                        >

                            <i class="fas fa-magnifying-glass"></i>

                            Kiểm tra

                        </button>

                    </div>

                </form>


                {{-- KHÔNG TÌM THẤY --}}
                <div
                    class="status-msg error"
                    id="searchError"
                    style="display: none;"
                >

                    <i class="fas fa-circle-exclamation"></i>

                    <span id="searchErrorMessage"></span>

                </div>

            </div>

        </div>


        {{-- =====================================================
             CONTENT
        ====================================================== --}}
        <div class="app-content">


            {{-- =================================================
                 SINH VIÊN
                 GIỮ NGUYÊN CLASS CŨ
            ================================================== --}}

            <div
                class="student-area"
                id="studentArea"
            >

                {{-- =============================================
                     THÔNG TIN SINH VIÊN
                ============================================== --}}

                <div class="student-info-card">

                    <div class="info-group">


                        {{-- MSSV --}}
                        <div class="info-item">

                            <i class="fas fa-id-card"></i>

                            <span class="label">
                                MSSV:
                            </span>

                            <span
                                class="value"
                                id="studentMssv"
                            ></span>

                        </div>


                        {{-- HỌ TÊN --}}
                        <div class="info-item">

                            <i class="fas fa-user-graduate"></i>

                            <span class="label">
                                Họ tên:
                            </span>

                            <span
                                class="value"
                                id="studentName"
                            ></span>

                        </div>


                        {{-- LỚP --}}
                        <div class="info-item">

                            <i class="fas fa-school"></i>

                            <span class="label">
                                Lớp:
                            </span>

                            <span
                                class="value"
                                id="studentClass"
                            ></span>

                        </div>

                    </div>


                    {{-- TRẠNG THÁI --}}
                    <div class="badge-status">

                        <i class="fas fa-check-circle"></i>

                        Đã xác thực

                    </div>

                </div>


                {{-- =============================================
                     FORM NỘP HỒ SƠ
                ============================================== --}}

                <div class="form-area">


                    {{-- CHỌN LOẠI HỒ SƠ --}}
                    <div class="form-group">

                        <div class="label">

                            <i class="fas fa-folder-open"></i>

                            Loại hồ sơ

                        </div>

                        <select
                            id="docTypeSelect"
                            name="document_type_id"
                        >

                            <option value="">
                                -- Chọn loại hồ sơ --
                            </option>

                            @foreach($documentTypes as $documentType)

                                <option value="{{ $documentType->id }}">

                                    {{ $documentType->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- LÝ DO --}}
                    <div class="form-group">

                        <div class="label">

                            <i class="fas fa-pen"></i>

                            Lý do nộp

                            <span class="optional">
                                (không bắt buộc)
                            </span>

                        </div>

                        <textarea
                            id="reasonInput"
                            placeholder="Nhập lý do nếu có..."
                        ></textarea>

                    </div>


                    {{-- GỬI --}}
                    <div class="submit-wrap">

                        <button
                            type="button"
                            class="btn-submit"
                            id="submitBtn"
                        >

                            <i class="fas fa-paper-plane"></i>

                            Gửi hồ sơ

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection


{{-- =========================================================
     API JAVASCRIPT
========================================================= --}}

@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const searchForm =
        document.getElementById('studentSearchForm');

    const studentId =
        document.getElementById('studentId');

    const checkBtn =
        document.getElementById('checkBtn');

    const studentArea =
        document.getElementById('studentArea');

    const searchError =
        document.getElementById('searchError');

    const searchErrorMessage =
        document.getElementById('searchErrorMessage');

    const studentMssv =
        document.getElementById('studentMssv');

    const studentName =
        document.getElementById('studentName');

    const studentClass =
        document.getElementById('studentClass');


    /*
    |--------------------------------------------------------------------------
    | BAN ĐẦU ẨN
    |--------------------------------------------------------------------------
    */

    studentArea.classList.remove('visible');


    /*
    |--------------------------------------------------------------------------
    | TÌM SINH VIÊN
    |--------------------------------------------------------------------------
    */

    searchForm.addEventListener('submit', async function (event) {

        event.preventDefault();


        const mssv =
            studentId.value.trim();


        /*
        |--------------------------------------------------------------------------
        | Reset
        |--------------------------------------------------------------------------
        */

        studentArea.classList.remove('visible');

        searchError.style.display = 'none';


        /*
        |--------------------------------------------------------------------------
        | MSSV rỗng
        |--------------------------------------------------------------------------
        */

        if (!mssv) {

            searchErrorMessage.textContent =
                'Vui lòng nhập MSSV.';

            searchError.style.display = 'flex';

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Loading
        |--------------------------------------------------------------------------
        */

        checkBtn.disabled = true;

        checkBtn.innerHTML = `
            <i class="fas fa-spinner fa-spin"></i>
            Đang kiểm tra...
        `;


        try {

            const response = await fetch(
                `/api/students/search?mssv=${encodeURIComponent(mssv)}`,
                {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );


            const result =
                await response.json();


            /*
            |--------------------------------------------------------------------------
            | 404
            |--------------------------------------------------------------------------
            */

            if (response.status === 404) {

                searchErrorMessage.textContent =
                    `Không tìm thấy sinh viên với MSSV: ${mssv}`;

                searchError.style.display = 'flex';

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | 422
            |--------------------------------------------------------------------------
            */

            if (response.status === 422) {

                searchErrorMessage.textContent =
                    'MSSV không hợp lệ.';

                searchError.style.display = 'flex';

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | 500
            |--------------------------------------------------------------------------
            */

            if (!response.ok) {

                searchErrorMessage.textContent =
                    'Đã xảy ra lỗi máy chủ.';

                searchError.style.display = 'flex';

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | Thành công
            |--------------------------------------------------------------------------
            */

            const student =
                result.data;


            studentMssv.textContent =
                student.mssv ?? '';


            studentName.textContent =
                student.ho_ten ?? '';


            studentClass.textContent =
                student.lop ?? '';


            /*
            |--------------------------------------------------------------------------
            | HIỆN GIAO DIỆN CŨ
            |--------------------------------------------------------------------------
            */

            studentArea.classList.add('visible');


        } catch (error) {

            console.error(error);

            searchErrorMessage.textContent =
                'Không thể kết nối đến máy chủ.';

            searchError.style.display = 'flex';

        } finally {

            checkBtn.disabled = false;

            checkBtn.innerHTML = `
                <i class="fas fa-magnifying-glass"></i>
                Kiểm tra
            `;

        }

    });

});

</script>

@endpush
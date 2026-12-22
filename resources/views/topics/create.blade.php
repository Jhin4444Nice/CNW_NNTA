@extends('layouts.admin')

@section('title', 'Thêm đề tài')

@section('content')

<div class="card">

    <h2>Thêm đề tài</h2>

    <br>

    @if ($errors->any())
        <div style="background:#fee2e2;color:#991b1b;padding:12px;margin-bottom:15px;border-radius:5px;">
            <strong>Vui lòng kiểm tra lại:</strong>

            <ul style="margin:8px 0 0 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('topics.store') }}" method="POST">
        @csrf

        <p>
            <label>Mã đề tài</label><br>

            <input
                type="text"
                name="code"
                value="{{ old('code') }}"
                maxlength="20"
                style="width:100%;padding:8px;"
                required
            >
        </p>

        <br>

        <p>
            <label>Tên đề tài</label><br>

            <input
                type="text"
                name="title"
                value="{{ old('title') }}"
                maxlength="255"
                style="width:100%;padding:8px;"
                required
            >
        </p>

        <br>

        <p>
            <label>Mô tả</label><br>

            <textarea
                name="description"
                rows="5"
                maxlength="5000"
                style="width:100%;padding:8px;"
            >{{ old('description') }}</textarea>
        </p>

        <br>

        <p>
            <label>Số sinh viên tối đa</label><br>

            <input
                type="number"
                name="max_students"
                value="{{ old('max_students', 1) }}"
                min="1"
                max="100"
                style="padding:8px;"
                required
            >
        </p>

        <br>

        <p>
            <label>Trạng thái</label><br>

            <select
                name="status"
                style="padding:8px;"
                required
            >
                <option
                    value="Open"
                    {{ old('status', 'Open') === 'Open' ? 'selected' : '' }}
                >
                    Đang mở
                </option>

                <option
                    value="Closed"
                    {{ old('status') === 'Closed' ? 'selected' : '' }}
                >
                    Đã đóng
                </option>
            </select>
        </p>

        <br>

        <button type="submit" class="btn">
            Lưu đề tài
        </button>

        <a href="{{ route('topics.index') }}" class="btn"
           style="background:#6b7280;">
            Quay lại
        </a>

    </form>

</div>

@endsection
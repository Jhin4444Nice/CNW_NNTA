@extends('layouts.admin')

@section('title', 'Quản lý Giảng viên')

@section('content')

<div class="card">

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    <a href="{{ route('lecturers.create') }}" class="btn btn-add">
        + Thêm giảng viên
    </a>

    <h2>Danh sách giảng viên</h2>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Mã GV</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Số điện thoại</th>
                <th>Chuyên môn</th>
                <th>Thao tác</th>
            </tr>
        </thead>

        <tbody>

        @forelse($lecturers as $lecturer)

            <tr>

                <td>{{ $lecturer->id }}</td>

                <td>{{ $lecturer->code }}</td>

                <td>{{ $lecturer->name }}</td>

                <td>{{ $lecturer->email }}</td>

                <td>{{ $lecturer->phone }}</td>

                <td>
                    {{ $lecturer->specialization->name ?? 'Chưa có' }}
                </td>

                <td>
                    <div class="actions">

                        <a
                            href="{{ route('lecturers.edit', $lecturer) }}"
                            class="btn-edit"
                        >
                            Sửa
                        </a>

                        <form
                            action="{{ route('lecturers.destroy', $lecturer) }}"
                            method="POST"
                            onsubmit="return confirm('Bạn có chắc muốn xóa giảng viên này?');"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn-delete"
                            >
                                Xóa
                            </button>
                        </form>

                    </div>
                </td>

            </tr>

        @empty

            <tr>
                <td colspan="7" style="text-align:center;">
                    Chưa có giảng viên.
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection

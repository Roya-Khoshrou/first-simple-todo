@extends('simple-todo::layouts.app')

@section('title', 'لیست Todos')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1> لیست کارها</h1>
        <a href="{{ route('todo.create') }}" class="btn btn-primary">➕ ایجاد کار جدید</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>عنوان</th>
                    <th>توضیحات</th>
                    <th>وضعیت</th>
                    <th>تاریخ ایجاد</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($todos as $todo)
                    <tr>
                        <td>{{ $todo->id }}</td>
                        <td>{{ $todo->title }}</td>
                        <td>{{ Str::limit($todo->description, 30) }}</td>
                        <td>
                            <span class="{{ $todo->getStatusBadgeClass() }}">
                                {{ $todo::getStatuses()[$todo->status] ?? $todo->status ?? 'نامشخص' }}
                            </span>
                        </td>
                        <td>{{ $todo->created_at ? $todo->created_at->format('Y/m/d H:i') : '—' }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('todo.show', $todo->id) }}" class="btn btn-info">نمایش</a>
                                <a href="{{ route('todo.edit', $todo->id) }}" class="btn btn-warning">ویرایش</a>
                                <form action="{{ route('todo.destroy', $todo->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('آیا مطمئن هستید؟')">حذف</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">هیچ کاری وجود ندارد!</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $todos->links() }}
@endsection
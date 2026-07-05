@extends('simple-todo::layouts.app')

@section('title', 'جزییات Todo')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>🔍 جزییات Todo</h3>
            <span class="{{ $todo->getStatusBadgeClass() }} fs-6">
                {{ $todo->getStatusName() }}
            </span>
        </div>
        <div class="card-body">
            <h4>{{ $todo->title }}</h4>
            <hr>
            <p><strong>توضیحات:</strong></p>
            <p>{{ $todo->description ?? '—' }}</p>
            <hr>
            <p><strong>وضعیت:</strong> {{ $todo->getStatusName() }}</p>
            <hr>
            <p><small class="text-muted">ایجاد: {{ $todo->created_at ? $todo->created_at->format('Y/m/d H:i') : '—' }}</small></p>
            <p><small class="text-muted">آخرین بروزرسانی: {{ $todo->updated_at ? $todo->updated_at->format('Y/m/d H:i') : '—' }}</small></p>

            <div class="d-flex gap-2 mt-3">
                <a href="{{ route('todo.edit', $todo->id) }}" class="btn btn-warning">✏️ ویرایش</a>
                <a href="{{ route('todo.index') }}" class="btn btn-secondary">بازگشت به لیست</a>
            </div>
        </div>
    </div>
@endsection
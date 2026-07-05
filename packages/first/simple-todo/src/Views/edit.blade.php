@extends('simple-todo::layouts.app')

@section('title', 'ویرایش Todo')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3>✏️ ویرایش Todo: {{ $todo->title }}</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('todo.update', $todo->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="title" class="form-label">عنوان <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="title" 
                           class="form-control @if($errors->has('title')) is-invalid @endif" 
                           value="{{ old('title', $todo->title) }}" required>
                    @if($errors->has('title'))
                        <div class="invalid-feedback">{{ $errors->first('title') }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">توضیحات</label>
                    <textarea name="description" id="description" rows="4" 
                              class="form-control @if($errors->has('description')) is-invalid @endif">{{ old('description', $todo->description) }}</textarea>
                    @if($errors->has('description'))
                        <div class="invalid-feedback">{{ $errors->first('description') }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">وضعیت <span class="text-danger">*</span></label>
                    <select name="status" id="status" class="form-select @if($errors->has('status')) is-invalid @endif" required>
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" {{ old('status', $todo->status) == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @if($errors->has('status'))
                        <div class="invalid-feedback">{{ $errors->first('status') }}</div>
                    @endif
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">🔄 بروزرسانی</button>
                    <a href="{{ route('todo.index') }}" class="btn btn-secondary">بازگشت</a>
                </div>
            </form>
        </div>
    </div>
@endsection
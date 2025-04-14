@extends('backend.layouts.app')

@section('content')

        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-xl-4 col-sm-7 box-col-3">
                        <h3>Edit Faq</h3>
                    </div>
                    <div class="col-5 d-none d-xl-block">
                    </div>
                    <div class="col-xl-3 col-sm-5 box-col-4">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">
                                    <svg class="stroke-icon">
                                        <use href="{{ asset('backend/svg/icon-sprite.svg#stroke-home')}}"></use>
                                    </svg></a>
                            </li>
                            <li class="breadcrumb-item"><a href="{{route('admin.faqs.index')}}">Faq's</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body add-post">
                            <form action="{{ route('admin.faqs.update', ['id' => $faq->id]) }}" method="POST" class="row needs-validation"
                                novalidate="">
                                @csrf
                                <div class="col-sm-12">
                                    <div class="mb-3">
                                        <label for="question">Question:</label>
                                        <input class="form-control @error('question') is-invalid @enderror" type="text" placeholder="Question"
                                            name="question" id="question" value="{{ old('question', $faq->question) }}" required>
                                        @error('question')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                            
                                    <div class="email-wrapper">
                                        <div class="theme-form">
                                            <div class="mb-3">
                                                <label for="answer">Answer:</label>
                                                <textarea id="text-box" name="answer" class="form-control @error('answer') is-invalid @enderror"
                                                    cols="10" rows="2" required>{{ old('answer', $faq->answer) }}</textarea>
                                                @error('answer')
                                                <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                            
                                    <div class="mb-3">
                                        <label class="form-label" for="status">Status:</label>
                                        <select class="form-select @error('is_active') is-invalid @enderror" name="is_active" id="is_active" required>
                                            <option selected disabled value="">Choose...</option>
                                            <option value="1" {{ old('is_active', $faq->is_active)=='1' ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('is_active', $faq->is_active)=='0' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @error('is_active')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                            
                                    <div class="mb-3">
                                        <button class="btn btn-primary" type="submit">Submit</button>
                                    </div>
                                </div>
                            </form>                      
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
<script src="{{asset('js/frontend/intlTelInput.min.js') }}"></script>
@endsection

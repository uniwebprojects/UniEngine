@extends('layouts.layout')

@section('main')
  <style>
    body {
      background-color: #f8f9fa;
    }

    .contact-form {
      background-color: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
    }

    .form-control:focus {
      box-shadow: none;
      border-color: #0d6efd;
    }
  </style>

  

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="contact-form">
          <h2 class="mb-4">{{ lang('contact_heading') }}</h2>
    			@if(session('success'))
    				<div class="alert bg-success text-light">{{ session()->getFlash('success') }}</div>
    			@endif

          @if(session('errors'))
              @foreach(session()->getFlash('errors') as $field => $messages)
                  @foreach($messages as $message)
                      <div class="alert bg-danger text-light">{{ $message }}</div>
                  @endforeach
              @endforeach
          @endif
          <form id="contactForm" method="POST" action="{{ route('contact.send') }}">
            @csrf
            <div class="mb-3">
              <label for="name" class="form-label">{{ lang('contact_full_name') }}</label>
              <input type="text" class="form-control" id="name" name="name" required>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">{{ lang('contact_email') }}</label>
              <input type="text" class="form-control" id="email" name="email" required>
            </div>

            <div class="mb-3">
              <label for="message" class="form-label">{{ lang('contact_message') }}</label>
              <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary" name="send">{{ lang('contact_send') }}</button>
            <div class="mt-3" id="formMessage" style="display:none;"></div>
          </form>
        </div>
      </div>
    </div>
  </div>

@endsection
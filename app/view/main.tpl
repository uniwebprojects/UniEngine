@extends('layout')

@section('title', $data->title ?? 'Ana sehife')

@section('body')
	@if(session('success'))
		{{ session()->getFlash('success') }}
	@endif
@endsection
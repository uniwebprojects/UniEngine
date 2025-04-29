@extends('layout')

@section('title', $data->title ?? 'Ana sehife')

@section('body')
	{{ $data->name ?? 'not found user' }}
@endsection
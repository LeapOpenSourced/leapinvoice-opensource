@extends('errors.layout')

@section('title', 'Service Unavailable')
@section('code', '503')
@section('message', __('Something went wrong on our end. Please try again later.'))
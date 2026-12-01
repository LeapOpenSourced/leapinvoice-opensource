@extends('errors.layout')

@section('title', __('Server error'))
@section('code', '500')
@section('message', __('Something went wrong on our end. Please try again later.'))
@extends('errors.layout')

@section('title', 'Unauthorized')
@section('code', '401')
@section('message', __('User doesn’t have permission'))
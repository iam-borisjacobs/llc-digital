@extends('errors.layout')
@section('code', '409')
@section('title', 'Request Conflict')
@section('message', $exception->getMessage() ?: 'There is a conflict with your request. Please check your pending submissions.')

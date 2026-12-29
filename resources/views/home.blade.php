@extends('layouts.app')

@section('title', setting('site_title', 'شهدین | فروشگاه عسل طبیعی'))

@section('content')
@include('partials.sections.hero')
@include('partials.sections.cats')
@include('partials.sections.about')
@include('partials.sections.deals')
@include('partials.sections.features')
@endsection

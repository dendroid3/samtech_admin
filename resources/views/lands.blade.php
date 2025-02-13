@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
        @if(request()->get('on_sale') == 'true')
          <lands-page :on_sale="true"/>
        @else
          <lands-page :on_sale="false"/>
        @endif
        </div>
    </div>
</div>
@endsection

<?php
  // file:///C:/Users/owner/Desktop/vue.js,TypeScript,Laravel,docker/reference_file/18.docx
?>

@extends('layouts.app')

@section('title','Laravel + Vue 3 + TS')

@section('head')
  @vite(['resources/js/image_upload_app.ts'])
@endsection

@section('content')
{{-- ①vueをbladeへマウント:HTML属性で値を渡す --}}
<?php
  // file:///C:/Users/owner/Desktop/vue.js,TypeScript,Laravel,docker/reference_file/.docx
?>

<div id="upload-app"
  data-csrf-token="{{ csrf_token() }}"
  data-logout-url="{{ route('logout.process') }}">
</div>

@endsection

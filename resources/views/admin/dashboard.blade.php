@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard Utama</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>CMS</h3>
                    <p>Manajemen Surat</p>
                </div>
                <div class="icon">
                </div>
                <a href="{{ route('surat.index') }}" class="small-box-footer">
                    Buka Arsip Surat
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>Master</h3>
                    <p>Kategori Dokumen</p>
                </div>
                <div class="icon">
                    <i class="fas fa-tags"></i>
                </div>
                <a href="{{ route('kategori.index') }}" class="small-box-footer">
                    Kelola Kategori
                </a>
            </div>
        </div>
    </div>
@stop

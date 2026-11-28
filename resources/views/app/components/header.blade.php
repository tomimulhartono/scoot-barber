<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('img/logo.jpeg') }}">

    <title>Scott Barber | @yield('title')</title>

    <!-- Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@7.3.1/css/all.min.css" rel="stylesheet"
        integrity="sha384-qrALq7+6jBOZIQsNnT6xGkMDru64qD6uTlDra39xrt2SoXl4pO3FX6Roz/RpR/BS" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900&display=swap" rel="stylesheet">

    <!-- Template -->
    <link href="{{ asset('vendor/sb-admin-2/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <!-- DataTables -->
    <link href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@3.1.6/css/dataTables.bootstrap5.min.css" rel="stylesheet"
        integrity="sha384-OZKa6QSlaaq/LGR1sBFkYhC0c/nacIFh1chsblhDUxggC9Zb0XLEEMs95i1Kydnt" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/datatables.net-buttons-bs5@4.1.4/css/buttons.bootstrap5.min.css" rel="stylesheet"
        integrity="sha384-ys2qCyYVNhn8VsCr+WK5mt1Q9u/v8xEwSANgSdv34gDwFq1GjCLL56QiAKzXpzXk" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/datatables.net-fixedcolumns-bs5@6.1.2/css/fixedColumns.bootstrap5.min.css" rel="stylesheet"
        integrity="sha384-MpZZSGckLgu2AfZ1Sy0t01FkkRsoQ9exGyz3qOGr3d0efyBRIOZ0TRWIePFjxLL8" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/datatables.net-datetime@2.2.0/dist/dataTables.dateTime.min.css" rel="stylesheet"
        integrity="sha384-D7NxnGDCenlF3DKZjQZVOCNgP2q5MeXyf/ykoMWee4fZGUqmh4GoTN3S7xiNcNYI" crossorigin="anonymous">
</head>

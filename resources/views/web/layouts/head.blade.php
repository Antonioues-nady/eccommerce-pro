<title>@yield('title')</title>

@if (Config::get('app.locale') == 'ar')
    <!--RTL Bootstrap CSS -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css"
        integrity="sha384-PJsj/BTMqILvmcej7ulplguok8ag4xFTPryRq8xevL7eBYSmpXKcbNVuy+P0RMgq" crossorigin="anonymous">
@else
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
@endif
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">


<link rel="stylesheet" href="{{ asset('assets/css/owl/owl.carousel.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/owl/owl.theme.default.css') }}">
<style>
    .card {
        margin: auto;
        box-shadow: 0 0 10px 0 rgba(122, 150, 38, 0.901), 0 6px 20px 0 rgba(150, 38, 38, 0.19)
    }

    /* Page background */

    /* Optional gradient alternative */
    /* body { background: linear-gradient(180deg, #f8fafc 0%, #eef2f7 100%); } */

    .owl-carousel .item img {
        transition: all 0.3s ease-in-out;
        height: 250px;
        width: 250px;
        object-fit: cover;
        object-position: center;
        border-radius: 10px;
        overflow: hidden;
    }

    .owl-carousel .item img:hover {
        transform: scale(1.1);
        box-shadow: 0 0 10px 0 rgba(122, 150, 38, 0.901), 0 6px 20px 0 rgba(150, 38, 38, 0.19)
    }
</style>

@yield('css')

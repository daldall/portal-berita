 <!DOCTYPE html>
<html lang="en">
<head>
   @include('includes.header')
</head>
<body>
{{-- Header --}}
<div class="container-fluid bg-faded fh5co_padd_mediya padding_786">
     <div class="container padding_786">
        @include('includes.navbar')
</div>
</div>
{{-- End Header --}}

{{-- Content --}}
<div class="container-fluid pb-4 pt-4 paddding">
    @yield('content')
</div>
{{-- End Content --}}

{{-- Footer --}}
<div class="container-fluid fh5co_footer_right_reserved">
    <div class="container">
       @include('includes.footer')
    </div>
</div>
{{-- End Footer --}}

<div class="gototop js-top">
    <a href="#" class="js-gotop"><i class="fa fa-arrow-up"></i></a>
</div>

@include('includes.script')
</body>
</html>


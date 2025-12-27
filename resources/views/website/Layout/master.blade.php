<!DOCTYPE html>
<html
    lang="{{app()->getLocale() == 'ar' ? 'ar' : 'en'}}"
    dir="{{app()->getLocale() == 'ar' ? 'rtl' : ''}}">

@include('website.Layout.head')

<body>

@include('website.Layout.navbar')
@yield('content')
@include('website.Layout.footer')

</body>
</html>

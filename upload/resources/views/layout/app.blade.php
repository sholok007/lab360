<!DOCTYPE html>
<html lang="en">
  @include('layout.header')
  <body>
    <div class="container-scroller">

      {{-- ✅ Only Admin can see Sidebar --}}
      @if(Auth::check())
          @if(Auth::user()->role === 'Admin')
              @include('layout.topleftnav')
          @else
              @include('layout.user-sidebar')
          @endif
      @endif

      <div class="container-fluid page-body-wrapper">
        
        @include('layout.topnavbar')

        <div class="main-panel">
          @yield('content')

          @include('layout.footer') 
        </div>

      </div>
    </div>

    @include('layout.bottomlink') 
    @yield('script')
  </body>
</html>
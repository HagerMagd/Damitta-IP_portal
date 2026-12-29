 <!-- Header/Navigation -->
 <header class="header">
     <div class="container">
         <div class="nav-wrapper">
             <!-- Logo -->
             <div class="logo">
                 <div class="logo-icon">
                     <i class="fas fa-shield-alt"></i>
                 </div>
                 <span class="logo-text">Damietta IP Portal</span>
             </div>

             <!-- Navigation -->
             <nav class="nav">
                 <a href="{{ route('home') }}#process" class="nav-link">How it works</a>
                 <a href="{{ route('home') }}#executive" class="nav-link">Review stages</a>
                 <a href="{{ route('home') }}#blockchain" class="nav-link">Blockchain</a>
                 <a href="{{ route('home') }}#certificate" class="nav-link">Certificate</a>

                 <!-- Authentication -->
                 @guest
                     <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                     <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                 @endguest

                 @auth


                   @php
                       // Dashboard link for the signed-in role. Only routes that exist are used, so a missing route can never break the page.
                       $dashRoutes = [
                           'student' => 'student.dashboard.home',
                           'executive' => 'executive.index',
                           'admin' => 'admin.dashboard.home',
                           'committee_member' => 'committee.dashboard.home',
                       ];
                       $dashName = $dashRoutes[auth()->user()->role] ?? null;
                   @endphp
                   @if ($dashName && \Illuminate\Support\Facades\Route::has($dashName))
                       <a href="{{ route($dashName) }}" class="btn btn-outline">Dashboard</a>
                   @endif
                        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                         @csrf
                         <button type="submit" class="btn btn-primary">
                             Logout
                         </button>
                     </form>
                 @endauth
             </nav>



             <!-- Mobile menu button -->
             <div class="mobile-menu-btn">
                 <i class="fas fa-bars"></i>
             </div>
         </div>
     </div>
 </header>

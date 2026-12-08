         <header class="header_section">
            <div class="container">
               <nav class="navbar navbar-expand-lg custom_nav-container ">
                  <a class="navbar-brand" href="{{route('index')}}"><img class="img-fluid" style="width: 80px; height: 50px; object-fit: contain;" src="/images/logo.jpg" alt="VitaWithMilia logo" /></a>
                  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                  <span class=""> </span>
                  </button>
                  <div class="collapse navbar-collapse" id="navbarSupportedContent">
                     <ul class="navbar-nav">
                        <li class="nav-item {{ request()->routeIs('index') ? 'active' : '' }}">
                           <a class="nav-link" href="{{route('index')}}">Home <span class="sr-only">(current)</span></a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('about_us') ? 'active' : '' }}">
                           <a class="nav-link" href="{{route('about_us')}}">About</a>
                        </li>
                        <li class="nav-item dropdown">
                           <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="true"> <span class="nav-label">Iteams <span class="caret"></span></a>
                           <ul class="dropdown-menu">
                              <li><a href="{{route('products')}}">Prefume</a></li>
                              <li><a href="{{route('foods')}}">Food Iteams</a></li>
                              <li><a href="{{route('cloths')}}">Cloths</a></li>
                              <li><a href="">Bags</a></li>
                              <li><a href="">Shoes</a></li>


                           </ul>
                        </li>
                        <li class="nav-item {{ request()->routeIs('products') ? 'active' : '' }}">
                           <a class="nav-link" href="{{route('products')}}">Products</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('contact.create') ? 'active' : '' }}">
                           <a class="nav-link" href="{{route('contact.create')}}">Contact</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('testimonial_view') ? 'active' : '' }}">
                           <a class="nav-link" href="{{route('testimonial_view')}}">Testimonial</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('show_cart') ? 'active' : '' }}">
                           <a class="nav-link" href="{{ route('show_cart') }}">Cart</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('show_order') ? 'active' : '' }}">
                           <a class="nav-link" href="{{ route('show_order') }}">Order</a>
                        </li>

                        <li class="nav-item nav_search_item">
                           <form class="form-inline">
                              <button class="btn  my-2 my-sm-0 nav_search-btn" type="submit" aria-label="Search">
                              <i class="fa fa-search" aria-hidden="true"></i>
                              </button>
                           </form>
                        </li>


                     @if (Route::has('login'))


                    @auth

                    <li class="nav-item">
                       <x-app-layout>

                      </x-app-layout>
                   </li>

                    @else

                    <li class="nav-item nav_auth_item">
                      <a class="btn btn-primary" id="logincss" href="{{ route('login') }}">Login</a>
                     </li>
                     <br>

                    <li class="nav-item nav_auth_item">
                       <a class="btn btn-success" href="{{ route('register') }}">Register</a>
                    </li>

                     @endauth

                    @endif

                     </ul>
                  </div>
               </nav>
            </div>
         </header>

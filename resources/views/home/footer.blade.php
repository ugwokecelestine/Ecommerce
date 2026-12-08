<style>
   /* ---------- Footer: responsive additions ---------- */
   footer .logo_footer img
   {
      width: 80px;
      height: 50px;
      object-fit: contain;
   }

   footer .information_f p
   {
      overflow-wrap: anywhere;   /* long email address never overflows */
   }

   footer .widget_menu .btn
   {
      margin-bottom: 10px;
   }

   /* Tablets */
   @media (max-width: 991px)
   {
      footer .footer_col
      {
         margin-bottom: 25px;
      }
   }

   /* Phones */
   @media (max-width: 767px)
   {
      footer .footer_col_info
      {
         text-align: center;
      }

      footer .widget_menu h3
      {
         font-size: 18px;
      }

      footer .widget_menu ul
      {
         padding-left: 0;
      }

      footer .widget_menu .btn
      {
         display: block;
         width: 100%;
         max-width: 150px;
         min-height: 40px;
      }
   }
</style>

      <footer>
         <div class="container">
            <div class="row">

               <!-- Logo and contact details: full width on phones -->
               <div class="col-12 col-md-4 footer_col footer_col_info">
                   <div class="full">
                      <div class="logo_footer">
                        <a href="{{route('redirect')}}"><img class="img-fluid" src="{{asset('images/logo.jpg')}}" alt="VitaWithMilia" /></a>
                      </div>
                      <div class="information_f">
                        <p><strong>ADDRESS:</strong> 2 Omagha Street New Haven, Enugu </p>
                        <p><strong>PHONE NUMBER:</strong> 08037418543</p>
                        <p><strong>EMAIL:</strong> customercare@vitawithmilia.com</p>
                      </div>
                   </div>
               </div>

               <!-- Menu: half width on phones, a third on tablets and desktop -->
               <div class="col-6 col-md-4 footer_col">
                  <div class="widget_menu">
                     <h3>Menu</h3>
                     <ul>
                        <li><a href="{{route('index')}}">Home</a></li>
                        <li><a href="{{route('about_us')}}">About</a></li>
                        <li><a href="{{route('products')}}">Products</a></li>
                        <li><a href="{{route('testimonial_view')}}">Testimonial</a></li>
                        <li><a href="{{route('contact.create')}}">Contact</a></li>
                        <li><a href="{{route('foods')}}">Food</a></li>
                        <li><a href="{{route('cloths')}}">Cloth</a></li>
                        <li><a href="{{route('show_cart')}}">Cart</a></li>
                        <li><a href="{{route('show_order')}}">Order</a></li>


                     </ul>
                  </div>
               </div>

               <!-- Account -->
               <div class="col-6 col-md-4 footer_col">
                  <div class="widget_menu">
                     <h3>Account</h3>
                     <ul>
                        @if (Route::has('login'))
                           @auth
                           <li class="nav-item">
                              <x-app-layout>
                              </x-app-layout>
                           </li>
                           @else
                           <li class="nav-item">
                              <a class="btn btn-primary" id="logincss" href="{{ route('login') }}">Login</a>
                           </li>
                           <li class="nav-item">
                              <a class="btn btn-success" href="{{ route('register') }}">Register</a>
                           </li>
                           @endauth
                        @endif
                     </ul>
                  </div>
               </div>

                            
         <div class="social-icons">
            <a href="https://facebook.com/yourpage" class="facebook" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://x.com/yourhandle" class="x-twitter" target="_blank" rel="noopener" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="https://linkedin.com/company/yourpage" class="linkedin" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="https://instagram.com/yourhandle" class="instagram" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
            <a href="https://pinterest.com/yourhandle" class="pinterest" target="_blank" rel="noopener" aria-label="Pinterest"><i class="fa-brands fa-pinterest-p"></i></a>
            <a href="https://yourblog.tumblr.com" class="tumblr" target="_blank" rel="noopener" aria-label="Tumblr"><i class="fa-brands fa-tumblr"></i></a>
        </div>  
        
            </div>
         </div>
      </footer>
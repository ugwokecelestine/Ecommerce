  <!-- inner page section -->
      <section class="inner_page_head">
         <div class="container_fuild">
            <div class="row">
               <div class="col-md-12">
                  <div class="full">
                     <h3>Customer's Testimonial</h3>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- end inner page section -->
      <!-- client section -->
      <section class="client_section layout_padding">
         <div class="container">
            <div class="heading_container heading_center">
               <h2>
                  
               </h2>
            </div>
            @foreach($testimonial as $testimonials)
            <div id="carouselExample3Controls" class="carousel slide" data-ride="carousel">
               <div class="carousel-inner">
                  <div class="carousel-item active">
                     <div class="box col-lg-10 mx-auto">
                        <div class="img_container">
                           <div class="img-box">
                             <div class="img_box-inner">
                                 <img src="testimonial/{{$testimonials->image}}" alt="">
                              </div>
                           </div>
                        </div>
                        <div class="detail-box">
                            <h5>
                              {{$testimonials->name}}
                           </h5>
                           <h6>
                              {{$testimonials->title}}
                           </h6>
                            <p>
                              {{$testimonials->description}}
                           </p>
                        </div>
                     </div>
                  </div>  
               
            </div>
         </div>
              @endforeach
                 
              
              
            {{-- Pagination link --}}
            <div class="mt-4">
                {{ $testimonial->withQueryString()->links() }}
            </div>

      </section>
      <!-- end client section -->
      
      
      
      
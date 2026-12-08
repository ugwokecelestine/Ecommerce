
      
      <!-- inner page section -->
      <section class="inner_page_head">
         <div class="container_fuild">
            <div class="row">
               <div class="col-md-12">
                  <div class="full">
                     <h3>About us</h3>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- end inner page section -->
      <!-- why section -->
         <section class="subscribe_section">
            @foreach($about as $abouts)
         <div class="container-fuild">
            <div class="box" style=" margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #1f2937;">
               <div class="row">
                  <div class="col-md-6 offset-md-3">
                     <div class="subscribe_form ">
                        <div class="heading_container heading_center">
                           <h3 style="margin-top: 20px;margin-bottom: 30px;">{{$abouts->about_title}}</h3>
                        </div>
                        <p style="margin: 0 0 12px; line-height: 1.8;">{{$abouts->description}}</p>
               <div class="arrival_bg_box">
                  <img  src="about/{{$abouts->image}}" alt="" class="img-fluid" style="width: 800px; height: 250; object-fit: contain;">
               </div>
              
         <form action="">
                           <button>
                          VitaWithMilia
                           </button>
                        </form>
                        
                     </div>
                  </div>
               </div>
            </div>
         </div>
         @endforeach
      </section>


      
      <!-- end why section -->
      <!-- arrival section -->
   
      <!-- end arrival section -->
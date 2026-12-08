<style>
   /* Image is now a normal column, so it sits beside the text
      and always stays inside the box. */
   .arrival_section .box .arrival_img_col {
      text-align: center;
   }

   .arrival_section .box .arrival_img_col img {
      display: block;
      width: 100%;
      max-width: 720px;
      height: auto;
      max-height: 500px;
      object-fit: contain;
      margin: 0 auto;
   }

   /* Tablets */
   @media (max-width: 991px) {
      .arrival_section .box .arrival_img_col img {
         max-width: 320px;
      }
   }

   /* Phones: image on top, text below, both centered */
   @media (max-width: 767px) {
      .arrival_section .box .arrival_img_col {
         margin-bottom: 25px;
      }

      .arrival_section .box .arrival_img_col img {
         max-width: 280px;
      }

      .arrival_section .heading_container {
         text-align: center;
      }

      .arrival_section .heading_container h2 {
         font-size: 1.8rem;
      }

      .arrival_section .heading_container h4 {
         font-size: 1.1rem;
      }
   }
</style>

<section class="arrival_section">
   <div class="container">
      <div class="box">
         <div class="row align-items-center">

            <!-- Image: top on phones, left on tablets/desktop -->
            <div class="col-12 col-md-6 arrival_img_col">
               <img src="{{ asset('images/pic 5.jpg') }}" alt="VitawithMilia products" class="img-fluid">
            </div>

            <!-- Text -->
            <div class="col-12 col-md-6">
               <div class="heading_container remove_line_bt">
                  <h2>
                     <span>New Product Arrivals at Vitawithmilia Store</span>
                  </h2>

                  <p style="margin: 0 0 12px; line-height: 1.8;">
                     At VitawithMilia, we believe that good health is the foundation of a better life.
                  </p>

                  <p style="margin-top: 20px; margin-bottom: 15px;">
                    <strong>Ginseng &amp; Ganoderma Lucidum Coffee</strong> has arrived.
                  <br>
                  Coffee, but make it wellness. A smooth, aromatic blend to upgrade your daily cup.
                  <br>
                  </p>

                  <a href="{{ route('products') }}">
                     Shop Now
                  </a>
               </div>
            </div>

         </div>
      </div>
   </div>
</section>

<!-- inner page section -->
   <style>
        /* All rules are scoped to .contact_wrap so they cannot leak into
           the header, footer, search buttons or any other page section. */

        .contact_wrap {
            background: #f3f4f6;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        .contact_wrap *,
        .contact_wrap *::before,
        .contact_wrap *::after {
            box-sizing: border-box;
        }

        .contact_wrap .contact_card {
            max-width: 650px;
            margin: 50px auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }

        .contact_wrap .form-group {
            margin-bottom: 18px;
        }

        .contact_wrap label {
            display: block;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .contact_wrap input,
        .contact_wrap textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 16px;   /* 16px stops iPhones zooming in when a field is tapped */
        }

        .contact_wrap input:focus,
        .contact_wrap textarea:focus {
            outline: 2px solid #93c5fd;
            border-color: #2563eb;
        }

        .contact_wrap textarea {
            min-height: 150px;
            resize: vertical;
        }

        .contact_wrap .error {
            display: block;
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        .contact_wrap .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 6px;
        }

        .contact_wrap .contact_submit {
            width: 100%;
            min-height: 48px;
            padding: 13px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        .contact_wrap .contact_submit:hover {
            background: #1d4ed8;
        }

        /* Tablets and phones */
        @media (max-width: 700px) {
            .contact_wrap .contact_card {
                margin: 20px 12px;
                padding: 22px;
            }

            .contact_wrap h1 {
                font-size: 1.8rem;
            }
        }

        /* Small phones */
        @media (max-width: 400px) {
            .contact_wrap .contact_card {
                margin: 15px 8px;
                padding: 16px;
            }
        }
    </style>


      <section class="inner_page_head">
         <div class="container-fluid">
            <div class="row">
               <div class="col-md-12">
                  <div class="full">
                     <h3>Contact us</h3>

                  </div>

               </div>
            </div>
         </div>
      </section>
      <!-- end inner page section -->
      <!-- why section -->
      <section class="why_section layout_padding contact_wrap">
         <div class="container contact_card">

            <div class="row">
               <div class="col-12">
                  <div class="full">

    <h1 style="margin-top: 0; text-align: center;">Contact Us</h1>

    <p class="subtitle" style="text-align: center; color: #6b7280; margin-bottom: 25px;">
        Send us a message and we will get back to you.
    </p>

    {{-- Display success message --}}
    @if (session('success'))
        <div class="success" role="status">
            {{ session('success') }}
        </div>
    @endif

    {{-- Contact form --}}
    <form action="{{ route('contact.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Full Name</label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Enter your full name"
                maxlength="100"
                autocomplete="name"
                required
            >

            @error('name')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email"
                maxlength="255"
                autocomplete="email"
                required
            >

            @error('email')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>


        <div class="form-group">
            <label for="phone">Phone</label>

            <input
                type="tel"
                id="phone"
                name="phone"
                value="{{ old('phone') }}"
                placeholder="Enter your phone number"
                maxlength="20"
                autocomplete="tel"
                required
            >

            @error('phone')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="subject_email">Subject</label>

            <input
                type="text"
                id="subject_email"
                name="subject_email"
                value="{{ old('subject_email') }}"
                placeholder="Enter the subject mail"
                maxlength="150"
                required
            >

            @error('subject_email')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="message">Message</label>

            <textarea
                id="message"
                name="message"
                placeholder="Write your message here..."
                maxlength="5000"
                required
            >{{ old('message') }}</textarea>

            @error('message')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="contact_submit">Send Message</button>
    </form>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- end why section -->
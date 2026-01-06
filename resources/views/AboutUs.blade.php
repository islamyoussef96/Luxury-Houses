<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>About Us - Vakantiehuis Frankrijk Zwembad</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com"></script>
<script>
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              primary: "#0ea5e9", // A vibrant blue from the reference image
              "background-light": "#ffffff",
              "background-dark": "#111827",
            },
            fontFamily: {
              display: ["Poppins", "sans-serif"],
            },
            borderRadius: {
              DEFAULT: "0.375rem", // md
            },
          },
        },
      };
    </script>
<style>
      body {
        font-family: 'Poppins', sans-serif;
      }

      #Image_Head{
        height: 100vh;

  background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCBYuz4Jq9QE6-a8CkjPV4S3I0eoxnfGFP_m3A_AbclxYjo8TE3J_MdNlq6po09crqC3FewD7tiXQT3XJAXKFaXlj6hXZoW8kAbZ5KuFa7il-eLPE3OpOUP_HKX2x1Nt4CxqyznWiJFL1fKDsZOWjkDpzEgor884Nyp9FUHMWZNiExsESkZJQ_KjvF-356smzVt49dBO-aVkcza2LUwqZ8ZvmC1ooti_OfSPTJmIpQYgMzBk-5lKaGm1DtMJ0fGrZZglPn18PClhR4a');
  background-color: rgba(0, 0, 0, 0.7); /* A dark color with transparency */
  background-blend-mode: darken; /* Blends the background color with the image */
 background-size: cover;
      }
    </style>
@include('components.css')
</head>
<body >
<div class="container-fluid" >
    <!-- header-start -->
    
    @if (Auth()->user())

   @if ( Auth()->user()->is_admin == 1)
        @include('components.Adminheader')
@elseif ( Auth()->user()->is_admin == 0)
        @include('components.Usersheader')
    @else

    @include('components.header')

    @endif
@else
    @include('components.header')
@endif
    <!-- header-end -->


<div class="row">
    <div class="col-xl-8 col-12"  style="padding: 0px; margin:0px;" id="Image_Head">


    </div>
    <div class="col-xl-4 col-12" style=" margin:0px; padding:0px; " >


        <div class="about_info" style=" padding:50px; text-align: center; background-color:#999999; height:100%; box-sizing: border-box;">
   <br>
        <br>
        <br>
        <br>
        <br>
<h1 class="" style="text-align: center; font-size:60px;  font-weight: bold; color:white">About Our Sanctuary</h1>
<p class="mt-4 text-lg mx-auto" style="color:white">Discover the story behind our exclusive retreat, where luxury meets the tranquility of nature.</p>

        </div>
    </div>
</div>

</div>


    <!-- about_area_start -->
    <div class="about_area">
        <div class="container">
            <div class="row">
                <div class="col-xl-5 col-lg-5">
                    <div class="about_info">
                        <div class="section_title mb-20px">

                            <h3>A Luxuries Hotel <br>
                                with Nature</h3>
                        </div>
                        <p>Suscipit libero pretium nullam potenti. Interdum, blandit phasellus consectetuer dolor ornare
                            dapibus enim ut tincidunt rhoncus tellus sollicitudin pede nam maecenas, dolor sem. Neque
                            sollicitudin enim. Dapibus lorem feugiat facilisi faucibus et. Rhoncus.</p>

                    </div>
                </div>
                <div class="col-xl-7 col-lg-7">
                    <div class="about_thumb d-flex">
                        <div class="img_1">
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCi861AAIJDanZmwpFwh0qvP6nlrIgw7HKrM5E9ZygraVkAnDbkqaOU_R1Xbajq2ld9VhTYgFHvu-857pNnILp-ex8DuZRfk5I1mFSd24O6E71IWc_rtMCX3ugDQRhSEr9dqsWDG9nJz5nj8W5B7mAWWrxYmAKSW_0N04iVvF3TIFj0EDM6WvgbMVbnYl-JK8AqgvWMfqRq26NaeUW0e5sGfnpA0t6ct6OE5YjtZuu60WJmBIOPKP3CDIZMKk5jYZ9S2RmaujPDhrpS" alt="">
                        </div>
                        <div class="img_2">
                            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuCoa7v_zKRdgftvQWCM7i9s4XRd48ZaLfsMp2xQw_nPOqbfVlkMiC6Nv0DDcXjMY54U5ikEd_5m9GTaKFF6xQhnPkxd88OzlGVrzsv1A8N_HVcEkTC7sXnVBNgK-pM2QoUr_WtqOAasBAOL7oEiQhBtmsRPN-Gj5z5vf6F1iG-lgv_0fERBNzOfePsFgedrnTLpGyf50G7fVOrQJHuG7NMpIpoN9CmLXl-LNJMdsC0UhdRYYSgdSYatrByHt-7RtyUDHYSjVWqO3fmO"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>
    <div class="row" style="width: 100%; margin:0px; padding:0px; background-color:#f5f5f5;">
        <div class="col-xl-12 col-12" style=" padding:50px; text-align: center; background-color:#f5f5f5;width:100%; box-sizing: border-box;">
<h2 style="font-weight:bold;  font-size:55px; font-family: sans-serif">Our Core Values</h2>
<p class="mt-4 text-lg mx-auto" style="font-size:20px; max-width:800px;">At our retreat, we are committed to excellence, sustainability, and personalized service. We believe in creating unforgettable experiences while respecting the natural environment and fostering a sense of community among our guests.</p>

        </div>

        </div>


              <br><br><br>
<br>

        <div class="row " style="width: 100%">
            <div class="col-xl-4 col-4" style=" padding:50px; text-align: center; background-color:#ffffff; height:100%; box-sizing: border-box;">
<div class="bg-gray-50 dark:bg-gray-800 p-8 rounded-lg">
<span class="material-icons-outlined text-4xl text-primary mx-auto mb-4">eco</span>
<h3 style="font-family: sans-serif;font-size:25px; font-weight:bold;">Sustainability</h3>
<p style="font-family: sans-serif; color:#999999; font-size:16px;">Respecting our natural surroundings and implementing eco-friendly practices.</p>
</div>
            </div>
               <div class="col-xl-4 col-4" style=" padding:50px; text-align: center; background-color:#ffffff; height:100%; box-sizing: border-box;">
<div class="bg-gray-50 dark:bg-gray-800 p-8 rounded-lg">
<span class="material-icons-outlined text-4xl text-primary mx-auto mb-4">spa</span>
<h3 style="font-family: sans-serif;font-size:25px; font-weight:bold;">Tranquility</h3>
<p style="font-family: sans-serif; color:#999999; font-size:16px;">Creating peaceful environments for complete relaxation and mindfulness.</p>
</div>
               </div>

                  <div class="col-xl-4 col-4" style=" padding:50px; text-align: center; background-color:#ffffff; height:100%; box-sizing: border-box;">
                <div class="bg-gray-50 dark:bg-gray-800 p-8 rounded-lg">
<span class="material-icons-outlined  text-primary mx-auto mb-4">room_service</span>
<h3  style="font-family: sans-serif;font-size:25px; font-weight:bold;">Excellence</h3>
<p style="font-family: sans-serif; color:#999999; font-size:16px;">Delivering impeccable service and personalized care to every guest.</p>
</div>
                </div>
        </div>

        <br><br><br>
 <!-- footer -->
   @include('components.footer')
    <!-- footer end-->


@include('components.js')


</body></html>

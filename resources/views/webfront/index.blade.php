@extends('admin.layouts.web_header');
<style>
  .flickity-page-dots .dot.is-selected {
      background-color: #2bc9de;
  }
  #welcome:before {
      position: absolute;
      content: " ";
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      display: block;
      z-index: 0;
      /* background-image: linear-gradient(#00000099, #0009); */
      background-color: #ffffff;
  }
  .nav-link.home {
      background: var(--logo-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
  }
  /* .nav-link.home::before {
      content: "";
      position: absolute;
      left: .75rem;
      right: .75rem;
      bottom: .25rem;
      border-top: 2px solid #3dd845;
  } */
  .afrheadtext h2{
    color:white !important;
  }
</style>
<div id="home" class="container-fluid mt-10">
   <div class="row bg-cover" data-jarallax data-speed=".8" style="background: {{ $data->firstrowbgcolor }} !important;background-image: url(img/pattern-1.svg);">
      <div class="col-md-7 col-12 col-sm-12 p-0">
         <img src="{{ $p.'/'.$data->bannerimage }}" alt="" class="w-100">
      </div>
      <div class="col-md-5 col-12 col-sm-12 py-10 py-md-0  m-auto">
         <div class="text-center" style="padding-top: 50px;">
         <!-- <div class="text-center"> -->
            <a class="btn areas" style="background-color: #010105; border-radius: 15px; padding: 10px 20px; font-weight: bold; text-align: center; {{ $data->menutextcolor ? 'color: ' . $data->menutextcolor . ' !important;' : '' }};margin: 0px 0px 5px 20px;font-size:0.8rem !important" href="{{ url('register') }}">
                s’enregistrer en tant que société de chauffeurs
            </a><br>
            <a class="btn areas" style="background-color: #010105; border-radius: 15px; padding: 10px 20px; font-weight: bold; text-align: center; {{ $data->menutextcolor ? 'color: ' . $data->menutextcolor . ' !important;' : '' }};margin: 0px 0px 0px 20px;font-size:0.8rem !important" href="{{ url('login') }}">
                se connecter au panneau société de chauffeurs
            </a>

            @if($data)
            <h1 class="text-white">
               {!! $data->description !!}
            </h1>
            @endif
            <!-- <div class="row" style="padding-top: 50px;"> -->
            <div class="row" style="">
               <div class="col-md-6 mb-5 text-md-right">
                  <a href="{{ url($data->userioslink) }}">
                  <img src="{{ $p.'/'.$data->playstoreicon1  }}" alt="" class="w-50 w-md-75 wow slideInLeft">
                  </a>
               </div>
               <div class="col-md-6 mb-5 text-md-left">
                  <a href="{{ url($data->userandroidlink) }}">
                  <img src="{{ $p.'/'.$data->playstoreicon2 }}" alt="" class="w-50 w-md-75 wow slideInRight">
                  </a>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
@if($data)
<section class="py-10 bg-light">
    <div class="container">
        <div class="row">
          <div class="col-md-4 m-auto">
              <div class=" dan-card-30 card lift p-5 mb-md-0 " >
                <div class=" card-img-top position-relative mx-auto " style=" max-width: 120px; ">
                    <img class=" img-fluid " src="{{$p.'/'.$data->firstrowimage1}}" alt=" ... ">
                </div>
                <div class=" card-body text-center ">
                    <h6 class=" mb-4 text-dark ">{!! $data->firstrowheadtext1 !!}</h6>
                    <p class=" mb-0 text-gray-500 ">{!! $data->firstrowsubtext1 !!}</p>
                </div>
              </div>
          </div>
          <div class="col-md-4 m-auto">
              <div class=" dan-card-30 card lift p-5 mb-md-0 " >
                <div class=" card-img-top position-relative mx-auto " style=" max-width: 120px; ">
                    <img class=" img-fluid " src="{{$p.'/'.$data->firstrowimage2}}" alt=" ... ">
                </div>
                <div class=" card-body text-center ">
                    <h6 class=" mb-4 text-dark ">{!! $data->firstrowheadtext2 !!}</h6>
                    <p class=" mb-0 text-gray-500 ">{!! $data->firstrowsubtext2 !!}</p>
                </div>
              </div>
          </div>
          <div class="col-md-4 m-auto">
              <div class=" dan-card-30 card lift p-5 mb-md-0 " >
                <div class=" card-img-top position-relative mx-auto " style=" max-width: 120px; ">
                    <img class=" img-fluid " src="{{$p.'/'.$data->firstrowimage3}} " alt=" ... ">
                </div>
                <div class=" card-body text-center ">
                    <h6 class=" mb-4 text-dark ">{!! $data->firstrowheadtext3 !!}</h6>
                    <p class=" mb-0 text-gray-500 ">{!! $data->firstrowsubtext3 !!}</p>
                </div>
              </div>
          </div>
        </div>
    </div>
</section>
<div class="container dan-slider-2 py-8">
    <div class="row position-relative align-items-center">
        <div class="col-md-5 position-static order-2 order-md-2">
          <!-- Slider -->
          <div class="position-static flickity-buttons-lg" id="sliderArrivals" data-flickity='{"pageDots": true}'>
              <!-- Item -->
              <div class="col-12">
                <!-- Card -->
                <div class="card">
                    <h2>{!! $data->secondrowheadtext1 !!}</h2>
                </div>
              </div>
              <!-- Item -->
              <div class="col-12">
                <!-- Card -->
                <div class="card">
                    <h2>{!! $data->secondrowheadtext2 !!}</h2>
                </div>
              </div>
              <!-- Item -->
              <div class="col-12">
                <!-- Card -->
                <div class="card">
                    <h2>{!! $data->secondrowheadtext3 !!}</h2>
                </div>
              </div>
          </div>
        </div>
        <div class="col-md-7 order-1 order-md-1">
          <!-- Slider -->
          <div data-flickity='{"fade": true, "asNavFor": "#sliderArrivals", "draggable": false}'>
              <!-- Item -->
              <div class="w-100">
                <img src="{{$p.'/'.$data->secondrowimage1}}" alt="..." class="w-100">
              </div>
              <!-- Item -->
              <div class="w-100">
                <img src="{{$p.'/'.$data->secondrowimage2}}" alt="..." class="w-100">
              </div>
              <!-- Item -->
              <div class="w-100">
                <img src="{{$p.'/'.$data->secondrowimage3}}" alt="..." class="w-100">
              </div>
          </div>
        </div>
    </div>
</div>
<section class="slice slice-lg bg-gradient-primary bg-cover py-10" style="background: var(--logo-gradient);background-image: url('{{ $p.'/'.$data->afrbimage }}')">
    <div class="container">
        <div class="mb-5 text-center afrheadtext">
          <h3 class="text-white mt-4">{!! $data->afrheadtext !!}</h3>
          <div class="fluid-paragraph mt-3">
              <!-- <p class="lead lh-180 text-white">Start building fast, beautiful and modern looking websites in no time using our theme.</p> -->
          </div>
        </div>
        <div class="row row-grid align-items-center">
          <div class="col-lg-4">
              <div class="d-flex align-items-start mb-5">
                <div class="pr-4">
                    <div class="icon icon-shape bg-white text-primary box-shadow-3 rounded-circle" style="background: {{ $data->hdriverdownloadcolor }} !important;">
                      1
                    </div>
                </div>
                <div class="icon-text">
                    <h5 class="h5 text-white">
                      {!! $data->afrstext1 !!}
                    </h5>
                    <p class="mb-0 text-white"><br><br></p>
                </div>
              </div>
              <div class="d-flex align-items-start">
                <div class="pr-4">
                    <div class="icon icon-shape bg-white text-primary box-shadow-3 rounded-circle" style="background: {{ $data->hdriverdownloadcolor }} !important;">
                      2
                    </div>
                </div>
                <div class="icon-text">
                    <h5 class="text-white">
                      {!! $data->afrstext2 !!}
                    </h5>
                    <p class="mb-0 text-white"><br><br></p>
                </div>
              </div>
          </div>
          <div class="col-lg-4">
              <div class="position-relative" style="z-index: 10;">
                <img alt="Image placeholder" src="{{ $p.'/'.$data->afrlimage }}" class="img-center img-fluid" style="padding-left: 70px;padding-bottom: 25px;">
              </div>
          </div>
          <div class="col-lg-4">
              <div class="d-flex align-items-start mb-5">
                <div class="pr-4">
                    <div class="icon icon-shape bg-white text-primary box-shadow-3 rounded-circle" style="background: {{ $data->hdriverdownloadcolor }} !important;">
                      3
                    </div>
                </div>
                <div class="icon-text">
                    <h5 class="text-white">
                      {!! $data->afrstext3 !!}
                    </h5>
                    <p class="mb-0 text-white"><br><br></p>
                </div>
              </div>
              <div class="d-flex align-items-start">
                <div class="pr-4">
                    <div class="icon icon-shape bg-white text-primary box-shadow-3 rounded-circle" style="background: {{ $data->hdriverdownloadcolor }} !important;">
                      4
                    </div>
                </div>
                <div class="icon-text">
                    <h5 class="text-white">
                      {!! $data->afrstext4 !!}
                    </h5>
                    <p class="mb-0 text-white"><br><br></p>
                </div>
              </div>
          </div>
        </div>
        <div class="col-md-6 m-auto">
          <div class="row">
              <div class="col-md-6 mb-5 text-md-right">
                <a href="{{ url($data->driverioslink) }}">
                <img src="{{ $p.'/'.$data->playstoreicon1 }}" alt="" class="w-50 w-md-50 wow slideInLeft">
                </a>
              </div>
              <div class="col-md-6 mb-5 text-md-left">
                <a href="{{ url($data->driverandroidlink) }}">
                <img src="{{ $p.'/'.$data->playstoreicon2 }}" alt="" class="w-50 w-md-50 wow slideInRight">
                </a>
              </div>
          </div>
        </div>
    </div>
</section>

<section>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .chat-icon {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #dd7a05;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 24px;
            cursor: pointer;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            border: 1px solid #000000;
        }

        .chat-container {
            position: fixed;
            bottom: 5px !important;
            right: 20px;
            width: 350px;
            height: 83%;
            background-size: cover; /* Ensures the image covers the div */
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            display: none; /* Initially Hidden */
            flex-direction: column;
            overflow: hidden;
            border: 1px solid #000000;
        }

        /* Chat Header */
        .chat-header {
            background: #dd7a05;
            color: white;
            padding: 10px;
            text-align: center;
            font-size: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .close-btn {
            cursor: pointer;
            font-size: 20px;
            font-weight: bold;
        }

        /* Chat Body */
        .chat-body {
            flex: 1;
            padding: 10px;
            overflow-y: scroll;
            display: flex;
            flex-direction: column;
            height: 83%;
            background: linear-gradient(to bottom, #f0f8ff, #dbe9f4); /* Light gradient background */
        }

        /* Scrollbar styling */
        .chat-body::-webkit-scrollbar {
            width: 10px; /* Scrollbar width */
        }

        .chat-body::-webkit-scrollbar-thumb {
            background-color: black; /* Scrollbar handle color */
            border-radius: 5px; /* Rounded corners */
        }

        .chat-body::-webkit-scrollbar-track {
            background: #e0e0e0; /* Track color */
            border-radius: 5px;
        }

        /* Optional: Hover effect */
        .chat-body::-webkit-scrollbar-thumb:hover {
            background-color: #dd7a05;
            /* background: linear-gradient(to bottom, #f0f8ff, #dbe9f4); */
        }

        .chat-message {
            max-width: 80%;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .user-message {
            background: #dd7a05;
            color: white;
            align-self: flex-end;
            border: 1px solid grey;
        }

        .bot-message {
            background: #eaeaea;
            align-self: flex-start;
            border: 1px solid grey;
        }

        /* Chat Footer */
        .chat-footer {
            display: flex;
            /* padding: 10px; */
            background: white;
            border-top: 1px solid #ddd;
            position: absolute;
            width: 100%;
            bottom: 0px;
        }

        .chat-footer input {
            flex: 1;
            padding: 10px;
            border: none;
            /* border-radius: 5px; */
            outline: none;
            background: #cddae0;
        }

        .chat-footer button {
            background: #dd7a05;
            color: white;
            border: none;
            padding: 10px;
            /* margin-left: 10px; */
            border-radius: 0px;
            cursor: pointer;
        }
    </style>
    <div class="chat-icon" id="chatIcon">
      <img src="{{ url('public/assets/images/chatbot.png')}}" alt="" style="width:40px" srcset="">
    </div>
        <!-- <div class="chat-container" id="chatContainer" style="background: url({{ url('public/assets/images/chatbot-bg.jpg')}}) no-repeat center center;"> -->
        <div class="chat-container" id="chatContainer">
          <div class="chat-header"> FAQ Chatbot <span class="close-btn" id="closeChat">✖</span> </div>
          <div class="chat-body" id="chatBody"></div>
          <div class="chat-footer">
              <input type="text" id="userInput" placeholder="Ask me anything..." />
              <button onclick="sendMessage()">Send</button>
          </div>
        </div>
    </div>
    <script>
        $(document).ready(function () {
            // Show Chat Window
            $("#chatIcon").click(function () {
                $("#chatContainer").fadeIn();
                $("#chatIcon").hide();
            });

            // Close Chat Window
            $("#closeChat").click(function () {
                $("#chatContainer").fadeOut();
                $("#chatIcon").show();
            });

            // Send Message
            function sendMessage() {
                let userInput = $("#userInput").val().trim();
                if (userInput === "") return;

                // Add user message to chat
                $("#chatBody").append(`<div class="chat-message user-message">${userInput}</div>`);
                $("#userInput").val("");

                // Scroll to latest message
                $(".chat-body").scrollTop($(".chat-body")[0].scrollHeight);

                // Send user input to backend
                const chatbotURL = "{{ route('chatbot') }}";
                $.ajax({
                    url: chatbotURL,
                    type: "POST",
                    data: { question: userInput, _token: "{{ csrf_token() }}" },
                    success: function(response) {
                        $("#chatBody").append(`<div class="chat-message bot-message">${response.answer}</div>`);
                        $(".chat-body").scrollTop($(".chat-body")[0].scrollHeight);
                    },
                    error: function() {
                        $("#chatBody").append(`<div class="chat-message bot-message">Error retrieving response.</div>`);
                    }
                });
            }

            // Enter key trigger
            $("#userInput").keypress(function(event) {
                if (event.which == 13) {
                    sendMessage();
                }
            });

            window.sendMessage = sendMessage;
        });
    </script>
</section>
@endif
@extends('admin.layouts.web_footer')
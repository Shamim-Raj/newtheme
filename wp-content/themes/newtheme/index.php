<!DOCTYPE html>
<html lang="<?php language_attributes( ); ?>" class="no-js">
<head>
    <meta charset="<?php bloginfo( 'charset' ) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link
    href="https://fonts.googleapis.com/css2?family=Abril+Fatface&family=Josefin+Sans:wght@600&family=Open+Sans:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet">

    <?php wp_head() ?>
</head>
<body <?php body_class(); ?>>
  


<section id="banner-part">
    <div class="container">
      <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
          <img src="<?php echo get_theme_mod('raj_logo'); ?>" alt="">
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav  ms-auto mb-2 mb-lg-0">
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link " aria-current="page" href="#">Features</a>
              </li>
              <li class="nav-item">
                <a class="nav-link " aria-current="page" href="#">About it</a>
              </li>
              <li class="nav-item">
                <a class="nav-link " aria-current="page" href="#">Testimonial</a>
              </li>

              <li class="nav-item">
                <a class="nav-link " aria-current="page" href="#">Contact</a>
              </li>
            </ul>
            <form class="d-flex">
              <!-- <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"> -->
              <button class="btn " type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
            </form>
          </div>
        </div>
      </nav>
      <div class="row">
        <div class="col-lg-6 banner-left">
          <h2>Really Great</h2>
          <h1>DSLR Camera,</h1>
          <h2>We’re Made</h2>
          <button class="button bg-light border-0">Expoler More</button>

        </div>
        <div class="col-lg-6 banner-right">
          <div class="banner-right-image"> <img src="<?php echo get_template_directory_uri(); ?>/<?php echo get_template_directory_uri(); ?>/assets/img/camera-d.png" alt=""></div>
        </div>
      </div>

    </div>
  </section>

  <!-- ------Banner Part End------ -->
  <!-- ------Features Part Start------ -->
  <section id="Features-part">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 header">
          <h3>Instacam Features</h3>
          <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et
            dolore magna aliqua.</p>
        </div>
        <div class="row">
          <div class="col-lg-4">
            <div class="feature-1">
              <div class="feature-content">
                <div class="feature-icon"><i class="fa fa-camera" aria-hidden="true"></i></div>
                <h4>18mm - 155cm zoom lens</h4>
                <p>Lorem ipsum dolor sit amet, consectetur adisit, sed do eiusmod tempor incididunt utlore agna aliqua.
                  Ut enim ad minim veniam.</p>
              </div>
            </div>
            <div class="feature-2">
              <div class="feature-content">
                <div class="feature-icon"><i class="fa fa-camera" aria-hidden="true"></i></div>
                <h4>Auto Focus</h4>
                <p>Lorem ipsum dolor sit amet, consectetur adisit, sed do eiusmod tempor incididunt utlore agna aliqua.
                  Ut enim ad minim veniam.</p>
              </div>
            </div>

          </div>
          <div class="col-lg-4 feature-mockup">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/feauter-mockup.png" class="w-100 img-fluid"  alt=" feauter-mockup">
          </div>
          <div class="col-lg-4">
            <div class="feature-3">
              <div class="feature-content">
                <div class="feature-icon"><i class="fa fa-camera" aria-hidden="true"></i></div>
                <h4>Blur Effect</h4>
                <p>Lorem ipsum dolor sit amet, consectetur adisit, sed do eiusmod tempor incididunt utlore agna aliqua.
                  Ut enim ad minim veniam.</p>
              </div>
            </div>
            <div class="feature-4">
              <div class="feature-content">
                <div class="feature-icon"><i class="fa fa-camera" aria-hidden="true"></i></div>
                <h4>Natural Color</h4>
                <p>Lorem ipsum dolor sit amet, consectetur adisit, sed do eiusmod tempor incididunt utlore agna aliqua.
                  Ut enim ad minim veniam.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
  </section>
  <!-- ------Features Part End------ -->
  <!-- ------About Part Start------ -->
  <section id="about-part">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 about-left">
          <div class="about-mockup">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/about-mockup.png" alt="about-mockup">
          </div>
        </div>
        <div class="col-lg-8 about-right">
          <div class="header">
            <h3>About Instacam,<br>
              It’s Tripod & Products</h3>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut laboreet
              dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut liquip ex
              ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu
              fugiat nulla pariatur.</p>
            <div class="text-p2">
              <p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est
                laborum. Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque
                laudantium, totam rem aperiam.
            </div>
            </p>
          </div>
          <button class="button bg-light border-0">Read More</button>
        </div>
      </div>
    </div>
  </section>
  <!-- ------About Part End------ -->
  <!-- ------Questions Part Start------ -->
  <section id="question-part">
    <div class="container">
      <div class="row question">
        <div class="col-lg-8 question-left">
          <h1>Frequently Ask Questions</h1>

          <div class="accordion accordion-flush" id="accordionFlushExample">
            <div class="accordion-item">
              <h2 class="accordion-header" id="flush-headingOne">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                  Who was the first man to walk on the moon land?
                </button>
              </h2>
              <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne"
                data-bs-parent="#accordionFlushExample">
                <div class="accordion-body">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                  tempor incididunt ut labore et dolore na aliqua. Ut enim ad minim veniamquis nostrud exercitation
                  ullamco. Lorem ipsum dolor sit amet, consectetur cing elit, sed do eiusmod tempor incididunt ut labore
                  et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
                  aliquip ex ea.</div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header" id="flush-headingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                  Is training/onboarding included? How long does the process take?
                </button>
              </h2>
              <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo"
                data-bs-parent="#accordionFlushExample">
                <div class="accordion-body">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                  tempor incididunt ut labore et dolore na aliqua. Ut enim ad minim veniamquis nostrud exercitation
                  ullamco. Lorem ipsum dolor sit amet, consectetur cing elit, sed do eiusmod tempor incididunt ut labore
                  et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
                  aliquip ex ea.</div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header" id="flush-headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                  Can I measure/report on the performance of my reps?
                </button>
              </h2>
              <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree"
                data-bs-parent="#accordionFlushExample">
                <div class="accordion-body">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                  tempor incididunt ut labore et dolore na aliqua. Ut enim ad minim veniamquis nostrud exercitation
                  ullamco. Lorem ipsum dolor sit amet, consectetur cing elit, sed do eiusmod tempor incididunt ut labore
                  et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
                  aliquip ex ea.</div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header" id="flush-headingFour">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour">
                  Can I customize the app according to my needs?
                </button>
              </h2>
              <div id="flush-collapseFour" class="accordion-collapse collapse" aria-labelledby="flush-headingFour"
                data-bs-parent="#accordionFlushExample">
                <div class="accordion-body">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                  tempor incididunt ut labore et dolore na aliqua. Ut enim ad minim veniamquis nostrud exercitation
                  ullamco. Lorem ipsum dolor sit amet, consectetur cing elit, sed do eiusmod tempor incididunt ut labore
                  et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut
                  aliquip ex ea.</div>
              </div>
            </div>

          </div>
        </div>
        <div class="col-lg-4 question-right">
          <div class="question-right-content">
            <form action="" method="">
              <h1>Subscribe to our
                Newsletter Today!</h1>
              <p>We’ll send you to our al new updates to your inbox directly. Subscribe with your e-mail today!</p>

              <input type="text" placeholder="Your e-mail here">
              <input type="submit" value="Subscribe" class="sub">
              <p><i class="fa fa-lock" aria-hidden="true"></i> We don’t share your information to other. Your
                informations are safe.</p>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ------Questions Part End-------->
  <!-- ------ Video Part Start------ -->
  <section id="video-part">

    <div class="row">
      <div class="col-lg-6 video-left header">
        <h3>Vintage Rangefinder Camera</h3>
        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiumod tempor incididunt ut labore et dolore
          magna aliqua. Ut enim ad minim amar sonar Bangla ami veniam.</p>
        <h6>Learn More <i class="fa fa-long-arrow-right" aria-hidden="true"></i></h6>
        <div class="video-left-img">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/camera-2.png" alt="camera-2">
        </div>
      </div>
      <div class="col-lg-6 video-right">
        <a id="play-video" class="video-play-button" href="https://www.youtube.com/embed/hXAdt5w3sPQ"
          data-toggle="modal" data-target="#savoybeachhotel">
          <span></span>
        </a>
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/video-img.jpg" alt="video-img">
        <div class="video-right-text">
          <h2>Watch Video</h2>


        </div>
      </div>

    </div>
  </section>
  <!-- ------ Video Part End------ -->
  <!-- ------ Product Part Start-------->
  <section id="product-part">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 header">
          <h3>Instacam’s Latest Product</h3>
          <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et
            dolore magna aliqua.</p>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-3 px-0">
          <div class="product-item px-2">
            <div class="hover-effect d-flex">
              <h5> View Specification</h5> <i class="fa fa-plus-circle" aria-hidden="true"></i>
            </div>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-1.jpg" class="w-100 img-fluid mb-4" alt="product-1">
          </div>
          <div class="product-item px-2">
            <div class="hover-effect d-flex">
              <h5> View Specification</h5> <i class="fa fa-plus-circle" aria-hidden="true"></i>
            </div><img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-3.jpg" class="w-100 img-fluid" alt="product-3">
          </div>
        </div>
        <div class="col-lg-3  px-0">
          <div class="product-item px-2">
            <div class="hover-effect d-flex">
              <h5> View Specification</h5> <i class="fa fa-plus-circle" aria-hidden="true"></i>
            </div><img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-2.jpg" class="w-100 img-fluid mb-4" alt="product-2">
          </div>
          <div class="product-item px-2">
            <div class="hover-effect d-flex">
              <h5> View Specification</h5> <i class="fa fa-plus-circle" aria-hidden="true"></i>
            </div><img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-4.jpg" class="w-100 img-fluid " alt="product-4">
          </div>
        </div>

        <div class="col-lg-6 specification-part">
          <div class="specification d-flex"><img src="<?php echo get_template_directory_uri(); ?>/assets/img/product-5.jpg" class="" alt="product-5">
            <div class="specification-text">
              <h3>Monochrome Camera Tripod</h3>
              <div class="row details">
                <div class="col-lg-6">Type
                </div>
                <div class="col-lg-6">tripod</div>
              </div>
              <div class="row details">
                <div class="col-lg-6">Placing
                </div>
                <div class="col-lg-6">standing</div>
              </div>
              <div class="row details">
                <div class="col-lg-6">Lcgs Qty
                </div>
                <div class="col-lg-6">3</div>
              </div>
              <div class="row details">
                <div class="col-lg-6">Lock Type
                </div>
                <div class="col-lg-6">flip lock</div>
              </div>
              <div class="row details">
                <div class="col-lg-6">Quick Release
                </div>
                <div class="col-lg-6">Yes</div>
              </div>
              <div class="row details">
                <div class="col-lg-6">Cloumn Type
                </div>
                <div class="col-lg-6">geared</div>
              </div>
              <div class="row details">
                <div class="col-lg-6">Max Height
                </div>
                <div class="col-lg-6">61 in</div>
              </div>
              <div class="row details">
                <div class="col-lg-6">Min Height
                </div>
                <div class="col-lg-6">22 in</div>
              </div>
              <div class="row details">
                <div class="col-lg-6">Supported
                </div>
                <div class="col-lg-6">camcorder</div>
              </div>
              <div class="specification-button">
                <a href=""> <button>Full Specification</button></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ------Product Part End------ -->
  <!-- ------Testimonial Part Start------ -->
  <section id="testimonial-part">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 header">
          <h3>Testimonial</h3>
          <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et
            dolore magna aliqua.</p>
        </div>
      </div>

      <div class="row testimonial">
        <div class="col-lg-4 ">
          <div class="testimonial-item ">

            <div class="testimonial-item-top">
              <p>Lorem ipsum dolor sit amet, consectetur adiing elit, sed do eiusmod tempor incididunt utabore et dolore
                magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.
              </p>
            </div>

            <div class="testimonial-item-bottom">
              <h3>Mahadi Tahsan</h3>
              <h6>Chairman - Instacam</h6>
              <div class="testimonial-ratting">
                <i class="fa fa-star" aria-hidden="true"></i>
                <i class="fa fa-star" aria-hidden="true"></i>
                <i class="fa fa-star" aria-hidden="true"></i>
                <i class="fa fa-star" aria-hidden="true"></i>
                <i class="fa fa-star" aria-hidden="true"></i>
              </div>

            </div>
            <div class="testimonial-item-image">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/item-c1.jpg" alt="">
            </div>
          </div>
        </div>
        <div class="col-lg-4 ">
          <div class=" testimonial-item ">

            <div class="testimonial-item-top">
              <p>Lorem ipsum dolor sit amet, consectetur adiing elit, sed do eiusmod tempor incididunt utabore et dolore
                magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.
              </p>
            </div>

            <div class="testimonial-item-bottom">
              <h3>Sakeba Irin</h3>
              <h6>Chairman - Instacam</h6>
              <div class="testimonial-ratting">
                <i class="fa fa-star" aria-hidden="true"></i>
                <i class="fa fa-star" aria-hidden="true"></i>
                <i class="fa fa-star" aria-hidden="true"></i>
                <i class="fa fa-star" aria-hidden="true"></i>
                <i class="fa fa-star" aria-hidden="true"></i>
              </div>

            </div>
            <div class="testimonial-item-image">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/item-c2.jpg" alt="">
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="testimonial-item">

            <div class="testimonial-item-top">
              <p>Lorem ipsum dolor sit amet, consectetur adiing elit, sed do eiusmod tempor incididunt utabore et dolore
                magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.
              </p>
            </div>

            <div class="testimonial-item-bottom">
              <h3>Sajal Sardar</h3>
              <h6>Chairman - Instacam</h6>
              <div class="testimonial-ratting">
                <i class="fa fa-star" aria-hidden="true"></i>
                <i class="fa fa-star" aria-hidden="true"></i>
                <i class="fa fa-star" aria-hidden="true"></i>
                <i class="fa fa-star" aria-hidden="true"></i>
                <i class="fa fa-star" aria-hidden="true"></i>
              </div>

            </div>
            <div class="testimonial-item-image">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/item-c3.jpg" alt="">
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="testimonial-item">
            <div class="testimonial-item-top">
              <p>Lorem ipsum dolor sit amet, consectetur adiing elit, sed do eiusmod tempor incididunt utabore et dolore
                magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.
              </p>
            </div>

            <div class="testimonial-item-bottom">
              <h3>Sajal Sardar</h3>
              <h6>Chairman - Instacam</h6>
              <div class="testimonial-ratting">
                <i class="fa fa-star" aria-hidden="true"></i>
                <i class="fa fa-star" aria-hidden="true"></i>
                <i class="fa fa-star" aria-hidden="true"></i>
                <i class="fa fa-star" aria-hidden="true"></i>
                <i class="fa fa-star" aria-hidden="true"></i>
              </div>

            </div>
            <div class="testimonial-item-image">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/item-c3.jpg" alt="">
            </div>
          </div>
        </div>
      </div>
      <div class="testimonial-arrows d-flex">
        <div class="testimonial-arrow-left">
          <i class="fa fa-long-arrow-left" aria-hidden="true"></i>

        </div>
        <div class="testimonial-arrow-right">
          <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
        </div>
      </div>
    </div>
  </section>
  <!--------Testimonial Part End-------->

  <!--------Latest-news Part Start-------->
  <section id="latest-news-part">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 header">
          <h3>Latest News</h3>
          <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et
            dolore magna aliqua.</p>
        </div>
      </div>
      <div class="row latest-news">
        <div class="col-lg-6 ">
          <div class="latest-news-item">
          <div class="row latest-news-left">
            <div class="col-lg-6 latest-news-l  px-0"><img src="<?php echo get_template_directory_uri(); ?>/assets/img/news-img-1.jpg" alt=""></div>
            <div class="col-lg-6 latest-news-r px-0">
              <div class="latest-news-r-content"> 
              <h3>How to create cool paerns in image process?</h3>
              <div class="author d-flex">
                <div class="author-image">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/author-1.png" alt="">
              </div>
                <div class="author-text">
                  <h2>Author</h2>
                  <h3>Shahin Alom</h3>
                </div>
              </div>
              <p>Lorem ipsum dolor sit amet, conser adipisicing elit, sed do eiusmod por incididunt ut labore et dolore magna aliqua. Ut enim ad minim.</p>

              <button class="button border-0">Read More</button>
              <div class="post d-flex">
                <div class="prev-button post-button"><h5> Prev. Post</h5>
                </div>
                <div class="post-right"><h4> How to create cool  in image process?</h4>
                </div>
              </div>
            </div>
          </div>
          </div>
        </div>
      </div>


        <div class="col-lg-6 latest-news-right">
          <div class="latest-news-item">
          <div class="row">
            <div class="col-lg-6"><img src="<?php echo get_template_directory_uri(); ?>/assets/img/news-img-2.jpg" alt=""></div>
              <div class="col-lg-6 latest-news-r px-0">
                <div class="latest-news-r-content"> 
                <h3>How to create cool paerns in image process?</h3>
                <div class="author d-flex">
                  <div class="author-image">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/author-2.png" alt="">
                </div>
                  <div class="author-text">
                    <h2>Author</h2>
                    <h3>ABS Uzzal</h3>
                  </div>
                </div>
                <p>Lorem ipsum dolor sit amet, conser adipisicing elit, sed do eiusmod por incididunt ut labore et dolore magna aliqua. Ut enim ad minim.</p>
  
                <button class="button border-0">Read More</button>
                <div class="post d-flex">
                  <div class="next-button post-button"><h5>Next. Post</h5>
                  </div>
                  <div class="post-right"><h4> How to create cool  in image process?</h4>
                  </div>
                </div>
              </div>
            </div> 
          </div>
        </div>
      </div>

      <div class="col-lg-6 latest-news-right">
        <div class="latest-news-item">
        <div class="row">
          <div class="col-lg-6"><img src="<?php echo get_template_directory_uri(); ?>/assets/img/news-img-2.jpg" alt=""></div>
            <div class="col-lg-6 latest-news-r px-0">
              <div class="latest-news-r-content"> 
              <h3>How to create cool paerns in image process?</h3>
              <div class="author d-flex">
                <div class="author-image">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/author-2.png" alt="">
              </div>
                <div class="author-text">
                  <h2>Author</h2>
                  <h3>ABS Uzzal</h3>
                </div>
              </div>
              <p>Lorem ipsum dolor sit amet, conser adipisicing elit, sed do eiusmod por incididunt ut labore et dolore magna aliqua. Ut enim ad minim.</p>

              <button class="button border-0">Read More</button>
              <div class="post d-flex">
                <div class="next-button post-button"><h5>Next. Post</h5>
                </div>
                <div class="post-right"><h4> How to create cool  in image process?</h4>
                </div>
              </div>
            </div>
          </div> 
        </div>
      </div>
    </div>

    </div>
      
      <div class="latest-news-arrows d-flex">
        <div class="latest-news-arrow-left">
          <i class="fa fa-long-arrow-left" aria-hidden="true"></i>
        </div>
        <div class="latest-news-arrow-right">
          <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
        </div>
      </div>
    </div>
  </section>

  <!---------Latest-news Part End----->
  <!---------Footer Part Start-------->

  <footer id="footer-part">
    <div class="container">
      <div class="f-logo">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/footer-logo.png" alt="">
      </div>
      <div class="row footer-contain d-flex">
        <div class="col-lg-3 d-flex">
          <div class="footer-contain-icon"><i class="fa fa-map-marker" aria-hidden="true"></i></div>
          <div class="footer-contain-text">1234, Park Street Avenue
            California, America.</div>
        </div>
        <div class="col-lg-3 d-flex">
          <div class="footer-contain-icon"><i class="fa fa-envelope-o" aria-hidden="true"></i></div>
          <div class="footer-contain-text">instacam@product.com
            product@instacam.com</div>
        </div>
        <div class="col-lg-3 d-flex">
          <div class="footer-contain-icon"><i class="fa fa-globe" aria-hidden="true"></i></div>
          <div class="footer-contain-text">www.instacam-product.com
            www.landing-instacam.com.</div>
        </div>
      </div>

      <div class="follow-us">
        <h3>Follow Us</h3>
        <div class="social-icon">
          <a href=""><i class="fa fa-facebook" aria-hidden="true"></i></a>
          <a href=""><i class="fa fa-twitter" aria-hidden="true"></i></a>
          <a href=""><i class="fa fa-dribbble" aria-hidden="true"></i></a>
          <a href=""><i class="fa fa-pinterest-p" aria-hidden="true"></i></a>
          <a href=""><i class="fa fa-linkedin" aria-hidden="true"></i></a>
        </div>
      </div>
      <div class="footer-link">
        <a href="">Home</a>|
        <a href="">Products</a>|
        <a href="">Privacy Policy</a>|
        <a href="">About</a>|
        <a href="">Contact</a>
      </div>
      <div class="copy-right">
        <h6>Copyright &copy 2018. All rights reserved by<span> DESIGNER.</span></h6>
      </div>
    </div>
  </footer>
  <!---------Footer Part End---------->

    <?php wp_footer() ?>
</body>
</html>
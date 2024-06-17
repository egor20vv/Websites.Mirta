<section class="main_section">

  <div class="container main_section_static__container">

    <div class="row h-100">
      <div class="col h-100">
        <div class="main_section_static__wrapper h-100 d-flex flex-column justify-content-between">
          <img class="main_section_static_logo" src="<?=$general_logo_url?>"></img>

          
          <div class="main_sectoin_static_header__wrapper white-text">
            <h1><?=$main_static_header?></h1>
            
          </div>
        </div>
      </div>
    </div>

  </div>
  
  <div class="main_seciton_swiper__container h-100">
    <!-- Additional required wrapper -->
    <div class="swiper-wrapper">
      <!-- Slides -->
      <?php
        foreach($main_texts as $index => $data) {
      ?>

        <div class="swiper-slide">
          <div class="main_swiper_slide__wrapper h-100 w-100">
            <img class="main_swiper_bg_image" src="<?=$data['image']?>" alt="main background image">

            <div class="container main_swiper_slide_content__container white-text">
              <h3><?=$data['subheader']?></h3>
            </div>

          </div>
        </div>

      <?php
        }
      ?>
      
      ...
    </div>
    <!-- If we need pagination -->
    <div class="main-swiper-pagination"></div>

    <!-- If we need navigation buttons -->
    <div class="main-swiper-button-prev"></div>
    <div class="main-swiper-button-next"></div>

    <!-- If we need scrollbar -->
    <!-- <div class="swiper-scrollbar"></div> -->
  </div>

</section>

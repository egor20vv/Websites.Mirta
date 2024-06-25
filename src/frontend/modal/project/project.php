
<?php

?>


<div class="modal fade" id="projectModal" tabindex="-1" aria-labelledby="projectModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen">
    <div class="modal-content">
      <div class="modal-header">
        <!-- <h5 class="modal-title" id="projectModalLabel">Modal title</h5> -->
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        <div class="project_modal_head__wrapper">
            <h2 id="projectName"></h2>

            <p class="text-gray" id="projectDescription"></p>
        </div>
        

        <div class="project_modal_description__wrapper">
            <div class="project_model_description__item" id="projectDescriptionItem">
                <h3></h3>
                <p class="text-gray modal-text"></p>
            </div>
        </div>


        <div class="project_modal_exterior_swiper__wrapper">

            <div class="project_exterior_swiper">
                <div class="swiper-wrapper">
                    <!-- Slides -->
                    <div id="projectExteriorItem" class="swiper-slide">  
                        <img src="" alt="">
                    </div>
                    ...
                </div>

                <!-- If we need navigation buttons -->
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>

        </div>


        <div class="project_modal_properties__wrapper">
            <ul>
                <li id="projectPropertyItem">
                    <div class="project_modal_property__item">
                        <img class="project_modal_property__svg">

                        <p class="project_modal_property__title"></p>
                        
                        <p class="project_modal_property__value gray-text modal-text"></p>
                    </div>
                </li>
            </ul>
        </div>

        
        <div class="project_modal_content__wrapper">
            <div id="projectContentItem" class="project_modal_content__item">
                <img src="" alt="">

                <div class="project_modal_content_text__wrapper">
                    <p class="project_modal_content__title"></p>

                    <div class="project_modal_content__body__wrapper"></div>
                </div>
            </div>
        </div>


        <div class="project_modal_interior_swiper__wrapper">
            <div class="project_interior_swiper">
                <div class="swiper-wrapper">
                    <!-- Slides -->
                    <div id="projectInteriorItem" class="swiper-slide">  
                        <img src="" alt="">
                    </div>
                    ...
                </div>

                <!-- If we need navigation buttons -->
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        </div>


        <div class="project_modal_contact_us__wrapper">
            <p><?=$project_modal_contact_us_text?></p>
            
            <button><?=$project_modal_contact_us_button_text?></button>
        </div>


        <div id="projectComment" class="project_modal_comment__wrapper">
            <div class="project_modal_comment_info__wrapper">
                <img src="" alt="">
                <h3></h3>
                <p></p>
            </div>

            <div class="project_modal_comment_comment__wrapper">
                <p></p>
            </div>
        </div>

      </div>
    </div>
  </div>
</div>



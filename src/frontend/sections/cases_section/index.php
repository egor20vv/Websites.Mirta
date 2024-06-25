<section class="cases_section section-space">

  <div class="container">
    <div class="row">
      <div class="col">
        <h2><?= $cases_header ?></h2>
      </div>
    </div>
  </div>

  <button class="cases_call_modal_button" project-id="1">hello 1</button>
  <button class="cases_call_modal_button" project-id="2">hello 2</button>

  <?php
  foreach ($cases_data as $key => $value) {
  ?>
    <div class="cases_section__wrapper">
      <div class="cases_section_background_image__wrapper w-100">
        <img src="<?= $value->background ?>" alt="<?= $value->title ?>">
      </div>

      <div class="container py-5">
        <div class="row mb-4">
          <div class="col-4">
            <img class="w-100" src="<?= $value->image ?>" alt="<?= $value->title ?>">
          </div>
          <div class="col-8">
            <div class="cases_section_card_title__wrapper d-flex justify-content-center align-items-center">
              <h3><?= $value->title ?></h3>
            </div>
            <div class="cases_section_card_brief__wrapper d-flex">
              <?php
              $briefs = array_reverse($value->briefs);
              if (count($briefs) >= 2) {
                $brief1 = $briefs[0]->value;
                $brief2 = $briefs[1]->value;
                echo "<p class=\"caption\">$brief1 / $brief2</p>";
              } else {
                foreach ($briefs as $brief) {
                  echo "<p class=\"caption\">{$brief->value}</p>";
                }
              }
              ?>
            </div>
            <div class="cases_section_card_type__wrapper">
              <p class="caption"><?= $value->description ?></p>
            </div>
            <div class="cases_section_card_properties__wrapper d-flex flex-wrap justify-content-center gap-4">
              <?php
              $properties = $value->properties;
              $propertiesCount = count($properties);
              $propertiesToShow = array_slice($properties, 0, 7);
              foreach ($propertiesToShow as $property) {
              ?>

                <div class="cases_section_card_property__wrapper d-flex flex-column justify-content-center align-items-center">
                  <div class="cases_section_card_property_image__wrapper">
                    <img src="<?= $property->svgLink ?>" alt="<?= $property->title ?>">
                  </div>
                  <div class="cases_section_card_property_title__wrapper">
                    <p><?= $property->title ?></p>
                  </div>
                  <div class="cases_section_card_property_value__wrapper">
                    <p><?= $property->value ?></p>
                  </div>
                </div>

              <?php
              }
              ?>
            </div>
          </div>
        </div>
        <div class="row">
          <?php
          if ($propertiesCount > 7) {
            $seventhProperty = $properties[7];
          ?>
            <div class="col">
              <div class="cases_section_card_properties__wrapper d-flex">
                <div class="cases_section_card_property__wrapper d-flex justify-content-center align-items-center">
                  <div class="cases_section_card_property_image__wrapper">
                    <img src="<?= $seventhProperty->svgLink ?>" alt="<?= $seventhProperty->title ?>">
                  </div>
                  <div class="cases_section_card_seven_property__wrapper d-flex flex-column">
                    <div class="cases_section_card_property_title__wrapper">
                      <p><?= $seventhProperty->title ?></p>
                    </div>
                    <div class="cases_section_card_property_value__wrapper">
                      <p><?= $seventhProperty->value ?></p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          <?php
          }
          ?>
          <div class="col">
            <button class="cases_call_modal_button" project-id="<?= $value->id ?>"><?= $cases_button ?></button>
          </div>
        </div>
      </div>
    </div>

  <?php
  }
  ?>
</section>
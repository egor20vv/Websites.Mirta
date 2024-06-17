<footer class="contacts_section section-space">

  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="logo__wrapper">

        </div>
      </div>
      <div class="col-12 col-xs-12 col-sm-12 col-md-3 col-lg-4">
        <div class="contacts_section_info__wrapper">

        </div>
      </div>
      <div class="col-12 col-xs-12 col-sm-12 col-md-9 col-lg-8">
        <div class="contacts_section_form__wrapper">
          <form id="contactForm" source="ru">

            <div class="row">
              <?php
              foreach (array_slice($contact_form_text, 0, count($contact_form_text) - 2, true) as $key => $value) {
              ?>
                <div class="contact_form_input__wrapper w-100">
                  <label for="<?= $value['id'] ?>"><?= $value['text'] ?>
                    <span class="color-error">*</span>
                  </label>

                  <div class="contact_form_input">
                    <input type="<?= $value['type'] ?>" class="w-100" name="<?= $value['id'] ?>" id="<?= $value['id'] ?>" />
                  </div>
                  <div class="contact_form_error__wrapper">
                    <?php
                    foreach ($value['errors'] as $error_key => $error_value) {
                    ?>

                      <p class="color-error mb-0 d-none" id="<?= $value['id'] . '-' . $error_key ?>">
                        <?= $error_value ?>
                      </p>

                    <?php
                    }
                    ?>
                  </div>
                </div>
              <?php
              }
              ?>
            </div>

            <div class="col-sm-12 contact_form_textarea__col mb-5">
              <?php
              $pre_last_ar_value = array_slice($contact_form_text, count($contact_form_text) - 2, 1, true);
              $value = end($pre_last_ar_value);
              ?>
              <div class="contact_form__input">

                <label for="<?= $value['id'] ?>"><?= $value['text'] ?></label>

                <div class="contact_form__input">
                  <textarea name="<?= $value['id'] ?>" id="<?= $value['id'] ?>" type="<?= $value['type'] ?>" maxlength="126" class="w-100"></textarea>
                </div>

                <div class="contact_form_error__wrapper contact_form_error__textarea">
                  <?php
                  foreach ($value['errors'] as $error_key => $error_value) {
                  ?>
                    <p class="color-error mb-0 d-none" id="<?= $value['id'] . '-' . $error_key ?>">
                      <?= $error_value ?>
                    </p>
                  <?php
                  }
                  ?>
                </div>

              </div>
            </div>

            <?php
            $value = end($contact_form_text);
            ?>
            <div class="col-sm-8 contact_form_button__col d-flex mb-sm-0 mb-4">

              <div class="contact_form_checkbox__wrapper w-100 d-flex justify-content-start flex-column">

                <div class="contact_form_checkbox__container d-flex">
                  <div class="contact_form__checkbox">
                    <input type="<?= $value['type'] ?>" name="<?= $value['id'] ?>" id="<?= $value['id'] ?>" />
                  </div>

                  <label class="ms-2"><?= $value['text'] ?>
                    <span class="text-error">*</span>
                  </label>
                </div>

                <div class="contact_form_error__wrapper">
                  <?php
                  foreach ($value['errors'] as $error_key => $error_value) {
                  ?>
                    <p class="color-error mb-0 d-none" id="<?= $value['id'] . '-' . $error_key ?>">
                      <?= $error_value ?>
                    </p>
                  <?php
                  }
                  ?>
                </div>

              </div>

            </div>
            <div class="col-sm-4 col-12">
              <div class="contact_form_button__wrapper d-flex w-100 justify-content-center">
                <button type="submit" id="contactFormSendButton" class="contact_form__button mb-2">

                  <span id="contactFormSendText">
                    <?= $contact_section_button_text[0] ?>
                  </span>

                  <span id="contactFormWaitText" class="d-none">
                    <?= $contact_section_button_text[1] ?>
                  </span>

                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

</footer>
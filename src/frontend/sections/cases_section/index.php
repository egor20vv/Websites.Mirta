<section class="cases_section section-space">

  <div class="container">
    <div class="row">
      <div class="col">

        <button class="cases_call_modal_button" project-id="1">hello 1</button>
        <button class="cases_call_modal_button" project-id="2">hello 2</button>

        <?php
        foreach ($cases_data as $key => $value) {
        ?>

          <p><?= $value->id ?></p>
          <p><?= $value->title ?></p>
          <p><?= $value->description ?></p>
          <p><?= $value->image ?></p>
          <p><?= $value->background ?></p>

          <?php
          foreach ($value->briefs as $key2 => $brief) {
          ?>

            <p><?= $brief->title ?></p>
            <p><?= $brief->value ?></p>

          <?php
          }
          ?>

          <?php
          foreach ($value->exterior as $key3 => $ex) {
          ?>

            <p><?= $ex->imageLink ?></p>
            <p><?= $ex->header ?></p>
            <p><?= $ex->description ?></p>

          <?php
          }
          ?>

          <?php
          foreach ($value->interior as $key4 => $in) {
          ?>

            <p><?= $in->imageLink ?></p>
            <p><?= $in->header ?></p>
            <p><?= $in->description ?></p>

          <?php
          }
          ?>

          <?php
          foreach ($value->properties as $key5 => $property) {
          ?>

            <p><?= $property->svgLink ?></p>
            <p><?= $property->title ?></p>
            <p><?= $property->value ?></p>

          <?php
          }
          ?>

          <?php
          foreach ($value->content as $key6 => $con) {
          ?>

            <p><?= $con->title ?></p>
            <p><?= $con->body ?></p>
            <p><?= $con->imageLink ?></p>

          <?php
          }
          ?>

          <?php
          $rev = $value->review;
          ?>

          <p><?= $rev->name ?></p>
          <p><?= $rev->isMale ?></p>
          <p><?= $rev->age ?></p>
          <p><?= $rev->placement ?></p>
          <p><?= $rev->feedback ?></p>

        <?php
        }
        ?>
      </div>
    </div>
  </div>

</section>
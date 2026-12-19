<?php

declare(strict_types=1);

use App\Core\Abstracts\Migration;

class image_source extends Migration {
   public function up() {
      $this->database->query("CREATE TABLE IF NOT EXISTS `image_source` (
         `id` INT AUTO_INCREMENT PRIMARY KEY,
         `image_id` INT NOT NULL DEFAULT 0,
         `text` VARCHAR(55) NOT NULL,
         `color` VARCHAR(55) NOT NULL,
         `label_style` VARCHAR(155) NOT NULL,
         `point_style` VARCHAR(155) NOT NULL,
         `line_style` VARCHAR(155) NOT NULL
      )");
   }

   public function down() {
      $this->database->query("DROP TABLE IF EXISTS `image_source`");
   }
}

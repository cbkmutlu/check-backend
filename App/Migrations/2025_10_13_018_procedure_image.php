<?php

declare(strict_types=1);

use App\Core\Abstracts\Migration;

class procedure_image extends Migration {
   public function up() {
      $this->database->query("CREATE TABLE IF NOT EXISTS `procedure_image` (
         `id` INT AUTO_INCREMENT PRIMARY KEY,
         `procedure_id` INT NOT NULL DEFAULT 0,
         `image_id` INT NOT NULL DEFAULT 0,
         `image` VARCHAR(255) NULL DEFAULT NULL,
         `length` INT NOT NULL DEFAULT 0,
         `order` INT NOT NULL DEFAULT 0,
         `image_style` VARCHAR(155) NULL DEFAULT NULL,
         `image_rotate` INT NOT NULL DEFAULT 0,
         `dimension_style` VARCHAR(155) NULL DEFAULT NULL,
         `dimension_portrait` BOOLEAN NOT NULL DEFAULT 0,
         `dimension_ratio` VARCHAR(55) NULL DEFAULT NULL
      )");

      $this->database->query("INSERT INTO `procedure_image` (`procedure_id`, `image`, `length`, `order`) VALUES
         (1, 'procedure/1.jpg', 1, 1),
         (1, 'procedure/2.jpg', 1, 2)
      ");
   }

   public function down() {
      $this->database->query("DROP TABLE IF EXISTS `procedure_image`");
   }
}

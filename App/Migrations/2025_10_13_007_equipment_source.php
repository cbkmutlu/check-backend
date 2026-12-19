<?php

declare(strict_types=1);

use App\Core\Abstracts\Migration;

class equipment_source extends Migration {
   public function up() {
      $this->database->query("CREATE TABLE IF NOT EXISTS `equipment_source` (
         `id` INT AUTO_INCREMENT PRIMARY KEY,
         `equipment_id` INT NOT NULL DEFAULT 0,
         `source_id` INT NOT NULL DEFAULT 0
      )");

      $this->database->query("INSERT INTO `equipment_source` (`equipment_id`, `source_id`) VALUES
         (1, 1),
         (2, 1)
      ");
   }

   public function down() {
      $this->database->query("DROP TABLE IF EXISTS `equipment_source`");
   }
}

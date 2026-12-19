<?php

declare(strict_types=1);

use App\Core\Abstracts\Migration;

class directive_equipment extends Migration {
   public function up() {
      $this->database->query("CREATE TABLE IF NOT EXISTS `directive_equipment` (
         `id` INT AUTO_INCREMENT PRIMARY KEY,
         `directive_id` INT NOT NULL DEFAULT 0,
         `equipment_id` INT NOT NULL DEFAULT 0,
         `order` INT NOT NULL DEFAULT 0
      )");

      $this->database->query("INSERT INTO `directive_equipment` (`directive_id`, `equipment_id`) VALUES
         (1, 1),
         (1, 2)
      ");
   }

   public function down() {
      $this->database->query("DROP TABLE IF EXISTS `directive_equipment`");
   }
}

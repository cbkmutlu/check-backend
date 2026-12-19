<?php

declare(strict_types=1);

use App\Core\Abstracts\Migration;

class directive_responsible extends Migration {
   public function up() {
      $this->database->query("CREATE TABLE IF NOT EXISTS `directive_responsible` (
         `id` INT AUTO_INCREMENT PRIMARY KEY,
         `directive_id` INT NOT NULL DEFAULT 0,
         `employee_id` INT NOT NULL DEFAULT 0
      )");

      $this->database->query("INSERT INTO `directive_responsible` (`directive_id`, `employee_id`) VALUES
         (1, 5)
      ");
   }

   public function down() {
      $this->database->query("DROP TABLE IF EXISTS `directive_responsible`");
   }
}

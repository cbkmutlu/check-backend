<?php

declare(strict_types=1);

use App\Core\Abstracts\Migration;

class employee_source extends Migration {
   public function up() {
      $this->database->query("CREATE TABLE IF NOT EXISTS `employee_source` (
         `id` INT AUTO_INCREMENT PRIMARY KEY,
         `employee_id` INT NOT NULL DEFAULT 0,
         `source_id` INT NOT NULL DEFAULT 0
      )");

      $this->database->query("INSERT INTO `employee_source` (`employee_id`, `source_id`) VALUES
         (5, 1),
         (5, 2),
         (5, 3),
         (6, 1),
         (6, 4),
         (6, 5)
      ");
   }

   public function down() {
      $this->database->query("DROP TABLE IF EXISTS `employee_source`");
   }
}

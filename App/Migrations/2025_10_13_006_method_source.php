<?php

declare(strict_types=1);

use App\Core\Abstracts\Migration;

class method_source extends Migration {
   public function up() {
      $this->database->query("CREATE TABLE IF NOT EXISTS `method_source` (
         `id` INT AUTO_INCREMENT PRIMARY KEY,
         `method_id` INT NOT NULL DEFAULT 0,
         `source_id` INT NOT NULL DEFAULT 0
      )");

      $this->database->query("INSERT INTO `method_source` (`method_id`, `source_id`) VALUES
         (1, 2),
         (1, 3),
         (1, 4),
         (1, 5),
         (1, 6),
         (1, 8),
         (1, 9),
         (2, 1),
         (3, 1),
         (4, 1),
         (5, 2),
         (5, 3),
         (5, 4),
         (5, 5),
         (5, 6),
         (5, 8),
         (5, 9),
         (6, 1),
         (6, 2),
         (6, 3),
         (6, 4),
         (6, 5),
         (6, 6),
         (6, 8),
         (6, 9)
      ");
   }

   public function down() {
      $this->database->query("DROP TABLE IF EXISTS `method_source`");
   }
}

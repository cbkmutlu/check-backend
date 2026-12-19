<?php

declare(strict_types=1);

use App\Core\Abstracts\Migration;

class procedure_pictogram extends Migration {
   public function up() {
      $this->database->query("CREATE TABLE IF NOT EXISTS `procedure_pictogram` (
         `id` INT AUTO_INCREMENT PRIMARY KEY,
         `procedure_id` INT NOT NULL DEFAULT 0,
         `pictogram_id` INT NOT NULL DEFAULT 0
      )");

      $this->database->query("INSERT INTO `procedure_pictogram` (`procedure_id`, `pictogram_id`) VALUES
         (1, 24),
         (1, 12),
         (1, 1),
         (1, 91),
         (1, 92),
         (1, 93),
         (1, 99),
         (1, 97),
         (1, 87),
         (1, 86)
      ");
   }

   public function down() {
      $this->database->query("DROP TABLE IF EXISTS `procedure_pictogram`");
   }
}

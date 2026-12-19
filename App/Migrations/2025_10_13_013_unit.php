<?php

declare(strict_types=1);

use App\Core\Abstracts\Migration;

class unit extends Migration {
   public function up() {
      $this->database->query("CREATE TABLE IF NOT EXISTS `unit` (
         `id` INT AUTO_INCREMENT PRIMARY KEY,
         `facility_id` INT NOT NULL DEFAULT 0,
         `name` VARCHAR(155) NOT NULL,
         {$this->defaults()}
      )");
   }

   public function down() {
      $this->database->query("DROP TABLE IF EXISTS `unit`");
   }
}
